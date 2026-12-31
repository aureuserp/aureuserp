<?php

use Illuminate\Support\Facades\DB;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;
use Webkul\PointOfSale\Models\Delivery;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../../../inventories/tests/Helpers/InventoryHelper.php';

beforeEach(function (): void {
    foreach (['inventories', 'accounts', 'point-of-sale'] as $plugin) {
        TestBootstrapHelper::ensurePluginInstalled($plugin);
    }

    DB::table('plugins')->whereIn('name', ['inventories', 'accounts', 'point-of-sale'])->update([
        'is_installed' => true,
        'is_active'    => true,
        'updated_at'   => now(),
    ]);

    Package::$plugins = Plugin::all()->keyBy('name');
});

it('applies the point of sale delivery permission to a point of sale delivery', function (): void {
    $warehouse = InventoryHelper::warehouse();
    $operation = InventoryHelper::delivery($warehouse, [[InventoryHelper::product(), 1]]);
    $delivery = Delivery::findOrFail($operation->id);

    expect(FilamentHelper::actingAs(['view_point_of_sale_order::delivery', 'update_point_of_sale_order::delivery'])->can('update', $delivery))->toBeTrue()
        ->and(FilamentHelper::actingAs(['view_point_of_sale_order::delivery'])->can('update', $delivery))->toBeFalse()
        ->and(FilamentHelper::actingAs(['update_inventory_delivery'])->can('update', $delivery))->toBeFalse()
        ->and(FilamentHelper::actingAs(['view_point_of_sale_order'])->can('view', $delivery))->toBeFalse()
        ->and(FilamentHelper::actingAs(['view_point_of_sale_order::delivery'])->can('view', $delivery))->toBeTrue();
});
