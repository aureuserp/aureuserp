<?php

use Webkul\Inventory\Enums\LocationType;
use Webkul\Inventory\Enums\MoveState;
use Webkul\Inventory\Enums\OperationState;
use Webkul\Inventory\Enums\ProcureMethod;
use Webkul\Inventory\Enums\ReceptionStep;
use Webkul\Inventory\Facades\Inventory;
use Webkul\Inventory\Models\Operation;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../Helpers/InventoryHelper.php';

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('inventories');

    InventoryHelper::actingAsAdmin();

    $this->warehouse = InventoryHelper::warehouse(ReceptionStep::THREE_STEPS);
    $this->product = InventoryHelper::product();
    $this->stock = $this->warehouse->lotStockLocation;
    $this->input = $this->warehouse->inputStockLocation;
    $this->quality = $this->warehouse->qcStockLocation;
});

function qualityOperation($warehouse): ?Operation
{
    return Operation::query()
        ->where('operation_type_id', $warehouse->qc_type_id)
        ->whereNull('back_order_id')
        ->first();
}

function threeStepStorageOperation($warehouse): ?Operation
{
    return Operation::query()
        ->where('operation_type_id', $warehouse->store_type_id)
        ->whereNull('back_order_id')
        ->first();
}

function validatedThreeStepReceiptLeg($warehouse, $product, float $demand, ?float $picked = null): Operation
{
    $operation = InventoryHelper::receipt($warehouse, [[$product, $demand]]);

    Inventory::confirmTransfer($operation);

    if ($picked !== null) {
        InventoryHelper::pick($operation->refresh()->moves->first(), $picked);
    }

    Inventory::completeTransfer($operation->refresh());

    return $operation->refresh();
}

function validatedThreeStepQuality($warehouse, $product, float $demand, ?float $picked = null): Operation
{
    validatedThreeStepReceiptLeg($warehouse, $product, $demand);

    $quality = qualityOperation($warehouse);

    if ($picked !== null) {
        InventoryHelper::pick($quality->refresh()->moves->first(), $picked);
    }

    Inventory::completeTransfer($quality->refresh());

    return $quality->refresh();
}

it('routes the receipt leg from the supplier into the input location', function (): void {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    expect($operation->operation_type_id)->toBe($this->warehouse->in_type_id)
        ->and($operation->sourceLocation->type)->toBe(LocationType::SUPPLIER)
        ->and($operation->destination_location_id)->toBe($this->input->id);
});

it('creates no quality operation before the receipt leg is validated', function (): void {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    expect(qualityOperation($this->warehouse))->toBeNull();
});

it('pushes a quality operation from input to quality control when the receipt leg is validated', function (): void {
    validatedThreeStepReceiptLeg($this->warehouse, $this->product, 10);

    $quality = qualityOperation($this->warehouse);

    expect($quality)->not->toBeNull()
        ->and($quality->moves)->toHaveCount(1);

    $move = $quality->moves->first();

    expect($move->operation_type_id)->toBe($this->warehouse->qc_type_id)
        ->and($move->source_location_id)->toBe($this->input->id)
        ->and($move->destination_location_id)->toBe($this->quality->id)
        ->and($move->procure_method)->toBe(ProcureMethod::MAKE_TO_ORDER)
        ->and((float) $move->product_uom_qty)->toBe(10.0);
});

it('does not push the storage operation until quality control is validated', function (): void {
    validatedThreeStepReceiptLeg($this->warehouse, $this->product, 10);

    expect(threeStepStorageOperation($this->warehouse))->toBeNull();

    expect(InventoryHelper::onHand($this->product, $this->input))->toBe(10.0)
        ->and(InventoryHelper::onHand($this->product, $this->quality))->toBe(0.0)
        ->and(InventoryHelper::onHand($this->product, $this->stock))->toBe(0.0);
});

it('reserves the quality move against the input location', function (): void {
    validatedThreeStepReceiptLeg($this->warehouse, $this->product, 10);

    $move = qualityOperation($this->warehouse)->moves->first();

    expect($move->state)->toBe(MoveState::ASSIGNED)
        ->and((float) $move->quantity)->toBe(10.0)
        ->and($move->lines)->toHaveCount(1);

    expect(InventoryHelper::reserved($this->product, $this->input))->toBe(10.0);
});

it('parks the quantity in quality control after quality is validated', function (): void {
    validatedThreeStepQuality($this->warehouse, $this->product, 10);

    expect(InventoryHelper::onHand($this->product, $this->input))->toBe(0.0)
        ->and(InventoryHelper::onHand($this->product, $this->quality))->toBe(10.0)
        ->and(InventoryHelper::onHand($this->product, $this->stock))->toBe(0.0);
});

it('pushes a storage operation from quality control to stock when quality is validated', function (): void {
    validatedThreeStepQuality($this->warehouse, $this->product, 10);

    $storage = threeStepStorageOperation($this->warehouse);

    expect($storage)->not->toBeNull()
        ->and($storage->moves)->toHaveCount(1);

    $move = $storage->moves->first();

    expect($move->operation_type_id)->toBe($this->warehouse->store_type_id)
        ->and($move->source_location_id)->toBe($this->quality->id)
        ->and($move->destination_location_id)->toBe($this->stock->id)
        ->and($move->procure_method)->toBe(ProcureMethod::MAKE_TO_ORDER)
        ->and($move->state)->toBe(MoveState::ASSIGNED);

    expect(InventoryHelper::reserved($this->product, $this->quality))->toBe(10.0);
});

it('links the quality move back to the receipt move as its origin', function (): void {
    $receipt = validatedThreeStepReceiptLeg($this->warehouse, $this->product, 10);

    $receiptMove = $receipt->moves->first();
    $qualityMove = qualityOperation($this->warehouse)->moves->first();

    expect($receiptMove->moveDestinations->pluck('id')->all())->toContain($qualityMove->id)
        ->and($qualityMove->moveOrigins->pluck('id')->all())->toContain($receiptMove->id);
});

it('links the storage move back to the quality move as its origin', function (): void {
    $quality = validatedThreeStepQuality($this->warehouse, $this->product, 10);

    $qualityMove = $quality->moves->first();
    $storageMove = threeStepStorageOperation($this->warehouse)->moves->first();

    expect($qualityMove->moveDestinations->pluck('id')->all())->toContain($storageMove->id)
        ->and($storageMove->moveOrigins->pluck('id')->all())->toContain($qualityMove->id);
});

it('lands the quantity in stock only after all three legs are validated', function (): void {
    validatedThreeStepQuality($this->warehouse, $this->product, 10);

    $storage = threeStepStorageOperation($this->warehouse);

    Inventory::completeTransfer($storage->refresh());

    expect($storage->refresh()->state)->toBe(OperationState::DONE)
        ->and(InventoryHelper::onHand($this->product, $this->input))->toBe(0.0)
        ->and(InventoryHelper::onHand($this->product, $this->quality))->toBe(0.0)
        ->and(InventoryHelper::onHand($this->product, $this->stock))->toBe(10.0)
        ->and(InventoryHelper::reserved($this->product, $this->stock))->toBe(0.0);
});

it('stops pushing once the goods reach stock', function (): void {
    validatedThreeStepQuality($this->warehouse, $this->product, 10);

    $storage = threeStepStorageOperation($this->warehouse);

    Inventory::completeTransfer($storage->refresh());

    expect($storage->refresh()->moves->first()->moveDestinations)->toHaveCount(0)
        ->and(InventoryHelper::operationCount($this->warehouse))->toBe(3);
});

it('backorders the receipt leg and pushes only the received quantity into quality', function (): void {
    $operation = validatedThreeStepReceiptLeg($this->warehouse, $this->product, 10, 4);

    $backorder = InventoryHelper::backorderOf($operation);

    expect($backorder)->not->toBeNull()
        ->and($backorder->operation_type_id)->toBe($this->warehouse->in_type_id)
        ->and((float) $backorder->moves->first()->product_uom_qty)->toBe(6.0);

    expect((float) qualityOperation($this->warehouse)->moves->first()->product_uom_qty)->toBe(4.0)
        ->and(InventoryHelper::onHand($this->product, $this->input))->toBe(4.0);
});

it('merges the second push into the existing quality move when the receipt backorder is validated', function (): void {
    $operation = validatedThreeStepReceiptLeg($this->warehouse, $this->product, 10, 4);

    $backorder = InventoryHelper::backorderOf($operation);

    Inventory::completeTransfer($backorder->refresh());

    $quality = qualityOperation($this->warehouse);

    expect($quality->refresh()->moves)->toHaveCount(1)
        ->and((float) $quality->moves->first()->product_uom_qty)->toBe(10.0);

    expect(InventoryHelper::onHand($this->product, $this->input))->toBe(10.0)
        ->and(InventoryHelper::reserved($this->product, $this->input))->toBe(10.0);
});

it('backorders the quality leg and pushes only the validated quantity into storage', function (): void {
    $quality = validatedThreeStepQuality($this->warehouse, $this->product, 10, 4);

    $backorder = InventoryHelper::backorderOf($quality);

    expect($backorder)->not->toBeNull()
        ->and($backorder->operation_type_id)->toBe($this->warehouse->qc_type_id)
        ->and((float) $backorder->moves->first()->product_uom_qty)->toBe(6.0);

    expect((float) threeStepStorageOperation($this->warehouse)->moves->first()->product_uom_qty)->toBe(4.0);

    expect(InventoryHelper::onHand($this->product, $this->input))->toBe(6.0)
        ->and(InventoryHelper::onHand($this->product, $this->quality))->toBe(4.0);
});

it('backorders the storage leg when it is partially validated', function (): void {
    validatedThreeStepQuality($this->warehouse, $this->product, 10);

    $storage = threeStepStorageOperation($this->warehouse);

    InventoryHelper::pick($storage->refresh()->moves->first(), 4);

    Inventory::completeTransfer($storage->refresh());

    $backorder = InventoryHelper::backorderOf($storage->refresh());

    expect($backorder)->not->toBeNull()
        ->and($backorder->operation_type_id)->toBe($this->warehouse->store_type_id)
        ->and((float) $backorder->moves->first()->product_uom_qty)->toBe(6.0);

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(4.0)
        ->and(InventoryHelper::onHand($this->product, $this->quality))->toBe(6.0);
});

it('creates no receipt backorder when validating with cancelBackorder', function (): void {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    InventoryHelper::pick($operation->refresh()->moves->first(), 4);

    Inventory::completeTransfer($operation->refresh(), cancelBackorder: true);

    expect(InventoryHelper::backorderOf($operation->refresh()))->toBeNull()
        ->and((float) qualityOperation($this->warehouse)->moves->first()->product_uom_qty)->toBe(4.0);
});

it('cancels the receipt leg and pushes nothing', function (): void {
    $operation = InventoryHelper::receipt($this->warehouse, [[$this->product, 10]]);

    Inventory::confirmTransfer($operation);

    Inventory::cancelTransfer($operation->refresh());

    expect($operation->refresh()->state)->toBe(OperationState::CANCELED)
        ->and(qualityOperation($this->warehouse))->toBeNull()
        ->and(InventoryHelper::onHand($this->product, $this->input))->toBe(0.0);
});

it('cancels the quality leg and releases the input reservation', function (): void {
    validatedThreeStepReceiptLeg($this->warehouse, $this->product, 10);

    $quality = qualityOperation($this->warehouse);

    Inventory::cancelTransfer($quality->refresh());

    expect($quality->refresh()->state)->toBe(OperationState::CANCELED)
        ->and($quality->moves->first()->state)->toBe(MoveState::CANCELED)
        ->and(threeStepStorageOperation($this->warehouse))->toBeNull();

    expect(InventoryHelper::onHand($this->product, $this->input))->toBe(10.0)
        ->and(InventoryHelper::reserved($this->product, $this->input))->toBe(0.0);
});

it('cancels the storage leg and releases the quality reservation', function (): void {
    validatedThreeStepQuality($this->warehouse, $this->product, 10);

    $storage = threeStepStorageOperation($this->warehouse);

    Inventory::cancelTransfer($storage->refresh());

    expect($storage->refresh()->state)->toBe(OperationState::CANCELED);

    expect(InventoryHelper::onHand($this->product, $this->quality))->toBe(10.0)
        ->and(InventoryHelper::reserved($this->product, $this->quality))->toBe(0.0);
});

it('unreserves the quality move and drops it back to confirmed', function (): void {
    validatedThreeStepReceiptLeg($this->warehouse, $this->product, 10);

    $quality = qualityOperation($this->warehouse);

    Inventory::releaseMoves($quality->refresh()->moves);

    $move = $quality->refresh()->moves->first();

    expect($move->state)->toBe(MoveState::CONFIRMED)
        ->and((float) $move->quantity)->toBe(0.0)
        ->and($move->lines)->toHaveCount(0);

    expect(InventoryHelper::reserved($this->product, $this->input))->toBe(0.0)
        ->and(InventoryHelper::onHand($this->product, $this->input))->toBe(10.0);
});

it('unreserves the storage move and drops it back to confirmed', function (): void {
    validatedThreeStepQuality($this->warehouse, $this->product, 10);

    $storage = threeStepStorageOperation($this->warehouse);

    Inventory::releaseMoves($storage->refresh()->moves);

    $move = $storage->refresh()->moves->first();

    expect($move->state)->toBe(MoveState::CONFIRMED)
        ->and($move->lines)->toHaveCount(0);

    expect(InventoryHelper::reserved($this->product, $this->quality))->toBe(0.0);
});

it('returns the receipt leg back to the supplier and unreserves the quality move', function (): void {
    $operation = validatedThreeStepReceiptLeg($this->warehouse, $this->product, 10);

    $qualityMove = qualityOperation($this->warehouse)->moves->first();

    expect($qualityMove->state)->toBe(MoveState::ASSIGNED);

    $return = Inventory::createReturn($operation, [$operation->moves->first()->id => 4]);

    expect($return->return_id)->toBe($operation->id)
        ->and($return->source_location_id)->toBe($this->input->id)
        ->and($return->destinationLocation->type)->toBe(LocationType::SUPPLIER);

    expect($qualityMove->refresh()->state)->not->toBe(MoveState::ASSIGNED)
        ->and((float) $qualityMove->quantity)->toBe(0.0);

    Inventory::completeTransfer($return->refresh());

    expect(InventoryHelper::onHand($this->product, $this->input))->toBe(6.0);
});

it('returns the quality leg from quality control back into input', function (): void {
    $quality = validatedThreeStepQuality($this->warehouse, $this->product, 10);

    $return = Inventory::createReturn($quality, [$quality->moves->first()->id => 3]);

    expect($return->return_id)->toBe($quality->id)
        ->and($return->source_location_id)->toBe($this->quality->id)
        ->and($return->destination_location_id)->toBe($this->input->id);

    Inventory::completeTransfer($return->refresh());

    expect(InventoryHelper::onHand($this->product, $this->quality))->toBe(7.0)
        ->and(InventoryHelper::onHand($this->product, $this->input))->toBe(3.0);
});

it('returns the storage leg from stock back into quality control', function (): void {
    validatedThreeStepQuality($this->warehouse, $this->product, 10);

    $storage = threeStepStorageOperation($this->warehouse);

    Inventory::completeTransfer($storage->refresh());

    $storage->refresh();

    $return = Inventory::createReturn($storage, [$storage->moves->first()->id => 3]);

    expect($return->source_location_id)->toBe($this->stock->id)
        ->and($return->destination_location_id)->toBe($this->quality->id);

    Inventory::completeTransfer($return->refresh());

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(7.0)
        ->and(InventoryHelper::onHand($this->product, $this->quality))->toBe(3.0);
});

it('receives more than the demanded quantity and pushes the whole received amount', function (): void {
    validatedThreeStepReceiptLeg($this->warehouse, $this->product, 10, 12);

    expect(InventoryHelper::onHand($this->product, $this->input))->toBe(12.0)
        ->and((float) qualityOperation($this->warehouse)->moves->first()->product_uom_qty)->toBe(12.0);
});

it('creates one quality move per product on a multi product receipt', function (): void {
    $other = InventoryHelper::product();

    $operation = InventoryHelper::receipt($this->warehouse, [
        [$this->product, 10],
        [$other, 4],
    ]);

    Inventory::confirmTransfer($operation);

    Inventory::completeTransfer($operation->refresh());

    $quality = qualityOperation($this->warehouse);

    expect($quality->moves)->toHaveCount(2);

    $byProduct = $quality->moves->keyBy('product_id');

    expect((float) $byProduct[$this->product->id]->product_uom_qty)->toBe(10.0)
        ->and((float) $byProduct[$other->id]->product_uom_qty)->toBe(4.0);
});

it('pushes a dozen received as twelve units through the whole chain', function (): void {
    $operation = InventoryHelper::receipt($this->warehouse, [
        [$this->product, 1, InventoryHelper::dozensUom()],
    ]);

    Inventory::confirmTransfer($operation);

    Inventory::completeTransfer($operation->refresh());

    expect(InventoryHelper::onHand($this->product, $this->input))->toBe(12.0);

    $quality = qualityOperation($this->warehouse);

    Inventory::completeTransfer($quality->refresh());

    $storage = threeStepStorageOperation($this->warehouse);

    Inventory::completeTransfer($storage->refresh());

    expect(InventoryHelper::onHand($this->product, $this->stock))->toBe(12.0);
});

it('creates the lot at the receipt leg and carries it into stock through quality and storage', function (): void {
    InventoryHelper::trackLots($this->warehouse->inType);

    $product = InventoryHelper::lotTrackedProduct();

    $operation = InventoryHelper::receipt($this->warehouse, [[$product, 10]]);

    Inventory::confirmTransfer($operation);

    InventoryHelper::nameLines($operation->refresh()->moves->first(), ['LOT-A']);

    Inventory::completeTransfer($operation->refresh());

    expect(InventoryHelper::lotsOf($product))->toBe(['LOT-A'])
        ->and(InventoryHelper::onHand($product, $this->input))->toBe(10.0);

    $quality = qualityOperation($this->warehouse);
    $qualityLine = $quality->moves->first()->lines->first();

    expect($qualityLine->lot_id)->not->toBeNull();

    Inventory::completeTransfer($quality->refresh());

    expect(InventoryHelper::onHand($product, $this->quality))->toBe(10.0)
        ->and(InventoryHelper::onHand($product, $this->input))->toBe(0.0);

    $storage = threeStepStorageOperation($this->warehouse);
    $storageLine = $storage->moves->first()->lines->first();

    Inventory::completeTransfer($storage->refresh());

    $stockQuant = InventoryHelper::quantOf($product, $this->stock, $storageLine->lot_id);

    expect((float) $stockQuant->quantity)->toBe(10.0)
        ->and(InventoryHelper::onHand($product, $this->quality))->toBe(0.0);
});

it('keeps two lots apart as they flow through quality and storage into stock', function (): void {
    InventoryHelper::trackLots($this->warehouse->inType);

    $product = InventoryHelper::lotTrackedProduct();

    foreach (['LOT-A' => 10, 'LOT-B' => 4] as $name => $qty) {
        $operation = InventoryHelper::receipt($this->warehouse, [[$product, $qty]]);

        Inventory::confirmTransfer($operation);

        InventoryHelper::nameLines($operation->refresh()->moves->first(), [$name]);

        Inventory::completeTransfer($operation->refresh());
    }

    Operation::query()
        ->where('operation_type_id', $this->warehouse->qc_type_id)
        ->get()
        ->each(fn ($quality) => Inventory::completeTransfer($quality->refresh()));

    Operation::query()
        ->where('operation_type_id', $this->warehouse->store_type_id)
        ->get()
        ->each(fn ($storage) => Inventory::completeTransfer($storage->refresh()));

    expect(InventoryHelper::lotsOf($product))->toBe(['LOT-A', 'LOT-B'])
        ->and(InventoryHelper::onHand($product, $this->stock))->toBe(14.0)
        ->and(InventoryHelper::onHand($product, $this->input))->toBe(0.0)
        ->and(InventoryHelper::onHand($product, $this->quality))->toBe(0.0);
});

it('explodes a serial tracked receipt leg into one move line per unit', function (): void {
    InventoryHelper::trackLots($this->warehouse->inType);

    $product = InventoryHelper::serialTrackedProduct();

    $operation = InventoryHelper::receipt($this->warehouse, [[$product, 3]]);

    Inventory::confirmTransfer($operation);

    $move = $operation->refresh()->moves->first();

    expect($move->lines)->toHaveCount(3)
        ->and(InventoryHelper::lineQuantities($move))->toBe([1.0, 1.0, 1.0]);
});

it('stores each serial number in stock through the whole three step chain', function (): void {
    InventoryHelper::trackLots($this->warehouse->inType);
    InventoryHelper::trackLots($this->warehouse->qcType);
    InventoryHelper::trackLots($this->warehouse->storeType);

    $product = InventoryHelper::serialTrackedProduct();

    $operation = InventoryHelper::receipt($this->warehouse, [[$product, 3]]);

    Inventory::confirmTransfer($operation);

    InventoryHelper::nameLines($operation->refresh()->moves->first(), ['SN-1', 'SN-2', 'SN-3']);

    Inventory::completeTransfer($operation->refresh());

    $quality = qualityOperation($this->warehouse);

    expect($quality->moves->first()->lines)->toHaveCount(3);

    Inventory::completeTransfer($quality->refresh());

    $storage = threeStepStorageOperation($this->warehouse);

    expect($storage->moves->first()->lines)->toHaveCount(3);

    Inventory::completeTransfer($storage->refresh());

    expect(InventoryHelper::lotsOf($product))->toBe(['SN-1', 'SN-2', 'SN-3'])
        ->and(InventoryHelper::onHand($product, $this->stock))->toBe(3.0)
        ->and(InventoryHelper::onHand($product, $this->input))->toBe(0.0)
        ->and(InventoryHelper::onHand($product, $this->quality))->toBe(0.0);
});

it('releases the reservation when a reserved quality move line is deleted', function (): void {
    validatedThreeStepReceiptLeg($this->warehouse, $this->product, 10);

    $quality = qualityOperation($this->warehouse);

    $quality->moves->first()->lines->first()->delete();

    $move = $quality->refresh()->moves->first()->refresh();

    expect($move->lines)->toHaveCount(0)
        ->and($move->state)->toBe(MoveState::CONFIRMED);

    expect(InventoryHelper::reserved($this->product, $this->input))->toBe(0.0);
});

it('deletes each intermediate quant as the goods move through receipt quality and storage', function (): void {
    validatedThreeStepQuality($this->warehouse, $this->product, 10);

    expect(InventoryHelper::quantOf($this->product, $this->input))->toBeNull()
        ->and((float) InventoryHelper::quantOf($this->product, $this->quality)?->quantity)->toBe(10.0);

    Inventory::completeTransfer(threeStepStorageOperation($this->warehouse)->refresh());

    expect(InventoryHelper::quantOf($this->product, $this->quality))->toBeNull()
        ->and((float) InventoryHelper::quantOf($this->product, $this->stock)?->quantity)->toBe(10.0);
});
