<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Webkul\Barcode\Livewire\Adjustments;
use Webkul\Barcode\Livewire\ManufacturingOrder;
use Webkul\Barcode\Livewire\ManufacturingOrders;
use Webkul\Barcode\Livewire\Operation as BarcodeOperation;
use Webkul\Barcode\Livewire\Transfers;
use Webkul\Inventory\Enums\OperationState;
use Webkul\Inventory\Facades\Inventory;
use Webkul\Inventory\Models\ProductQuantity;
use Webkul\Manufacturing\Enums\ManufacturingOrderState;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../../inventories/tests/Helpers/InventoryHelper.php';
require_once __DIR__.'/../../../manufacturing/tests/Helpers/ManufacturingHelper.php';

beforeEach(function (): void {
    foreach (['products', 'inventories', 'manufacturing', 'barcode'] as $plugin) {
        TestBootstrapHelper::ensurePluginInstalled($plugin);
    }

    foreach (['products', 'inventories', 'manufacturing', 'barcode'] as $plugin) {
        DB::table('plugins')->updateOrInsert(
            ['name' => $plugin],
            ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
        );
    }

    Package::$plugins = Plugin::all()->keyBy('name');

    if (! Route::has('barcode.dashboard')) {
        require base_path('plugins/webkul/barcode/routes/web.php');

        Route::getRoutes()->refreshNameLookups();
        Route::getRoutes()->refreshActionLookups();
    }
});

function barcodeDelivery(array $permissions = []): array
{
    FilamentHelper::actingAs(['page_barcode_launch_barcode', ...$permissions])
        ->forceFill(['is_active' => true])
        ->saveQuietly();

    $warehouse = InventoryHelper::warehouse();
    $product = InventoryHelper::product();

    InventoryHelper::stockUp($product, $warehouse->lotStockLocation, 20);

    $delivery = InventoryHelper::delivery($warehouse, [
        [$product, 5],
    ]);

    Inventory::confirmTransfer($delivery);

    return [$delivery->fresh(), $warehouse, $product];
}

function barcodeManufacturingOrder($warehouse)
{
    $product = ManufacturingHelper::product();
    $bom = ManufacturingHelper::bom($product, [[ManufacturingHelper::product(), 1]]);

    return ManufacturingHelper::confirm(ManufacturingHelper::order($warehouse, $product, $bom, 1));
}

it('forbids listing transfers without the inventory permission', function (): void {
    [$delivery] = barcodeDelivery();

    Livewire::test(Transfers::class, ['operationType' => $delivery->operationType])->assertForbidden();
});

it('forbids opening a delivery without the inventory permission', function (): void {
    [$delivery] = barcodeDelivery();

    Livewire::test(BarcodeOperation::class, ['operationType' => $delivery->operationType, 'operation' => $delivery])
        ->assertForbidden();
});

it('forbids validating a delivery without the update permission', function (): void {
    [$delivery] = barcodeDelivery(['view_inventory_delivery']);

    Livewire::test(BarcodeOperation::class, ['operationType' => $delivery->operationType, 'operation' => $delivery])
        ->assertOk()
        ->call('executeAction', 'validate')
        ->assertForbidden();

    expect($delivery->fresh()->state)->not->toBe(OperationState::DONE);
});

it('forbids the stock count screen without the quantity permission', function (): void {
    barcodeDelivery();

    Livewire::test(Adjustments::class)->assertForbidden();
});

it('forbids applying a stock count without the quantity create permission', function (): void {
    [, $warehouse, $product] = barcodeDelivery(['view_any_inventory_quantity']);

    $quantity = ProductQuantity::query()
        ->where('product_id', $product->id)
        ->where('location_id', $warehouse->lotStockLocation->id)
        ->firstOrFail();

    $quantity->update(['counted_quantity' => 3, 'inventory_quantity_set' => true]);

    Livewire::test(Adjustments::class)
        ->assertOk()
        ->call('applyQuantityCount', $quantity->id)
        ->assertForbidden();

    expect((float) $quantity->fresh()->quantity)->toBe(20.0);
});

it('forbids the manufacturing screens without the manufacturing permission', function (): void {
    [, $warehouse] = barcodeDelivery();

    $order = barcodeManufacturingOrder($warehouse);

    Livewire::test(ManufacturingOrders::class)->assertForbidden();
    Livewire::test(ManufacturingOrder::class, ['order' => $order])->assertForbidden();
});

it('forbids starting a manufacturing order without the update permission', function (): void {
    [, $warehouse] = barcodeDelivery(['view_manufacturing_order']);

    $order = barcodeManufacturingOrder($warehouse);

    Livewire::test(ManufacturingOrder::class, ['order' => $order])
        ->assertOk()
        ->call('executeAction', 'start')
        ->assertForbidden();

    expect($order->fresh()->state)->toBe(ManufacturingOrderState::CONFIRMED);
});

function barcodeStockQuantity($warehouse, $product): ProductQuantity
{
    return ProductQuantity::query()
        ->where('product_id', $product->id)
        ->where('location_id', $warehouse->lotStockLocation->id)
        ->firstOrFail();
}

function barcodeReceipt($warehouse, $product)
{
    $receipt = InventoryHelper::receipt($warehouse, [
        [$product, 2],
    ]);

    Inventory::confirmTransfer($receipt);

    return $receipt->fresh();
}

it('forbids editing a move line without the update permission', function (): void {
    [$delivery] = barcodeDelivery(['view_inventory_delivery']);

    Livewire::test(BarcodeOperation::class, ['operationType' => $delivery->operationType, 'operation' => $delivery])
        ->set('editingMoveLineId', $delivery->moveLines->first()->id)
        ->call('confirmMoveLineEdit')
        ->assertForbidden();
});

it('refuses to edit a move line of another transfer', function (): void {
    [$delivery, $warehouse, $product] = barcodeDelivery(['view_inventory_delivery', 'update_inventory_delivery']);

    $moveLine = barcodeReceipt($warehouse, $product)->moveLines->first();
    $destinationLocationId = $moveLine->destination_location_id;

    Livewire::test(BarcodeOperation::class, ['operationType' => $delivery->operationType, 'operation' => $delivery])
        ->set('editingMoveLineId', $moveLine->id)
        ->set('editingMoveLineDestinationLocationId', $delivery->destination_location_id)
        ->call('confirmMoveLineEdit')
        ->assertNotFound();

    expect($moveLine->fresh()->destination_location_id)->toBe($destinationLocationId);
});

it('does not list a transfer of another operation type', function (): void {
    [$delivery, $warehouse, $product] = barcodeDelivery(['view_any_inventory_delivery']);

    $receipt = barcodeReceipt($warehouse, $product);

    Livewire::test(Transfers::class, ['operationType' => $delivery->operationType])
        ->set('matchingOperationIds', [$delivery->id, $receipt->id])
        ->assertViewHas('transfers', fn ($transfers): bool => $transfers->pluck('id')->all() === [$delivery->id]);
});

it('forbids saving a stock count without the quantity create permission', function (): void {
    [, $warehouse, $product] = barcodeDelivery(['view_any_inventory_quantity']);

    $quantity = barcodeStockQuantity($warehouse, $product);

    Livewire::test(Adjustments::class)
        ->call('quickCountQuantity', $quantity->id)
        ->assertForbidden();

    expect((bool) $quantity->fresh()->inventory_quantity_set)->toBeFalse();
});

it('forbids clearing a stock count without the quantity create permission', function (): void {
    [, $warehouse, $product] = barcodeDelivery(['view_any_inventory_quantity']);

    $quantity = barcodeStockQuantity($warehouse, $product);

    $quantity->update(['counted_quantity' => 3, 'inventory_quantity_set' => true]);

    Livewire::test(Adjustments::class)
        ->call('clearQuantityCount', $quantity->id)
        ->assertForbidden();

    expect((float) $quantity->fresh()->counted_quantity)->toBe(3.0);
});
