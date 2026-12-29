<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Inventory\Enums\ManufactureStep;
use Webkul\Inventory\Filament\Clusters\Operations\Actions as OperationActions;
use Webkul\Manufacturing\Filament\Clusters\Operations\Resources\TransferResource\Pages\ViewTransfer;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../../../inventories/tests/Helpers/InventoryHelper.php';
require_once __DIR__.'/../../Helpers/ManufacturingHelper.php';

beforeEach(function (): void {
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
});

function manufacturingTransferPage(array $permissions)
{
    FilamentHelper::actingAs(['view_any_manufacturing_order', 'view_manufacturing_order', ...$permissions]);

    $warehouse = ManufacturingHelper::multiStepWarehouse(ManufactureStep::TWO_STEPS);
    $finished = ManufacturingHelper::product();
    $component = ManufacturingHelper::product();

    InventoryHelper::stockUp($component, $warehouse->lotStockLocation, 10);

    $bom = ManufacturingHelper::bom($finished, [[$component, 2]]);

    $order = ManufacturingHelper::confirm(ManufacturingHelper::order($warehouse, $finished, $bom, 5));

    return Livewire::test(ViewTransfer::class, [
        'record'       => $order->inventoryOperations()->firstOrFail()->id,
        'parentRecord' => $order,
    ])->assertOk();
}

it('offers the transfer actions on a manufacturing transfer to a user who may update it', function (): void {
    manufacturingTransferPage(['update_inventory_internal'])
        ->assertActionVisible(OperationActions\ValidateAction::class)
        ->assertActionVisible(OperationActions\CancelAction::class);
});

it('hides the transfer actions on a manufacturing transfer from a user who cannot update it', function (): void {
    manufacturingTransferPage([])
        ->assertActionHidden(OperationActions\ValidateAction::class)
        ->assertActionHidden(OperationActions\CancelAction::class)
        ->assertActionHidden('delete');
});
