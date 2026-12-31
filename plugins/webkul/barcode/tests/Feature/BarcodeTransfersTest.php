<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Webkul\Barcode\Livewire\Operation as BarcodeOperation;
use Webkul\Barcode\Livewire\Transfers;
use Webkul\Inventory\Enums\OperationState;
use Webkul\Inventory\Facades\Inventory;
use Webkul\Inventory\Models\Packaging;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../../inventories/tests/Helpers/InventoryHelper.php';

beforeEach(function (): void {
    foreach (['products', 'inventories', 'barcode'] as $plugin) {
        TestBootstrapHelper::ensurePluginInstalled($plugin);
    }

    foreach (['products', 'inventories', 'barcode'] as $plugin) {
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

    FilamentHelper::actingAs([
        'page_barcode_launch_barcode',
        'view_any_inventory_delivery',
        'view_inventory_delivery',
        'update_inventory_delivery',
        'view_any_inventory_receipt',
        'view_inventory_receipt',
        'update_inventory_receipt',
    ])->forceFill(['is_active' => true])->saveQuietly();

    $this->warehouse = InventoryHelper::warehouse();
    $this->product = InventoryHelper::product();
    $this->stock = $this->warehouse->lotStockLocation;

    InventoryHelper::stockUp($this->product, $this->stock, 20);

    $this->delivery = InventoryHelper::delivery($this->warehouse, [
        [$this->product, 5],
    ]);

    Inventory::confirmTransfer($this->delivery);

    $this->delivery = $this->delivery->fresh();
    $this->operationType = $this->delivery->operationType;
});

it('lists only transfers that are open', function (): void {
    $draft = InventoryHelper::delivery($this->warehouse, [
        [$this->product, 2],
    ]);

    Livewire::test(Transfers::class, ['operationType' => $this->operationType])
        ->assertOk()
        ->assertSee($this->delivery->name)
        ->assertDontSee($draft->name);
});

it('offers no actions on a draft transfer', function (): void {
    $this->delivery->update(['state' => OperationState::DRAFT]);

    $view = Livewire::test(BarcodeOperation::class, [
        'operationType' => $this->operationType,
        'operation'     => $this->delivery->fresh(),
    ])->assertOk();

    $view->assertViewHas('actions', []);
    $view->assertViewHas('blockedNotice', __('barcode::app.actions.draft-blocked'));
});

it('offers no actions on a completed transfer', function (): void {
    $this->delivery->update(['state' => OperationState::DONE]);

    Livewire::test(BarcodeOperation::class, [
        'operationType' => $this->operationType,
        'operation'     => $this->delivery->fresh(),
    ])->assertOk()->assertViewHas('actions', []);
});

it('keeps an open transfer out of the draft block', function (): void {
    expect($this->delivery->state)->not->toBe(OperationState::DRAFT);
});

it('offers validate and cancel on an open transfer', function (): void {
    $actions = Livewire::test(BarcodeOperation::class, [
        'operationType' => $this->operationType,
        'operation'     => $this->delivery->fresh(),
    ])->assertOk()->viewData('actions');

    expect(collect($actions)->pluck('key')->all())->toBe(['validate', 'cancel']);
});

it('refuses to validate a draft transfer', function (): void {
    $this->delivery->update(['state' => OperationState::DRAFT]);

    Livewire::test(BarcodeOperation::class, [
        'operationType' => $this->operationType,
        'operation'     => $this->delivery->fresh(),
    ])->call('executeAction', 'validate')
        ->assertSet('notice', __('barcode::app.actions.draft-blocked'));

    expect($this->delivery->fresh()->state)->toBe(OperationState::DRAFT);
});

function barcodeScreen($operation)
{
    return Livewire::test(BarcodeOperation::class, [
        'operationType' => $operation->operationType,
        'operation'     => $operation->fresh(),
    ]);
}

function barcodeTransferReceipt($test, array $quantities = [10])
{
    $receipt = InventoryHelper::receipt($test->warehouse, array_map(fn ($quantity) => [$test->product, $quantity], $quantities));

    Inventory::confirmTransfer($receipt);

    return $receipt->fresh();
}

function scanTimes($screen, string $barcode, int $times = 1)
{
    foreach (range(1, $times) as $ignored) {
        $screen->set('barcode', $barcode)->call('scan');
    }

    return $screen;
}

it('adds one unit for each product scan', function () {
    $this->product->update(['barcode' => 'UNIT-SCAN']);
    $receipt = barcodeTransferReceipt($this);
    $line = $receipt->moveLines->first();

    $screen = barcodeScreen($receipt);

    scanTimes($screen, 'UNIT-SCAN')->assertSet("countedMoveLineQuantities.{$line->id}", 1.0);
    scanTimes($screen, 'UNIT-SCAN')->assertSet("countedMoveLineQuantities.{$line->id}", 2.0);
});

it('adds the packaging quantity for a packaging scan', function () {
    Packaging::create([
        'name'       => 'Box of 6',
        'barcode'    => 'BOX-6',
        'qty'        => 6,
        'product_id' => $this->product->id,
        'company_id' => $this->product->company_id,
    ]);
    $receipt = barcodeTransferReceipt($this);
    $line = $receipt->moveLines->first();

    scanTimes(barcodeScreen($receipt), 'BOX-6')->assertSet("countedMoveLineQuantities.{$line->id}", 6.0);
});

it('moves to the next line of the same product once a line is full', function () {
    $this->product->update(['barcode' => 'TWO-LINES']);
    $delivery = InventoryHelper::delivery($this->warehouse, [[$this->product, 2]]);
    Inventory::confirmTransfer($delivery);
    $first = $delivery->fresh()->moveLines->first();
    $second = $first->replicate();
    $second->save();

    scanTimes(barcodeScreen($delivery), 'TWO-LINES', 3)
        ->assertSet("countedMoveLineQuantities.{$first->id}", 2.0)
        ->assertSet("countedMoveLineQuantities.{$second->id}", 1.0);
});

it('records more than expected on a receipt with a warning', function () {
    $this->product->update(['barcode' => 'OVER-IN']);
    $receipt = barcodeTransferReceipt($this, [2]);
    $line = $receipt->moveLines->first();

    $screen = scanTimes(barcodeScreen($receipt), 'OVER-IN', 3)
        ->assertSet("countedMoveLineQuantities.{$line->id}", 3.0)
        ->assertSet('notice', __('barcode::app.scan.over-quantity'))
        ->assertSee(__('barcode::app.operation.over-quantity'));

    $screen->call('executeAction', 'validate');

    expect($receipt->fresh()->state)->toBe(OperationState::DONE)
        ->and((float) $receipt->fresh()->moveLines->sum('qty'))->toBe(3.0);
});

it('keeps a delivery count at the expected quantity and says so', function () {
    $this->product->update(['barcode' => 'CAP-OUT']);
    $line = $this->delivery->moveLines->first();

    scanTimes(barcodeScreen($this->delivery), 'CAP-OUT', 6)
        ->assertSet("countedMoveLineQuantities.{$line->id}", 5.0)
        ->assertSet('notice', __('barcode::app.scan.quantity-capped'));
});

it('keeps the fill button on a partly counted line', function () {
    $line = $this->delivery->moveLines->first();

    barcodeScreen($this->delivery)
        ->call('setMoveLineQuantity', $line->id, 2)
        ->assertSeeHtml("setMoveLineQuantity({$line->id}, 5)");
});

it('validates at reserved quantity when a counted line is set back to zero', function () {
    $moveLine = $this->delivery->moveLines()->first();

    Livewire::test(BarcodeOperation::class, [
        'operationType' => $this->operationType,
        'operation'     => $this->delivery->fresh(),
    ])->set('countedMoveLineIds', [$moveLine->id => true])
        ->set('countedMoveLineQuantities', [$moveLine->id => 0])
        ->call('executeAction', 'validate');

    expect($this->delivery->fresh()->state)->toBe(OperationState::DONE)
        ->and((float) $moveLine->fresh()->qty)->toBe(5.0);
});
