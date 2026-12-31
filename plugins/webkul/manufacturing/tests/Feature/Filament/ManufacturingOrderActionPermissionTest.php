<?php

use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Manufacturing\Enums\ManufacturingOrderState;
use Webkul\Manufacturing\Enums\WorkOrderState;
use Webkul\Manufacturing\Filament\Clusters\Operations\Resources\ManufacturingOrderResource\Pages\EditManufacturingOrder;
use Webkul\Manufacturing\Filament\Clusters\Operations\Resources\ManufacturingOrderResource\Pages\ViewManufacturingOrder;
use Webkul\Manufacturing\Filament\Clusters\Operations\Resources\WorkOrderResource\Pages\ListWorkOrders;
use Webkul\Manufacturing\Models\Order;
use Webkul\Manufacturing\Models\WorkOrder;
use Webkul\Manufacturing\Settings\OperationSettings;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;
use Webkul\Security\PermissionRegistrar;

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

function draftManufacturingOrder(): Order
{
    ManufacturingHelper::actingAsAdmin();

    $finished = ManufacturingHelper::product();
    $bom = ManufacturingHelper::bom($finished, [[ManufacturingHelper::product(), 2]]);

    return ManufacturingHelper::order(InventoryHelper::warehouse(), $finished, $bom, 1);
}

function actingAsManufacturingOrderUser(array $abilities): void
{
    FilamentHelper::actingAs(array_map(fn (string $ability): string => $ability.'_manufacturing_manufacturing::order', $abilities));

    app(PermissionRegistrar::class)->forgetCachedPermissions();
}

function confirmedWorkOrder(): WorkOrder
{
    $order = ManufacturingHelper::confirm(draftManufacturingOrder());

    return ManufacturingHelper::workOrder($order, ManufacturingHelper::workCenter());
}

function actingAsWorkOrderUser(array $abilities, array $orderAbilities = []): void
{
    FilamentHelper::actingAs([
        ...array_map(fn (string $ability): string => $ability.'_manufacturing_work::order', $abilities),
        ...array_map(fn (string $ability): string => $ability.'_manufacturing_manufacturing::order', $orderAbilities),
    ]);

    app(PermissionRegistrar::class)->forgetCachedPermissions();
}

it('hides confirm and cancel from a view-only user and refuses a crafted confirm', function (): void {
    $order = draftManufacturingOrder();

    actingAsManufacturingOrderUser(['view_any', 'view']);

    Livewire::test(ViewManufacturingOrder::class, ['record' => $order->id])
        ->assertActionHidden('confirm')
        ->assertActionHidden('cancel')
        ->call('mountAction', 'confirm')
        ->call('callMountedAction');

    expect($order->refresh()->state)->toBe(ManufacturingOrderState::DRAFT);
});

it('hides plan and start from a view-only user and refuses a crafted cancel on a confirmed order', function (): void {
    $order = ManufacturingHelper::confirm(draftManufacturingOrder());

    actingAsManufacturingOrderUser(['view_any', 'view']);

    Livewire::test(ViewManufacturingOrder::class, ['record' => $order->id])
        ->assertActionHidden('plan')
        ->assertActionHidden('start')
        ->assertActionHidden('cancel')
        ->call('mountAction', 'cancel')
        ->call('callMountedAction');

    expect($order->refresh()->state)->toBe(ManufacturingOrderState::CONFIRMED);
});

it('hides unplan from a view-only user on a planned order', function (): void {
    $order = ManufacturingHelper::confirm(draftManufacturingOrder());
    $order->update(['is_planned' => true]);

    actingAsManufacturingOrderUser(['view_any', 'view']);

    Livewire::test(ViewManufacturingOrder::class, ['record' => $order->id])
        ->assertActionHidden('unplan');
});

it('offers the manufacturing order actions to a user who may update orders', function (): void {
    $order = draftManufacturingOrder();

    actingAsManufacturingOrderUser(['view_any', 'view', 'update']);

    Livewire::test(ViewManufacturingOrder::class, ['record' => $order->id])
        ->assertActionVisible('confirm')
        ->assertActionVisible('cancel')
        ->callAction('confirm');

    expect($order->refresh()->state)->toBe(ManufacturingOrderState::CONFIRMED);

    Livewire::test(EditManufacturingOrder::class, ['record' => $order->id])
        ->assertActionVisible('done')
        ->assertActionVisible('plan')
        ->assertActionVisible('start');
});

it('hides start from a view-only work order user and refuses a crafted start', function (): void {
    $workOrder = confirmedWorkOrder();
    $state = $workOrder->refresh()->state;

    actingAsWorkOrderUser(['view_any', 'view']);

    Livewire::test(ListWorkOrders::class)
        ->assertActionHidden(TestAction::make('button_start')->table($workOrder))
        ->call('mountAction', 'button_start', [], ['table' => true, 'recordKey' => (string) $workOrder->id])
        ->call('callMountedAction');

    expect($workOrder->refresh()->state)->toBe($state);
});

it('hides pause and done from a view-only work order user', function (): void {
    $workOrder = confirmedWorkOrder();

    actingAsWorkOrderUser(['view_any', 'view']);
    ManufacturingHelper::startWorkOrder($workOrder);

    Livewire::test(ListWorkOrders::class)
        ->assertActionHidden(TestAction::make('button_pending')->table($workOrder))
        ->assertActionHidden(TestAction::make('button_done')->table($workOrder));
});

it('offers the work order actions to a user who may update work orders', function (): void {
    $workOrder = confirmedWorkOrder();

    actingAsWorkOrderUser(['view_any', 'view', 'update']);

    Livewire::test(ListWorkOrders::class)
        ->callAction(TestAction::make('button_start')->table($workOrder))
        ->assertActionVisible(TestAction::make('button_pending')->table($workOrder))
        ->assertActionVisible(TestAction::make('button_done')->table($workOrder));

    expect($workOrder->refresh()->state)->toBe(WorkOrderState::PROGRESS);
});

it('gates the work order buttons on the manufacturing order form by the work order update permission', function (array $abilities, bool $offered): void {
    app(OperationSettings::class)->fill(['enable_work_orders' => true])->save();

    $workOrder = confirmedWorkOrder();

    actingAsWorkOrderUser($abilities, ['view_any', 'view', 'update']);

    $html = Livewire::test(EditManufacturingOrder::class, ['record' => $workOrder->manufacturing_order_id])->html();

    expect(str_contains($html, 'button_start'))->toBe($offered);
})->with([
    'view only'  => [['view_any', 'view'], false],
    'may update' => [['view_any', 'view', 'update'], true],
]);
