<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Livewire\Livewire;
use Webkul\Barcode\Livewire\Operation as BarcodeOperation;
use Webkul\Barcode\Livewire\Transfers;
use Webkul\Inventory\Enums\OperationState;
use Webkul\Inventory\Facades\Inventory;
use Webkul\Inventory\Models\Lot;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../../inventories/tests/Helpers/InventoryHelper.php';

beforeEach(function () {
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

it('lists only transfers that are open', function () {
    $draft = InventoryHelper::delivery($this->warehouse, [
        [$this->product, 2],
    ]);

    Livewire::test(Transfers::class, ['operationType' => $this->operationType])
        ->assertOk()
        ->assertSee($this->delivery->name)
        ->assertDontSee($draft->name);
});

it('offers no actions on a draft transfer', function () {
    $this->delivery->update(['state' => OperationState::DRAFT]);

    $view = Livewire::test(BarcodeOperation::class, [
        'operationType' => $this->operationType,
        'operation'     => $this->delivery->fresh(),
    ])->assertOk();

    $view->assertViewHas('actions', []);
    $view->assertViewHas('blockedNotice', __('barcode::app.actions.draft-blocked'));
});

it('offers no actions on a completed transfer', function () {
    $this->delivery->update(['state' => OperationState::DONE]);

    Livewire::test(BarcodeOperation::class, [
        'operationType' => $this->operationType,
        'operation'     => $this->delivery->fresh(),
    ])->assertOk()->assertViewHas('actions', []);
});

it('keeps an open transfer out of the draft block', function () {
    expect($this->delivery->state)->not->toBe(OperationState::DRAFT);
});

it('offers validate and cancel on an open transfer', function () {
    $actions = Livewire::test(BarcodeOperation::class, [
        'operationType' => $this->operationType,
        'operation'     => $this->delivery->fresh(),
    ])->assertOk()->viewData('actions');

    expect(collect($actions)->pluck('key')->all())->toBe(['validate', 'cancel']);
});

it('refuses to validate a draft transfer', function () {
    $this->delivery->update(['state' => OperationState::DRAFT]);

    Livewire::test(BarcodeOperation::class, [
        'operationType' => $this->operationType,
        'operation'     => $this->delivery->fresh(),
    ])->call('executeAction', 'validate')
        ->assertSet('notice', __('barcode::app.actions.draft-blocked'));

    expect($this->delivery->fresh()->state)->toBe(OperationState::DRAFT);
});

it('does not locate a scanned lot on the line of another transfer', function () {
    $lot = InventoryHelper::lot($this->product, 'LOT-1778');

    $other = InventoryHelper::delivery($this->warehouse, [
        [$this->product, 2],
    ]);
    Inventory::confirmTransfer($other);
    $other->fresh()->moveLines()->first()->update(['lot_name' => $lot->name]);

    Livewire::test(BarcodeOperation::class, [
        'operationType' => $this->operationType,
        'operation'     => $this->delivery->fresh(),
    ])->set('barcode', $lot->name)
        ->call('scan')
        ->assertSet('scanResult.matched', false);
});

it('does not locate a scanned package on the line of another transfer', function () {
    $package = InventoryHelper::package();

    $other = InventoryHelper::delivery($this->warehouse, [
        [$this->product, 2],
    ]);
    Inventory::confirmTransfer($other);
    $other->fresh()->moveLines()->first()->update(['result_package_id' => $package->id]);

    Livewire::test(BarcodeOperation::class, [
        'operationType' => $this->operationType,
        'operation'     => $this->delivery->fresh(),
    ])->set('barcode', $package->name)
        ->call('scan')
        ->assertSet('scanResult.matched', false);
});

it('sets a scanned new lot on the next line without one on a receipt', function () {
    $tracked = InventoryHelper::lotTrackedProduct();

    $receipt = InventoryHelper::receipt($this->warehouse, [
        [$tracked, 5],
    ]);
    Inventory::confirmTransfer($receipt);

    Livewire::test(BarcodeOperation::class, [
        'operationType' => $receipt->operationType,
        'operation'     => $receipt->fresh(),
    ])->set('barcode', 'LOT-NEW-1778')
        ->call('scan')
        ->assertSet('scanResult.matched', true);

    $line = $receipt->fresh()->moveLines()->first();

    expect($line->lot_name)->toBe('LOT-NEW-1778')
        ->and($line->lot_id)->toBeNull()
        ->and(Lot::query()->where('name', 'LOT-NEW-1778')->exists())->toBeFalse();
});

it('sets a scanned new lot on the line of the product scanned just before', function () {
    $first = InventoryHelper::lotTrackedProduct();
    $second = InventoryHelper::lotTrackedProduct(['barcode' => 'TURM-1778']);

    $receipt = InventoryHelper::receipt($this->warehouse, [
        [$first, 4],
        [$second, 6],
    ]);
    Inventory::confirmTransfer($receipt);

    Livewire::test(BarcodeOperation::class, [
        'operationType' => $receipt->operationType,
        'operation'     => $receipt->fresh(),
    ])->set('barcode', 'TURM-1778')
        ->call('scan')
        ->set('barcode', 'TUR-LOT-1778')
        ->call('scan');

    $lines = $receipt->fresh()->moveLines;

    expect($lines->firstWhere('product_id', $second->id)->lot_name)->toBe('TUR-LOT-1778')
        ->and($lines->firstWhere('product_id', $first->id)->lot_name)->toBeNull();
});

it('locates the line again when the same new lot is scanned twice', function () {
    $tracked = InventoryHelper::lotTrackedProduct();

    $receipt = InventoryHelper::receipt($this->warehouse, [
        [$tracked, 5],
    ]);
    Inventory::confirmTransfer($receipt);

    Livewire::test(BarcodeOperation::class, [
        'operationType' => $receipt->operationType,
        'operation'     => $receipt->fresh(),
    ])->set('barcode', 'LOT-TWICE-1778')
        ->call('scan')
        ->set('barcode', 'LOT-TWICE-1778')
        ->call('scan')
        ->assertSet('scanResult.matched', true);
});

it('does not set a lot when a lot barcode arrives in the page url', function () {
    $tracked = InventoryHelper::lotTrackedProduct();

    $receipt = InventoryHelper::receipt($this->warehouse, [
        [$tracked, 5],
    ]);
    Inventory::confirmTransfer($receipt);

    Livewire::withQueryParams(['scan' => 'LOT-URL-1778'])
        ->test(BarcodeOperation::class, [
            'operationType' => $receipt->operationType,
            'operation'     => $receipt->fresh(),
        ]);

    $line = $receipt->fresh()->moveLines()->first();

    expect($line->lot_id)->toBeNull()
        ->and($line->lot_name)->toBeNull();
});

it('sets a scanned existing lot on the next line without one on a receipt', function () {
    $tracked = InventoryHelper::lotTrackedProduct();
    $lot = InventoryHelper::lot($tracked, 'LOT-OLD-1778');

    $receipt = InventoryHelper::receipt($this->warehouse, [
        [$tracked, 5],
    ]);
    Inventory::confirmTransfer($receipt);

    Livewire::test(BarcodeOperation::class, [
        'operationType' => $receipt->operationType,
        'operation'     => $receipt->fresh(),
    ])->set('barcode', $lot->name)
        ->call('scan')
        ->assertSet('scanResult.matched', true);

    expect($receipt->fresh()->moveLines()->first()->lot_id)->toBe($lot->id);
});

it('does not set a scanned lot on a receipt that is already closed', function () {
    $tracked = InventoryHelper::lotTrackedProduct();

    $receipt = InventoryHelper::receipt($this->warehouse, [
        [$tracked, 5],
    ]);
    Inventory::confirmTransfer($receipt);
    $receipt->fresh()->update(['state' => OperationState::CANCELED]);

    Livewire::test(BarcodeOperation::class, [
        'operationType' => $receipt->operationType,
        'operation'     => $receipt->fresh(),
    ])->set('barcode', 'LOT-CLOSED-1778')
        ->call('scan')
        ->assertSet('scanResult.matched', false);

    expect($receipt->fresh()->moveLines()->first()->lot_id)->toBeNull();
});

it('does not set a second lot of the scanned product on the line of another product', function () {
    $first = InventoryHelper::lotTrackedProduct();
    $second = InventoryHelper::lotTrackedProduct(['barcode' => 'TURM-2-1778']);

    $receipt = InventoryHelper::receipt($this->warehouse, [
        [$first, 4],
        [$second, 6],
    ]);
    Inventory::confirmTransfer($receipt);

    Livewire::test(BarcodeOperation::class, [
        'operationType' => $receipt->operationType,
        'operation'     => $receipt->fresh(),
    ])->set('barcode', 'TURM-2-1778')
        ->call('scan')
        ->set('barcode', 'TUR-A-1778')
        ->call('scan')
        ->set('barcode', 'TURM-2-1778')
        ->call('scan')
        ->set('barcode', 'TUR-B-1778')
        ->call('scan')
        ->assertSet('scanResult.matched', false);

    $lines = $receipt->fresh()->moveLines;

    expect($lines->firstWhere('product_id', $second->id)->lot_name)->toBe('TUR-A-1778')
        ->and($lines->firstWhere('product_id', $first->id)->lot_name)->toBeNull();
});

it('accepts a new lot name that already exists for another product on a receipt', function () {
    $first = InventoryHelper::lotTrackedProduct();
    $second = InventoryHelper::lotTrackedProduct(['barcode' => 'TURM-3-1778']);
    $shared = InventoryHelper::lot($first, 'SHARED-1778');

    $receipt = InventoryHelper::receipt($this->warehouse, [
        [$second, 6],
    ]);
    Inventory::confirmTransfer($receipt);

    Livewire::test(BarcodeOperation::class, [
        'operationType' => $receipt->operationType,
        'operation'     => $receipt->fresh(),
    ])->set('barcode', 'TURM-3-1778')
        ->call('scan')
        ->set('barcode', 'SHARED-1778')
        ->call('scan')
        ->assertSet('scanResult.matched', true);

    $line = $receipt->fresh()->moveLines()->first();

    expect($line->lot_name)->toBe('SHARED-1778')
        ->and($line->lot_id)->toBeNull();
});
