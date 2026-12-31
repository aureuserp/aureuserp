<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Webkul\Inventory\Enums\LocationType;
use Webkul\Inventory\Enums\MoveState;
use Webkul\Inventory\Models\Category as InventoryCategory;
use Webkul\Inventory\Models\Move as InventoryMove;
use Webkul\Inventory\Models\Product as InventoryProduct;
use Webkul\Inventory\Models\Route;
use Webkul\Inventory\Models\Rule;
use Webkul\Manufacturing\Enums\ManufacturingOrderState;
use Webkul\Manufacturing\Models\Order as ManufacturingOrder;
use Webkul\Manufacturing\Models\Warehouse as ManufacturingWarehouse;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;
use Webkul\Sale\Enums\OrderState;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../inventories/tests/Helpers/InventoryHelper.php';
require_once __DIR__.'/../../../../sales/tests/Helpers/SaleHelper.php';
require_once __DIR__.'/../../Helpers/ManufacturingHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('inventories');
    TestBootstrapHelper::ensurePluginInstalled('sales');
    TestBootstrapHelper::ensurePluginInstalled('manufacturing');

    foreach (['inventories', 'sales', 'manufacturing'] as $plugin) {
        DB::table('plugins')->updateOrInsert(
            ['name' => $plugin],
            ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
        );
    }

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    ManufacturingHelper::actingAsAdmin();

    $this->warehouse = InventoryHelper::warehouse();
});

it('creates a manufacturing order instead of a vendor receipt for a make-to-order manufactured product', function () {
    $manufacturingWarehouse = ManufacturingWarehouse::query()->whereKey($this->warehouse->id)->firstOrFail();

    $mtoRoute = Route::withTrashed()->where('key', 'route.mto')->firstOrFail();
    $mtoRoute->restore();

    $manufactureRoute = Route::withTrashed()->findOrFail($manufacturingWarehouse->pbm_route_id);
    $manufactureRoute->restore();

    Rule::withTrashed()
        ->where('warehouse_id', $this->warehouse->id)
        ->where('key', 'rule.vendors-stock')
        ->firstOrFail()
        ->restore();

    $finished = ManufacturingHelper::product();
    $componentA = ManufacturingHelper::product();
    $componentB = ManufacturingHelper::product();

    $inventoryProduct = InventoryProduct::query()->findOrFail($finished->id);
    $inventoryProduct->routes()->sync([$mtoRoute->id]);

    $inventoryCategory = InventoryCategory::query()->findOrFail($finished->category_id);
    $inventoryCategory->routes()->sync([$manufactureRoute->id]);

    ManufacturingHelper::bom($finished, [[$componentA, 2], [$componentB, 1]], ['operation_type_id' => null]);

    InventoryHelper::stockUp($componentA, $this->warehouse->lotStockLocation, 8);
    InventoryHelper::stockUp($componentB, $this->warehouse->lotStockLocation, 4);

    $order = SaleHelper::order(['warehouse_id' => $this->warehouse->id]);
    SaleHelper::line($order, $finished, 4, 120);

    $order = SaleHelper::confirm($order);

    expect($order->state)->toBe(OrderState::SALE);

    $line = $order->lines()->firstOrFail();

    $lineMoves = InventoryMove::query()
        ->where('sale_order_line_id', $line->id)
        ->where('product_id', $finished->id)
        ->get();

    $outgoingMove = $lineMoves->first(
        fn (InventoryMove $move) => $move->destinationLocation?->type === LocationType::CUSTOMER,
    );

    $vendorReceipts = InventoryMove::query()
        ->where('product_id', $finished->id)
        ->get()
        ->filter(fn (InventoryMove $move) => $move->sourceLocation?->type === LocationType::SUPPLIER);

    $manufacturingOrder = ManufacturingOrder::query()
        ->where('product_id', $finished->id)
        ->where('origin', $order->name)
        ->first();

    expect($outgoingMove)->not->toBeNull()
        ->and($vendorReceipts)->toHaveCount(0)
        ->and($manufacturingOrder)->not->toBeNull()
        ->and((float) $manufacturingOrder->quantity)->toBe(4.0)
        ->and($manufacturingOrder->state)->toBe(ManufacturingOrderState::CONFIRMED)
        ->and($manufacturingOrder->procurement_group_id)->toBe($order->procurement_group_id)
        ->and($manufacturingOrder->finishedMoves->first()?->moveDestinations->pluck('id')->all())->toContain($outgoingMove->id);

    ManufacturingHelper::produce($manufacturingOrder, 4);

    expect($manufacturingOrder->refresh()->state)->toBe(ManufacturingOrderState::DONE)
        ->and($outgoingMove->refresh()->state)->toBe(MoveState::ASSIGNED);
});
