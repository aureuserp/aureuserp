<?php

use Illuminate\Support\Str;
use Webkul\Inventory\Enums\LocationType;
use Webkul\Inventory\Enums\MoveState;
use Webkul\Inventory\Enums\OperationState;
use Webkul\Inventory\Exceptions\ReturnNotAllowedException;
use Webkul\Inventory\Facades\Inventory;
use Webkul\Inventory\Models\Move;
use Webkul\Inventory\Models\Operation;
use Webkul\Inventory\Models\PackageLevel;
use Webkul\Inventory\Models\ProductQuantity;
use Webkul\Inventory\Models\Rule;
use Webkul\Security\Models\User;
use Webkul\Support\Models\UOM;
use Webkul\Support\Models\UOMCategory;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../Helpers/InventoryHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('inventories');

    InventoryHelper::actingAsAdmin();

    Move::forgetAdditionalFlag();

    $this->warehouse = InventoryHelper::warehouse();
    $this->product = InventoryHelper::product();
    $this->stock = $this->warehouse->lotStockLocation;
});

afterEach(function () {
    Move::forgetAdditionalFlag();

    InventoryHelper::returnSettings();
});

function addMoveTo(Operation $operation, $product, float $demand): Move
{
    return Move::factory()->demand($demand)->create([
        'name'                    => $product->name,
        'product_id'              => $product->id,
        'uom_id'                  => $product->uom_id,
        'operation_id'            => $operation->id,
        'operation_type_id'       => $operation->operation_type_id,
        'source_location_id'      => $operation->source_location_id,
        'destination_location_id' => $operation->destination_location_id,
        'company_id'              => $operation->company_id,
    ]);
}

function validatedOneStepReceipt($warehouse, $product, float $demand, ?float $picked = null): Operation
{
    $operation = InventoryHelper::receipt($warehouse, [[$product, $demand]]);

    Inventory::confirmTransfer($operation);

    if ($picked !== null) {
        InventoryHelper::pick($operation->refresh()->moves->first(), $picked);
    }

    Inventory::completeTransfer($operation->refresh());

    return $operation->refresh();
}

it('creates a one step receipt in draft with a single draft move', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    expect($operation->state)->toBe(OperationState::DRAFT)
        ->and($operation->moves)->toHaveCount(1);

    $move = $operation->moves->first();

    expect($move->state)->toBe(MoveState::DRAFT)
        ->and((float) $move->product_uom_qty)->toBe(10.0)
        ->and((float) $move->product_qty)->toBe(10.0)
        ->and((float) $move->quantity)->toBe(0.0)
        ->and($move->lines)->toHaveCount(0);
});

it('routes a one step receipt from the supplier location straight into stock', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    expect($operation->operation_type_id)->toBe($this->warehouse->in_type_id)
        ->and($operation->sourceLocation->type)->toBe(LocationType::SUPPLIER)
        ->and($operation->destination_location_id)->toBe($this->stock->id);
});

it('assigns a receipt on confirm because the supplier location bypasses reservation', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    $operation->refresh();
    $move = $operation->moves->first();

    expect($operation->state)->toBe(OperationState::ASSIGNED)
        ->and($move->state)->toBe(MoveState::ASSIGNED)
        ->and((float) $move->quantity)->toBe(10.0)
        ->and($move->lines)->toHaveCount(1)
        ->and((float) $move->lines->first()->qty)->toBe(10.0);
});

it('reserves nothing in stock while the receipt is only confirmed', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(0.0)
        ->and(InventoryHelper::reserved($this->product, $this->stock))->toBe(0.0);
});

it('unreserves a receipt move back to confirmed without touching any quant', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    Inventory::releaseMoves($operation->refresh()->moves);

    $move = $operation->refresh()->moves->first();

    expect($move->state)->toBe(MoveState::CONFIRMED)
        ->and($move->lines)->toHaveCount(0);

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(0.0);
});

it('moves the quantity into stock when the receipt is validated', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $move = $operation->moves->first();

    expect($operation->state)->toBe(OperationState::DONE)
        ->and($move->state)->toBe(MoveState::DONE)
        ->and((float) $move->quantity)->toBe(10.0)
        ->and($move->lines->first()->state)->toBe(MoveState::DONE);

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(10.0)
        ->and(InventoryHelper::reserved($this->product, $this->stock))->toBe(0.0);
});

it('debits the supplier location when the receipt is validated', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    $supplier = $operation->sourceLocation;

    Inventory::confirmTransfer($operation);

    Inventory::completeTransfer($operation->refresh());

    expect(InventoryHelper::onHand($this->product, $supplier))->toBe(-10.0);
});

it('creates no backorder when the full demand is received', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    expect(InventoryHelper::backorderOf($operation))->toBeNull();
});

it('backorders the unreceived remainder', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10, 4);

    $backorder = InventoryHelper::backorderOf($operation);

    expect($backorder)->not->toBeNull()
        ->and($backorder->back_order_id)->toBe($operation->id)
        ->and($backorder->operation_type_id)->toBe($this->warehouse->in_type_id)
        ->and((float) $backorder->moves->first()->product_uom_qty)->toBe(6.0)
        ->and($backorder->moves->first()->additional)->toBeFalse();

    $doneMove = $operation->moves->first();

    expect($doneMove->state)->toBe(MoveState::DONE)
        ->and((float) $doneMove->product_uom_qty)->toBe(4.0)
        ->and((float) $doneMove->quantity)->toBe(4.0);

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(4.0);
});

it('creates a backorder of a backorder when the remainder is again partially received', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10, 4);

    $backorder = InventoryHelper::backorderOf($operation);

    InventoryHelper::pick($backorder->moves->first(), 2);

    Inventory::completeTransfer($backorder->refresh());

    $second = InventoryHelper::backorderOf($backorder->refresh());

    expect($second)->not->toBeNull()
        ->and((float) $second->moves->first()->product_uom_qty)->toBe(4.0);

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(6.0);
});

it('creates no backorder when validating with cancelBackorder', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    InventoryHelper::pick($operation->refresh()->moves->first(), 4);

    Inventory::completeTransfer($operation->refresh(), cancelBackorder: true);

    $operation->refresh();
    $move = $operation->moves->first();

    expect($operation->state)->toBe(OperationState::DONE)
        ->and(InventoryHelper::backorderOf($operation))->toBeNull()
        ->and((float) $move->product_uom_qty)->toBe(10.0)
        ->and((float) $move->quantity)->toBe(4.0);

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(4.0);
});

it('cancels a draft receipt', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    Inventory::cancelTransfer($operation);

    $operation->refresh();

    expect($operation->state)->toBe(OperationState::CANCELED)
        ->and($operation->moves->first()->state)->toBe(MoveState::CANCELED);
});

it('cancels a confirmed receipt and stocks nothing', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    Inventory::cancelTransfer($operation->refresh());

    $operation->refresh();
    $move = $operation->moves->first();

    expect($operation->state)->toBe(OperationState::CANCELED)
        ->and($move->state)->toBe(MoveState::CANCELED)
        ->and($move->lines)->toHaveCount(0)
        ->and($move->is_picked)->toBeFalse();

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(0.0);
});

it('refuses to cancel a receipt that is already done', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    expect(fn () => Inventory::cancelTransfer($operation->refresh()))
        ->toThrow(Exception::class, __('inventories::system.inventory-manager.cancel-move.already-done'));
});

it('leaves a cancelled receipt cancelled when cancelled again', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    Inventory::cancelTransfer($operation);

    Inventory::cancelTransfer($operation->refresh());

    expect($operation->refresh()->state)->toBe(OperationState::CANCELED);
});

it('returns a receipt back to the supplier and removes the quantity from stock', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $return = Inventory::createReturn($operation, [$operation->moves->first()->id => 4]);

    expect($return->return_id)->toBe($operation->id)
        ->and($return->state)->toBe(OperationState::ASSIGNED)
        ->and($return->source_location_id)->toBe($this->stock->id)
        ->and($return->destinationLocation->type)->toBe(LocationType::SUPPLIER);

    $returnMove = $return->moves->first();

    expect((float) $returnMove->product_uom_qty)->toBe(4.0)
        ->and((float) $returnMove->quantity)->toBe(4.0)
        ->and($returnMove->origin_returned_move_id)->toBe($operation->moves->first()->id)
        ->and($returnMove->additional)->toBeFalse();

    Inventory::completeTransfer($return->refresh());

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(6.0);
});

it('returns the full received quantity', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $return = Inventory::createReturn($operation, [$operation->moves->first()->id => 10]);

    Inventory::completeTransfer($return->refresh());

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(0.0);
});

it('leaves the original receipt untouched by the return', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    Inventory::createReturn($operation, [$operation->moves->first()->id => 4]);

    $operation->refresh();

    expect($operation->state)->toBe(OperationState::DONE)
        ->and($operation->moves)->toHaveCount(1)
        ->and((float) $operation->moves->first()->product_uom_qty)->toBe(10.0);
});

it('refuses to return more than was received', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    expect(fn () => Inventory::createReturn($operation, [$operation->moves->first()->id => 11]))
        ->toThrow(ReturnNotAllowedException::class, Str::before(__('inventories::system.inventory-manager.return.more-than-returnable'), ':'))
        ->and(InventoryHelper::returnOf($operation))->toBeNull();
});

it('counts returns that are still pending when checking the returnable quantity', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $moveId = $operation->moves->first()->id;

    Inventory::createReturn($operation, [$moveId => 6]);

    expect(fn () => Inventory::createReturn($operation->refresh(), [$moveId => 5]))
        ->toThrow(ReturnNotAllowedException::class, Str::before(__('inventories::system.inventory-manager.return.more-than-returnable'), ':'));

    $second = Inventory::createReturn($operation->refresh(), [$moveId => 4]);

    expect((float) $second->moves->first()->product_uom_qty)->toBe(4.0);
});

it('refuses to return a return', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $return = Inventory::createReturn($operation, [$operation->moves->first()->id => 4]);

    Inventory::completeTransfer($return->refresh());

    expect(fn () => Inventory::createReturn($return->refresh(), [$return->moves->first()->id => 2]))
        ->toThrow(ReturnNotAllowedException::class, Str::before(__('inventories::system.inventory-manager.return.return-of-return'), ':'));
});

it('returns more than was received when the setting allows it', function () {
    InventoryHelper::returnSettings(moreThanReceived: true);

    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $return = Inventory::createReturn($operation, [$operation->moves->first()->id => 12]);

    expect((float) $return->moves->first()->product_uom_qty)->toBe(12.0);
});

it('returns a return when the setting allows it', function () {
    InventoryHelper::returnSettings(returns: true);

    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $return = Inventory::createReturn($operation, [$operation->moves->first()->id => 4]);

    Inventory::completeTransfer($return->refresh());

    $returnOfReturn = Inventory::createReturn($return->refresh(), [$return->moves->first()->id => 2]);

    expect($returnOfReturn->return_id)->toBe($return->id)
        ->and((float) $returnOfReturn->moves->first()->product_uom_qty)->toBe(2.0);
});

function partlyValidatedReturnBackorder(Operation $operation, float $returned, float $validated): Operation
{
    $return = Inventory::createReturn($operation, [$operation->moves->first()->id => $returned]);

    InventoryHelper::pick($return->refresh()->moves->first(), $validated);

    Inventory::completeTransfer($return->refresh());

    $backorder = InventoryHelper::backorderOf($return);

    InventoryHelper::pick($backorder->moves->first(), $returned - $validated);

    Inventory::completeTransfer($backorder->refresh());

    return $backorder->refresh();
}

it('leaves the source moves and lines unchanged when a return is created', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $operation->load(['moves.lines', 'moveLines']);

    $snapshot = fn (Operation $operation): array => [
        'moves' => $operation->moves->map(fn (Move $move): array => $move->only([
            'id', 'name', 'reference', 'state', 'source_location_id', 'destination_location_id', 'operation_id', 'product_uom_qty', 'quantity',
        ]))->all(),
        'lines' => $operation->moveLines->map(fn ($line): array => $line->only([
            'id', 'name', 'reference', 'state', 'source_location_id', 'destination_location_id', 'operation_id', 'qty',
        ]))->all(),
    ];

    $before = $snapshot($operation);

    $return = Inventory::createReturn($operation, [$operation->moves->first()->id => 4]);

    $source = Operation::query()->with(['moves', 'moveLines'])->findOrFail($operation->id);

    expect($snapshot($source))->toEqual($before)
        ->and($source->moves->first()->name)->not->toBe($return->name)
        ->and($return->moves)->toHaveCount(1)
        ->and($return->moves->first()->operation_id)->toBe($return->id);
});

it('gives the return moves and lines the return reference and fresh bookkeeping', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $otherUser = User::withoutEvents(fn (): User => User::factory()->create());

    $operation->forceFill(['creator_id' => $otherUser->id])->saveQuietly();

    $sourceMove = $operation->moves->first();

    $packageLevel = PackageLevel::factory()->create([
        'package_id'              => InventoryHelper::package()->id,
        'operation_id'            => $operation->id,
        'destination_location_id' => $operation->destination_location_id,
    ]);

    $sourceMove->forceFill([
        'rule_id'          => Rule::factory()->create()->id,
        'additional'       => true,
        'creator_id'       => $otherUser->id,
        'reservation_date' => now()->subDay(),
        'package_level_id' => $packageLevel->id,
        'alert_Date'       => now()->subDay(),
    ])->saveQuietly();

    $sourceReference = $sourceMove->reference;

    $return = Inventory::createReturn($operation->refresh(), [$sourceMove->id => 4]);

    $returnMove = $return->moves->first();

    expect(auth()->id())->not->toBe($otherUser->id)
        ->and($sourceReference)->toBe($operation->name)
        ->and($sourceMove->refresh()->reference)->toBe($sourceReference)
        ->and($sourceMove->package_level_id)->toBe($packageLevel->id)
        ->and($returnMove->reference)->toBe($return->name)
        ->and($returnMove->lines)->not->toBeEmpty()
        ->and($returnMove->lines->pluck('reference')->unique()->all())->toBe([$return->name])
        ->and($returnMove->rule_id)->toBeNull()
        ->and($returnMove->additional)->toBeFalse()
        ->and($returnMove->package_level_id)->toBeNull()
        ->and($returnMove->alert_Date)->toBeNull()
        ->and($returnMove->scrap_id)->toBeNull()
        ->and($returnMove->creator_id)->toBe(auth()->id())
        ->and($return->creator_id)->toBe(auth()->id());
});

it('leaves the source moves and lines unchanged when a backorder is created', function () {
    $other = InventoryHelper::product();

    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10], [$other, 5]]);

    Inventory::confirmTransfer($operation);

    $operation->refresh()->load(['moves.lines', 'moveLines']);

    $moves = $operation->moves->keyBy('product_id');

    $kept = $moves[$this->product->id];

    $carried = $moves[$other->id];

    $keptBefore = $kept->only(['name', 'reference', 'operation_id', 'state']);

    $keptLinesBefore = $kept->lines->map(fn ($line): array => $line->only(['id', 'name', 'reference', 'operation_id']))->all();

    $carriedName = $carried->name;

    $backorder = Inventory::createBackorder($operation, collect([$carried]));

    $kept->refresh();

    $carried->refresh();

    expect($kept->only(['name', 'reference', 'operation_id', 'state']))->toEqual($keptBefore)
        ->and($kept->lines->map(fn ($line): array => $line->only(['id', 'name', 'reference', 'operation_id']))->all())->toEqual($keptLinesBefore)
        ->and($kept->name)->not->toBe($backorder->name)
        ->and($carried->operation_id)->toBe($backorder->id)
        ->and($carried->name)->toBe($carriedName)
        ->and($carried->reference)->toBe($backorder->name)
        ->and($carried->lines->every(fn ($line): bool => $line->reference === $backorder->name && $line->operation_id === $backorder->id))->toBeTrue();
});

it('refuses to return the backorder of a partly validated return', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $backorder = partlyValidatedReturnBackorder($operation, 6, 2);

    expect($backorder->state)->toBe(OperationState::DONE)
        ->and($backorder->return_id)->toBeNull()
        ->and($backorder->isReturn())->toBeTrue();

    expect(fn () => Inventory::createReturn($backorder, [$backorder->moves->first()->id => 1]))
        ->toThrow(ReturnNotAllowedException::class, Str::before(__('inventories::system.inventory-manager.return.return-of-return'), ':'));
});

it('returns the backorder of a partly validated return when the setting allows it', function () {
    InventoryHelper::returnSettings(returns: true);

    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $backorder = partlyValidatedReturnBackorder($operation, 6, 2);

    $returnOfBackorder = Inventory::createReturn($backorder, [$backorder->moves->first()->id => 1]);

    expect($returnOfBackorder->return_id)->toBe($backorder->id);
});

it('counts a return validated short without a backorder at its done quantity', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $sourceMove = $operation->moves->first();

    $return = Inventory::createReturn($operation, [$sourceMove->id => 5]);

    InventoryHelper::pick($return->refresh()->moves->first(), 3);

    Inventory::completeTransfer($return->refresh(), cancelBackorder: true);

    $returnMove = $return->refresh()->moves->first();

    expect($returnMove->state)->toBe(MoveState::DONE)
        ->and((float) $returnMove->product_uom_qty)->toBe(5.0)
        ->and((float) $returnMove->quantity)->toBe(3.0)
        ->and(InventoryHelper::backorderOf($return))->toBeNull()
        ->and($sourceMove->refresh()->returnableQuantity())->toBe(7.0);

    expect(fn () => Inventory::createReturn($operation->refresh(), [$sourceMove->id => 8]))
        ->toThrow(ReturnNotAllowedException::class, Str::before(__('inventories::system.inventory-manager.return.more-than-returnable'), ':'));

    $second = Inventory::createReturn($operation->refresh(), [$sourceMove->id => 7]);

    expect((float) $second->moves->first()->product_uom_qty)->toBe(7.0);
});

it('ignores cancelled returns when checking the returnable quantity', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $sourceMove = $operation->moves->first();

    $return = Inventory::createReturn($operation, [$sourceMove->id => 4]);

    Inventory::cancelTransfer($return->refresh());

    expect($sourceMove->refresh()->returnableQuantity())->toBe(10.0);
});

it('ignores relations loaded before another return was created when checking the returnable quantity', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $operation->load('moves.returnedMoves');

    $moveId = $operation->moves->first()->id;

    Inventory::createReturn(Operation::query()->findOrFail($operation->id), [$moveId => 6]);

    expect($operation->moves->first()->returnedMoves)->toHaveCount(0);

    expect(fn () => Inventory::createReturn($operation, [$moveId => 5]))
        ->toThrow(ReturnNotAllowedException::class, Str::before(__('inventories::system.inventory-manager.return.more-than-returnable'), ':'));
});

it('refuses a negative return quantity', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    expect(fn () => Inventory::createReturn($operation, [$operation->moves->first()->id => -2]))
        ->toThrow(ReturnNotAllowedException::class, Str::before(__('inventories::system.inventory-manager.return.negative-quantity'), ':'))
        ->and(InventoryHelper::returnOf($operation))->toBeNull();
});

it('refuses a return where every quantity is zero', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    expect(fn () => Inventory::createReturn($operation, [$operation->moves->first()->id => 0]))
        ->toThrow(ReturnNotAllowedException::class, __('inventories::system.inventory-manager.return.nothing-to-return'))
        ->and(fn () => Inventory::createReturn($operation, []))
        ->toThrow(ReturnNotAllowedException::class, __('inventories::system.inventory-manager.return.nothing-to-return'))
        ->and(InventoryHelper::returnOf($operation))->toBeNull();
});

it('skips the lines returned with a zero quantity', function () {
    $other = InventoryHelper::product();

    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10], [$other, 5]]);

    Inventory::confirmTransfer($operation);

    Inventory::completeTransfer($operation->refresh());

    $operation->refresh();

    $moves = $operation->moves->keyBy('product_id');

    $return = Inventory::createReturn($operation, [
        $moves[$this->product->id]->id => 3,
        $moves[$other->id]->id         => 0,
    ]);

    expect($return->moves)->toHaveCount(1)
        ->and($return->moves->first()->product_id)->toBe($this->product->id)
        ->and((float) $return->moves->first()->product_uom_qty)->toBe(3.0)
        ->and($moves[$other->id]->refresh()->returnableQuantity())->toBe(5.0);
});

it('returns in the unit of the source move and converts it for stock', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [
        [$this->product, 2, InventoryHelper::dozensUom()],
    ]);

    Inventory::confirmTransfer($operation);

    Inventory::completeTransfer($operation->refresh());

    $sourceMove = $operation->refresh()->moves->first();

    $return = Inventory::createReturn($operation, [$sourceMove->id => 1]);

    $returnMove = $return->moves->first();

    expect($returnMove->uom_id)->toBe(InventoryHelper::dozensUom()->id)
        ->and((float) $returnMove->product_uom_qty)->toBe(1.0)
        ->and((float) $returnMove->product_qty)->toBe(12.0)
        ->and($sourceMove->refresh()->returnableQuantity())->toBe(1.0);

    expect(fn () => Inventory::createReturn($operation->refresh(), [$sourceMove->id => 1.5]))
        ->toThrow(ReturnNotAllowedException::class, Str::before(__('inventories::system.inventory-manager.return.more-than-returnable'), ':'));

    Inventory::completeTransfer($return->refresh());

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(12.0);
});

it('receives more than the demanded quantity without a backorder', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10, 12);

    expect($operation->state)->toBe(OperationState::DONE)
        ->and((float) $operation->moves->first()->quantity)->toBe(12.0)
        ->and(InventoryHelper::backorderOf($operation))->toBeNull();

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(12.0);
});

it('receives an exact decimal quantity', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 2.5]]);

    $move = $operation->moves->first();

    expect((float) $move->product_uom_qty)->toBe(2.5)
        ->and((float) $move->product_qty)->toBe(2.5);

    Inventory::confirmTransfer($operation);

    Inventory::completeTransfer($operation->refresh());

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(2.5);
});

it('backorders the decimal remainder of a partially received receipt', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 2.5, 1.25);

    $backorder = InventoryHelper::backorderOf($operation);

    expect($backorder)->not->toBeNull()
        ->and((float) $backorder->moves->first()->product_uom_qty)->toBe(1.25);

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(1.25);
});

it('converts the move demand into the product uom', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [
        [$this->product, 1, InventoryHelper::dozensUom()],
    ]);

    $move = $operation->moves->first();

    expect((float) $move->product_uom_qty)->toBe(1.0)
        ->and((float) $move->product_qty)->toBe(12.0);
});

it('receives a dozen as twelve units into stock', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [
        [$this->product, 1, InventoryHelper::dozensUom()],
    ]);

    Inventory::confirmTransfer($operation);

    Inventory::completeTransfer($operation->refresh());

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(12.0);
});

it('rounds a partial dozen into whole product units', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [
        [$this->product, 0.5, InventoryHelper::dozensUom()],
    ]);

    $move = $operation->moves->first();

    expect((float) $move->product_uom_qty)->toBe(0.5)
        ->and((float) $move->product_qty)->toBe(6.0);

    Inventory::confirmTransfer($operation);

    Inventory::completeTransfer($operation->refresh());

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(6.0);
});

it('creates one move per product on a multi product receipt', function () {
    $other = InventoryHelper::product();

    $operation = InventoryHelper::receipt($this->warehouse, [
        [$this->product, 10],
        [$other, 4],
    ]);

    expect($operation->moves)->toHaveCount(2);

    Inventory::confirmTransfer($operation);

    Inventory::completeTransfer($operation->refresh());

    $operation->refresh();

    expect($operation->state)->toBe(OperationState::DONE)
        ->and($operation->moves->pluck('state')->unique()->all())->toBe([MoveState::DONE]);

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(10.0)
        ->and(InventoryHelper::onHand($other, $this->stock))->toBe(4.0);
});

it('merges two moves for the same product into one on confirm', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [
        [$this->product, 4],
        [$this->product, 6],
    ]);

    expect($operation->moves)->toHaveCount(2);

    Inventory::confirmTransfer($operation);

    $operation->refresh();

    expect($operation->moves)->toHaveCount(1)
        ->and((float) $operation->moves->first()->product_uom_qty)->toBe(10.0);
});

it('does not merge moves for different products', function () {
    $other = InventoryHelper::product();

    $operation = InventoryHelper::receipt($this->warehouse, [
        [$this->product, 4],
        [$other, 6],
    ]);

    Inventory::confirmTransfer($operation);

    expect($operation->refresh()->moves)->toHaveCount(2);
});

it('refuses to validate a lot tracked receipt when no lot name is given', function () {
    InventoryHelper::trackLots($this->warehouse->inType);

    $product = InventoryHelper::lotTrackedProduct();

    $operation = InventoryHelper::receipt($this->warehouse, [[$product, 10]]);

    Inventory::confirmTransfer($operation);

    expect(fn () => Inventory::completeTransfer($operation->refresh()))
        ->toThrow(Exception::class, Str::before(__('inventories::system.inventory-manager.validate.missing-lot-serial-number'), ':'));
});

it('creates the lot named on the move line when the receipt is validated', function () {
    InventoryHelper::trackLots($this->warehouse->inType);

    $product = InventoryHelper::lotTrackedProduct();

    $operation = InventoryHelper::receipt($this->warehouse, [[$product, 10]]);

    Inventory::confirmTransfer($operation);

    InventoryHelper::nameLines($operation->refresh()->moves->first(), ['LOT-A']);

    Inventory::completeTransfer($operation->refresh());

    expect(InventoryHelper::lotsOf($product))->toBe(['LOT-A']);

    $line = $operation->refresh()->moves->first()->lines->first();

    expect($line->lot_id)->not->toBeNull();

    $quant = InventoryHelper::quantOf($product, $this->stock, $line->lot_id);

    expect($quant)->not->toBeNull()
        ->and((float) $quant->quantity)->toBe(10.0);
});

it('reuses an existing lot when the same lot name is received twice', function () {
    InventoryHelper::trackLots($this->warehouse->inType);

    $product = InventoryHelper::lotTrackedProduct();

    foreach ([10, 5] as $qty) {
        $operation = InventoryHelper::receipt($this->warehouse, [[$product, $qty]]);

        Inventory::confirmTransfer($operation);

        InventoryHelper::nameLines($operation->refresh()->moves->first(), ['LOT-A']);

        Inventory::completeTransfer($operation->refresh());
    }

    expect(InventoryHelper::lotsOf($product))->toBe(['LOT-A'])
        ->and(InventoryHelper::onHand($product, $this->stock))->toBe(15.0);
});

it('keeps two different lots of the same product apart in stock', function () {
    InventoryHelper::trackLots($this->warehouse->inType);

    $product = InventoryHelper::lotTrackedProduct();

    foreach (['LOT-A' => 10, 'LOT-B' => 4] as $name => $qty) {
        $operation = InventoryHelper::receipt($this->warehouse, [[$product, $qty]]);

        Inventory::confirmTransfer($operation);

        InventoryHelper::nameLines($operation->refresh()->moves->first(), [$name]);

        Inventory::completeTransfer($operation->refresh());
    }

    expect(InventoryHelper::lotsOf($product))->toBe(['LOT-A', 'LOT-B'])
        ->and(InventoryHelper::onHand($product, $this->stock))->toBe(14.0);
});

it('creates one move line per unit for a serial tracked receipt', function () {
    InventoryHelper::trackLots($this->warehouse->inType);

    $product = InventoryHelper::serialTrackedProduct();

    $operation = InventoryHelper::receipt($this->warehouse, [[$product, 3]]);

    Inventory::confirmTransfer($operation);

    $move = $operation->refresh()->moves->first();

    expect($move->lines)->toHaveCount(3)
        ->and(InventoryHelper::lineQuantities($move))->toBe([1.0, 1.0, 1.0]);
});

it('creates one lot per serial number when the receipt is validated', function () {
    InventoryHelper::trackLots($this->warehouse->inType);

    $product = InventoryHelper::serialTrackedProduct();

    $operation = InventoryHelper::receipt($this->warehouse, [[$product, 3]]);

    Inventory::confirmTransfer($operation);

    InventoryHelper::nameLines($operation->refresh()->moves->first(), ['SN-1', 'SN-2', 'SN-3']);

    Inventory::completeTransfer($operation->refresh());

    expect(InventoryHelper::lotsOf($product))->toBe(['SN-1', 'SN-2', 'SN-3'])
        ->and(InventoryHelper::onHand($product, $this->stock))->toBe(3.0);
});

it('does not explode a serial receipt into unit lines when the operation type tracks no lots', function () {
    InventoryHelper::trackLots($this->warehouse->inType, create: false, existing: false);

    $product = InventoryHelper::serialTrackedProduct();

    $operation = InventoryHelper::receipt($this->warehouse, [[$product, 3]]);

    Inventory::confirmTransfer($operation);

    expect($operation->refresh()->moves->first()->lines)->toHaveCount(1);
});

it('does not mark a move additional when the engine adds it to a confirmed receipt', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    $move = addMoveTo($operation->refresh(), $this->product, 5);

    expect($move->refresh()->additional)->toBeFalse()
        ->and($move->state)->toBe(MoveState::DRAFT);
});

it('marks a move additional and auto confirms it when manually added to a confirmed receipt', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    $other = InventoryHelper::product();

    Move::markNextAsAdditional();

    $move = addMoveTo($operation->refresh(), $other, 5);

    expect($move->additional)->toBeTrue()
        ->and($move->refresh()->state)->not->toBe(MoveState::DRAFT);
});

it('consumes the manual add context on the first move so a second is not additional', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    $firstProduct = InventoryHelper::product();
    $secondProduct = InventoryHelper::product();

    Move::markNextAsAdditional();

    $first = addMoveTo($operation->refresh(), $firstProduct, 5);
    $second = addMoveTo($operation->refresh(), $secondProduct, 5);

    expect($first->additional)->toBeTrue()
        ->and($second->refresh()->additional)->toBeFalse()
        ->and(Move::flagsNextAsAdditional())->toBeFalse();
});

it('forces a manually added move to done when the receipt is already done', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    Move::markNextAsAdditional();

    $move = addMoveTo($operation->refresh(), $this->product, 5);

    expect($move->additional)->toBeTrue()
        ->and($move->state)->toBe(MoveState::DONE);
});

it('throws when splitting a draft move', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    expect(fn () => $operation->moves->first()->split(5))
        ->toThrow(Exception::class, __('inventories::system.move.split-draft'));
});

it('throws when splitting a validated move', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    expect(fn () => $operation->refresh()->moves->first()->split(5))
        ->toThrow(Exception::class, __('inventories::system.move.split-done-or-cancel'));
});

it('throws when checking availability on an operation with no moves', function () {
    $operation = InventoryHelper::operation($this->warehouse->inType, []);

    expect(fn () => Inventory::reserveTransfer($operation))
        ->toThrow(Exception::class, __('inventories::system.inventory-manager.check-availability.no-moves'));
});

it('throws when reserving without a quantity', function () {
    expect(fn () => ProductQuantity::applyReservationDelta(
        product: $this->product,
        location: $this->stock,
        delta: 0,
    ))->toThrow(Exception::class, __('inventories::system.product-quantity.quantity-not-set'));
});

it('throws when the same serial number is assigned to two move lines', function () {
    InventoryHelper::trackLots($this->warehouse->inType);

    $product = InventoryHelper::serialTrackedProduct();

    $lot = InventoryHelper::lot($product, 'SN-1');

    $operation = InventoryHelper::receipt($this->warehouse, [[$product, 2]]);

    Inventory::confirmTransfer($operation);

    $operation->refresh()->moves->first()->lines->each(fn ($line) => $line->update(['lot_id' => $lot->id]));

    expect(fn () => Inventory::completeTransfer($operation->refresh()))
        ->toThrow(Exception::class, Str::before(__('inventories::system.move.serial-already-assigned'), ':'));
});

it('throws when validating a move line with a negative done quantity', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    $move = $operation->refresh()->moves->first();

    $move->update(['quantity' => 10]);

    $move->refresh()->lines->first()->forceFill(['qty' => -1])->saveQuietly();

    expect(fn () => Inventory::completeTransfer($operation->refresh()))
        ->toThrow(Exception::class, __('inventories::system.inventory-manager.validate.no-negative-quantities'));
});

it('throws when a move line quantity violates the unit rounding precision', function () {
    $category = UOMCategory::factory()->create();

    $uom = UOM::factory()->reference()->create([
        'rounding'    => 1.0,
        'category_id' => $category->id,
    ]);

    $product = InventoryHelper::product(['uom_id' => $uom->id, 'uom_po_id' => $uom->id]);

    $operation = InventoryHelper::receipt($this->warehouse, [[$product, 10]]);

    Inventory::confirmTransfer($operation);

    $move = $operation->refresh()->moves->first();

    $move->update(['quantity' => 10]);

    $move->refresh()->lines->first()->forceFill(['qty' => 0.5])->saveQuietly();

    expect(fn () => Inventory::completeTransfer($operation->refresh()))
        ->toThrow(Exception::class, Str::before(__('inventories::system.inventory-manager.validate.quantity-rounding-mismatch'), ':'));
});

it('refuses to return a transfer that is not done', function () {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    expect(fn () => Inventory::createReturn($operation->refresh(), [$operation->moves->first()->id => 2]))
        ->toThrow(ReturnNotAllowedException::class, Str::before(__('inventories::system.inventory-manager.return.not-done'), ':'))
        ->and(InventoryHelper::returnOf($operation))->toBeNull();
});

it('ignores a scrapped or unfinished source move even when more than received may be returned', function () {
    InventoryHelper::returnSettings(moreThanReceived: true);

    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $move = $operation->moves->first();

    $move->forceFill(['is_scraped' => true])->saveQuietly();

    expect(fn () => Inventory::createReturn($operation->refresh(), [$move->id => 3]))
        ->toThrow(ReturnNotAllowedException::class, __('inventories::system.inventory-manager.return.nothing-to-return'));

    $move->forceFill(['is_scraped' => false, 'state' => MoveState::CANCELED])->saveQuietly();

    expect(fn () => Inventory::createReturn($operation->refresh(), [$move->id => 3]))
        ->toThrow(ReturnNotAllowedException::class, __('inventories::system.inventory-manager.return.nothing-to-return'))
        ->and(InventoryHelper::returnOf($operation))->toBeNull();
});

it('refuses a zero quantity even when more than received may be returned', function () {
    InventoryHelper::returnSettings(moreThanReceived: true);

    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    expect(fn () => Inventory::createReturn($operation, [$operation->moves->first()->id => 0]))
        ->toThrow(ReturnNotAllowedException::class, __('inventories::system.inventory-manager.return.nothing-to-return'));
});

it('counts the open backorder of a partly validated return as still to be returned', function () {
    $operation = validatedOneStepReceipt($this->warehouse, $this->product, 10);

    $return = Inventory::createReturn($operation, [$operation->moves->first()->id => 6]);

    InventoryHelper::pick($return->refresh()->moves->first(), 4);

    Inventory::completeTransfer($return->refresh());

    expect(InventoryHelper::backorderOf($return)->state)->not->toBe(OperationState::DONE);

    $move = $operation->refresh()->moves->first();

    expect($move->returnableQuantity())->toEqualWithDelta(4.0, 0.0001)
        ->and(fn () => Inventory::createReturn($operation, [$move->id => 5]))
        ->toThrow(ReturnNotAllowedException::class, Str::before(__('inventories::system.inventory-manager.return.more-than-returnable'), ':'));
});

it('does not fill a lot from stock held at the vendor location when more is received than expected', function () {
    $product = InventoryHelper::lotTrackedProduct();

    $operation = InventoryHelper::receipt($this->warehouse, [[$product, 5]]);

    InventoryHelper::stockUp($product, $operation->sourceLocation, 3, InventoryHelper::lot($product, 'VENDOR-LOT')->id);

    Inventory::confirmTransfer($operation);

    $move = InventoryHelper::pick($operation->refresh()->moves->first(), 7);

    expect($move->lines->pluck('lot_id')->filter()->all())->toBe([])
        ->and($move->lines->pluck('source_location_id')->unique()->all())->toBe([$operation->source_location_id]);
});
