<?php

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Inventory\Enums\MoveState;
use Webkul\Inventory\Enums\ProductTracking;
use Webkul\Manufacturing\Enums\BillOfMaterialConsumption;
use Webkul\Manufacturing\Enums\BillOfMaterialType;
use Webkul\Manufacturing\Enums\ManufacturingOrderState;
use Webkul\Manufacturing\Facades\Manufacturing;
use Webkul\Manufacturing\Filament\Clusters\Operations\Resources\ManufacturingOrderResource\Pages\EditManufacturingOrder;
use Webkul\Manufacturing\Models\BillOfMaterialLine;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../inventories/tests/Helpers/InventoryHelper.php';
require_once __DIR__.'/../../Helpers/ManufacturingHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('inventories');
    TestBootstrapHelper::ensurePluginInstalled('manufacturing');

    foreach (['inventories', 'manufacturing'] as $plugin) {
        DB::table('plugins')->updateOrInsert(
            ['name' => $plugin],
            ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
        );
    }

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    ManufacturingHelper::actingAsAdmin();

    $this->warehouse = InventoryHelper::warehouse();
    $this->stock = $this->warehouse->lotStockLocation;

    $this->finished = ManufacturingHelper::product();
    $this->componentA = ManufacturingHelper::product();
    $this->componentB = ManufacturingHelper::product();
});

afterEach(fn () => Model::preventSilentlyDiscardingAttributes(false));

it('explodes the bill of materials into raw and finished moves', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2], [$this->componentB, 3]]);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    expect($order->state)->toBe(ManufacturingOrderState::DRAFT)
        ->and($order->rawMaterialMoves)->toHaveCount(2)
        ->and($order->finishedMoves)->toHaveCount(1);

    $rawA = $order->rawMaterialMoves->first(fn ($m) => $m->product_id === $this->componentA->id);
    $rawB = $order->rawMaterialMoves->first(fn ($m) => $m->product_id === $this->componentB->id);

    expect((float) $rawA->product_uom_qty)->toBe(10.0)
        ->and((float) $rawB->product_uom_qty)->toBe(15.0)
        ->and((float) $order->finishedMoves->first()->product_uom_qty)->toBe(5.0);
});

it('confirms the manufacturing order and its component and finished moves', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    ManufacturingHelper::confirm($order);

    expect($order->refresh()->state)->toBe(ManufacturingOrderState::CONFIRMED);
});

it('consumes components and produces the finished product when the order is marked done', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2], [$this->componentB, 3]]);

    InventoryHelper::stockUp($this->componentA, $this->stock, 10);
    InventoryHelper::stockUp($this->componentB, $this->stock, 15);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    ManufacturingHelper::confirm($order);

    ManufacturingHelper::produce($order, 5);

    expect($order->refresh()->state)->toBe(ManufacturingOrderState::DONE)
        ->and((float) $order->quantity_produced)->toBe(5.0)
        ->and(InventoryHelper::onHand($this->finished, $this->stock))->toBe(5.0)
        ->and(InventoryHelper::onHand($this->componentA, $this->stock))->toBe(0.0)
        ->and(InventoryHelper::onHand($this->componentB, $this->stock))->toBe(0.0);
});

it('builds a manufacturing order with manually added components and no bill of materials', function () {
    InventoryHelper::stockUp($this->componentA, $this->stock, 4);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, null, 2);

    ManufacturingHelper::addComponent($order, $this->componentA, 4);

    expect($order->refresh()->rawMaterialMoves)->toHaveCount(1);

    ManufacturingHelper::confirm($order);

    ManufacturingHelper::produce($order, 2);

    expect($order->refresh()->state)->toBe(ManufacturingOrderState::DONE)
        ->and((float) $order->quantity_produced)->toBe(2.0)
        ->and(InventoryHelper::onHand($this->finished, $this->stock))->toBe(2.0)
        ->and(InventoryHelper::onHand($this->componentA, $this->stock))->toBe(0.0);
});

it('includes an extra manually added component alongside the bill of materials', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);

    $extra = ManufacturingHelper::product();

    InventoryHelper::stockUp($this->componentA, $this->stock, 10);
    InventoryHelper::stockUp($extra, $this->stock, 3);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    ManufacturingHelper::addComponent($order, $extra, 3);

    expect($order->refresh()->rawMaterialMoves)->toHaveCount(2);

    ManufacturingHelper::confirm($order);
    ManufacturingHelper::produce($order, 5);

    expect($order->refresh()->state)->toBe(ManufacturingOrderState::DONE)
        ->and(InventoryHelper::onHand($this->componentA, $this->stock))->toBe(0.0)
        ->and(InventoryHelper::onHand($extra, $this->stock))->toBe(0.0);
});

it('flags a consumption issue when a strict bill of materials is under-consumed', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]], ['consumption' => BillOfMaterialConsumption::STRICT]);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    $order->update(['quantity_producing' => 5]);

    $order->refresh()->rawMaterialMoves->first()->update(['quantity' => 8, 'is_picked' => true]);

    expect($order->refresh()->getConsumptionIssues())->not->toBeEmpty();
});

it('flags a consumption issue when a strict bill of materials is over-consumed', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]], ['consumption' => BillOfMaterialConsumption::STRICT]);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    $order->update(['quantity_producing' => 5]);

    $order->refresh()->rawMaterialMoves->first()->update(['quantity' => 12, 'is_picked' => true]);

    expect($order->refresh()->getConsumptionIssues())->not->toBeEmpty();
});

it('raises no consumption issue for a flexible bill of materials', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]], ['consumption' => BillOfMaterialConsumption::FLEXIBLE]);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    $order->update(['quantity_producing' => 5]);

    $order->refresh()->rawMaterialMoves->first()->update(['quantity' => 8, 'is_picked' => true]);

    expect($order->refresh()->getConsumptionIssues())->toBeEmpty();
});

it('cancels a manufacturing order and its moves', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    ManufacturingHelper::confirm($order);

    Manufacturing::cancelManufacturingOrder($order->refresh());

    expect($order->refresh()->state)->toBe(ManufacturingOrderState::CANCEL);
});

it('refuses to unplan a manufacturing order whose work order has already started', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);
    $workCenter = ManufacturingHelper::workCenter();
    $operation = ManufacturingHelper::operation($bom, $workCenter);

    InventoryHelper::stockUp($this->componentA, $this->stock, 10);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);
    $workOrder = ManufacturingHelper::workOrder($order, $workCenter, $operation);

    ManufacturingHelper::confirm($order);
    ManufacturingHelper::startWorkOrder($workOrder);

    expect(fn () => Manufacturing::unplanManufacturingOrder($order->refresh()))
        ->toThrow(Exception::class, __('manufacturing::system.manufacturing-manager.unplan-order.work-orders-already-started'));
});

it('rescales the finished move when the manufacturing quantity is changed', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    expect((float) $order->finishedMoves->first()->product_uom_qty)->toBe(5.0);

    $order->update(['quantity' => 10]);

    $order->refresh()->load('finishedMoves');

    expect((float) $order->finishedMoves->first()->product_uom_qty)->toBe(10.0);
});

it('adds a raw material move for a component appended to a draft manufacturing order', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);

    $extra = ManufacturingHelper::product();

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    expect($order->rawMaterialMoves)->toHaveCount(1);

    ManufacturingHelper::addComponent($order, $extra, 3);

    expect($order->refresh()->rawMaterialMoves)->toHaveCount(2)
        ->and($order->rawMaterialMoves->firstWhere('product_id', $extra->id))->not->toBeNull();
});

it('confirms and consumes a component added to an already confirmed manufacturing order', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);

    InventoryHelper::stockUp($this->componentA, $this->stock, 10);

    $extra = ManufacturingHelper::product();
    InventoryHelper::stockUp($extra, $this->stock, 3);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    ManufacturingHelper::confirm($order);

    $move = ManufacturingHelper::addComponent($order, $extra, 3);

    expect($move->refresh()->state)->not->toBe(MoveState::DRAFT)
        ->and($order->refresh()->rawMaterialMoves)->toHaveCount(2);

    ManufacturingHelper::produce($order, 5);

    expect($order->refresh()->state)->toBe(ManufacturingOrderState::DONE)
        ->and(InventoryHelper::onHand($this->finished, $this->stock))->toBe(5.0)
        ->and(InventoryHelper::onHand($this->componentA, $this->stock))->toBe(0.0)
        ->and(InventoryHelper::onHand($extra, $this->stock))->toBe(0.0);
});

it('produces a declared by-product into stock alongside the finished product', function () {
    $byproductProduct = ManufacturingHelper::product();

    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);
    ManufacturingHelper::byproduct($bom, $byproductProduct, 1);

    InventoryHelper::stockUp($this->componentA, $this->stock, 10);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    ManufacturingHelper::confirm($order);
    ManufacturingHelper::produce($order, 5);

    expect($order->refresh()->state)->toBe(ManufacturingOrderState::DONE)
        ->and(InventoryHelper::onHand($this->finished, $this->stock))->toBe(5.0)
        ->and(InventoryHelper::onHand($byproductProduct, $this->stock))->toBe(5.0);
});

it('records the producing lot on a lot-tracked finished product', function () {
    $tracked = ManufacturingHelper::product(['tracking' => ProductTracking::LOT]);

    $bom = ManufacturingHelper::bom($tracked, [[$this->componentA, 2]]);

    InventoryHelper::stockUp($this->componentA, $this->stock, 10);

    $order = ManufacturingHelper::order($this->warehouse, $tracked, $bom, 5);

    $lot = InventoryHelper::lot($tracked, 'FIN-LOT');
    $order->update(['producing_lot_id' => $lot->id]);

    ManufacturingHelper::confirm($order);
    ManufacturingHelper::produce($order, 5);

    expect($order->refresh()->state)->toBe(ManufacturingOrderState::DONE)
        ->and((float) InventoryHelper::onHand($tracked, $this->stock))->toBe(5.0)
        ->and(InventoryHelper::quantOf($tracked, $this->stock, $lot->id))->not->toBeNull();
});

it('moves the finished move to the new finish date of a confirmed manufacturing order', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);
    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    ManufacturingHelper::confirm($order);

    $finishedAt = now()->addDays(10)->startOfMinute();

    $order->refresh()->update(['finished_at' => $finishedAt]);

    expect($order->refresh()->finishedMoves->first()->scheduled_at->equalTo($finishedAt))->toBeTrue();
});

it('keeps the date of a done finished move when the finish date of its order changes', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);
    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    InventoryHelper::stockUp($this->componentA, $this->stock, 10);

    ManufacturingHelper::confirm($order);

    $order = ManufacturingHelper::produce($order);

    $finishedMove = $order->finishedMoves->first();

    $scheduledAt = $finishedMove->scheduled_at;

    $order->update(['finished_at' => now()->addDays(10)->startOfMinute()]);

    $finishedMove->refresh();

    expect($finishedMove->state)->toBe(MoveState::DONE)
        ->and($finishedMove->scheduled_at?->equalTo($scheduledAt))->toBeTrue();
});

it('expands a kit component into its parts in the kit line unit with strict model writes', function () {
    $kit = ManufacturingHelper::product();

    $dozens = InventoryHelper::dozensUom();

    $kitBom = ManufacturingHelper::bom($kit, [], ['type' => BillOfMaterialType::PHANTOM]);

    BillOfMaterialLine::create([
        'bill_of_material_id' => $kitBom->id,
        'product_id'          => $this->componentB->id,
        'uom_id'              => $dozens->id,
        'quantity'            => 3,
        'company_id'          => ManufacturingHelper::company()->id,
    ]);

    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 1]]);
    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    ManufacturingHelper::addComponent($order, $kit, 2);

    Model::preventSilentlyDiscardingAttributes();

    ManufacturingHelper::confirm($order);

    $rawMoves = $order->refresh()->rawMaterialMoves;

    $part = $rawMoves->firstWhere('product_id', $this->componentB->id);

    expect($rawMoves->contains('product_id', $kit->id))->toBeFalse()
        ->and($part)->not->toBeNull()
        ->and($part->uom_id)->toBe($dozens->id)
        ->and((float) $part->product_uom_qty)->toBe(6.0)
        ->and($part->raw_material_order_id)->toBe($order->id);
});

it('keeps a component quantity typed in the same save that changes the producing quantity', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);

    InventoryHelper::stockUp($this->componentA, $this->stock, 20);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    ManufacturingHelper::confirm($order);

    $move = $order->refresh()->rawMaterialMoves->first();

    $page = Livewire::test(EditManufacturingOrder::class, ['record' => $order->getRouteKey()]);

    $key = collect($page->get('data.rawMaterialMoves'))
        ->search(fn ($row) => (int) $row['product_id'] === $this->componentA->id);

    $page->set('data.quantity_producing', 4)
        ->set("data.rawMaterialMoves.{$key}.quantity", 12)
        ->call('save')
        ->assertHasNoFormErrors();

    expect((float) $move->refresh()->quantity)->toBe(12.0)
        ->and($move->is_picked)->toBeTrue();
});

it('keeps a component quantity typed before the producing quantity in the same save', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);

    InventoryHelper::stockUp($this->componentA, $this->stock, 20);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    ManufacturingHelper::confirm($order);

    $move = $order->refresh()->rawMaterialMoves->first();

    $page = Livewire::test(EditManufacturingOrder::class, ['record' => $order->getRouteKey()]);

    $key = collect($page->get('data.rawMaterialMoves'))
        ->search(fn ($row) => (int) $row['product_id'] === $this->componentA->id);

    $page->set("data.rawMaterialMoves.{$key}.quantity", 12)
        ->set('data.quantity_producing', 4)
        ->call('save')
        ->assertHasNoFormErrors();

    expect((float) $move->refresh()->quantity)->toBe(12.0);
});

it('keeps a saved component quantity when producing changes in a later edit', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 6], [$this->componentB, 2]], [
        'quantity'    => 4,
        'consumption' => BillOfMaterialConsumption::WARNING,
    ]);

    InventoryHelper::stockUp($this->componentA, $this->stock, 20);
    InventoryHelper::stockUp($this->componentB, $this->stock, 20);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 4);

    ManufacturingHelper::confirm($order);

    $typed = $order->refresh()->rawMaterialMoves->firstWhere('product_id', $this->componentA->id);
    $untouched = $order->rawMaterialMoves->firstWhere('product_id', $this->componentB->id);

    $page = Livewire::test(EditManufacturingOrder::class, ['record' => $order->getRouteKey()]);

    $quantityPath = "data.rawMaterialMoves.record-{$typed->id}.quantity";

    $page->set($quantityPath, 9)
        ->call('save')
        ->assertHasNoFormErrors();

    expect((float) $typed->refresh()->quantity)->toBe(9.0);

    $page = Livewire::test(EditManufacturingOrder::class, ['record' => $order->getRouteKey()]);

    $page->set('data.quantity_producing', 3);

    expect((float) $page->get($quantityPath))->toBe(9.0);

    $page->call('save')->assertHasNoFormErrors();

    expect((float) $typed->refresh()->quantity)->toBe(9.0)
        ->and((float) $untouched->refresh()->quantity)->toBe(1.5);
});

it('consumes the to consume quantity of a component that is not on the bill of materials', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);

    $extra = ManufacturingHelper::product();

    InventoryHelper::stockUp($this->componentA, $this->stock, 20);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    $extraMove = ManufacturingHelper::addComponent($order, $extra, 10);

    ManufacturingHelper::confirm($order);

    $page = Livewire::test(EditManufacturingOrder::class, ['record' => $order->getRouteKey()]);

    $page->set('data.quantity_producing', 5)
        ->call('save')
        ->assertHasNoFormErrors();

    expect((float) $extraMove->refresh()->quantity)->toBe(10.0);
});

it('consumes a changed to consume quantity instead of the bill of materials quantity', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);

    InventoryHelper::stockUp($this->componentA, $this->stock, 40);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    $move = $order->rawMaterialMoves->first();

    $move->update(['product_uom_qty' => 20]);

    ManufacturingHelper::confirm($order);

    $page = Livewire::test(EditManufacturingOrder::class, ['record' => $order->getRouteKey()]);

    $page->set('data.quantity_producing', 5);

    expect((float) $page->get("data.rawMaterialMoves.record-{$move->id}.quantity"))->toBe(20.0);

    $page->call('save')
        ->assertHasNoFormErrors();

    expect((float) $move->refresh()->quantity)->toBe(20.0);
});

it('keeps a typed component quantity when Produce All fills the producing quantity', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2], [$this->componentB, 3]]);

    InventoryHelper::stockUp($this->componentA, $this->stock, 40);
    InventoryHelper::stockUp($this->componentB, $this->stock, 40);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    ManufacturingHelper::confirm($order);

    $order->refresh();

    $typed = $order->rawMaterialMoves->firstWhere('product_id', $this->componentA->id);
    $other = $order->rawMaterialMoves->firstWhere('product_id', $this->componentB->id);

    $page = Livewire::test(EditManufacturingOrder::class, ['record' => $order->getRouteKey()]);

    $key = collect($page->get('data.rawMaterialMoves'))
        ->search(fn ($row) => (int) $row['product_id'] === $this->componentA->id);

    $page->set("data.rawMaterialMoves.{$key}.quantity", 14)
        ->call('save')
        ->assertHasNoFormErrors()
        ->mountAction('manufacturing.order.done');

    expect((float) $typed->refresh()->quantity)->toBe(14.0)
        ->and((float) $other->refresh()->quantity)->toBe(15.0);
});

it('keeps a component quantity typed as zero in the same save that changes the producing quantity', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);

    InventoryHelper::stockUp($this->componentA, $this->stock, 20);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    ManufacturingHelper::confirm($order);

    $move = $order->refresh()->rawMaterialMoves->first();

    $page = Livewire::test(EditManufacturingOrder::class, ['record' => $order->getRouteKey()]);

    $key = collect($page->get('data.rawMaterialMoves'))
        ->search(fn ($row) => (int) $row['product_id'] === $this->componentA->id);

    $page->set('data.quantity_producing', 5)
        ->set("data.rawMaterialMoves.{$key}.quantity", 0)
        ->call('save')
        ->assertHasNoFormErrors();

    expect((float) $move->refresh()->quantity)->toBe(0.0);
});

it('refills a component typed as zero when Produce All fills the producing quantity', function () {
    $bom = ManufacturingHelper::bom($this->finished, [[$this->componentA, 2]]);

    InventoryHelper::stockUp($this->componentA, $this->stock, 20);

    $order = ManufacturingHelper::order($this->warehouse, $this->finished, $bom, 5);

    ManufacturingHelper::confirm($order);

    $move = $order->refresh()->rawMaterialMoves->first();

    $page = Livewire::test(EditManufacturingOrder::class, ['record' => $order->getRouteKey()]);

    $key = collect($page->get('data.rawMaterialMoves'))
        ->search(fn ($row) => (int) $row['product_id'] === $this->componentA->id);

    $page->set("data.rawMaterialMoves.{$key}.quantity", 0)
        ->call('save')
        ->assertHasNoFormErrors()
        ->mountAction('manufacturing.order.done');

    expect((float) $move->refresh()->quantity)->toBe(10.0);
});
