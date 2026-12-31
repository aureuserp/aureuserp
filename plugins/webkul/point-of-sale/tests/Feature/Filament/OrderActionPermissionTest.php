<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;
use Webkul\PointOfSale\Enums\SessionState;
use Webkul\PointOfSale\Facades\PointOfSale;
use Webkul\PointOfSale\Filament\Admin\Clusters\Configurations\Resources\ConfigResource\Actions\OpenTerminalAction;
use Webkul\PointOfSale\Filament\Admin\Clusters\Configurations\Resources\ConfigResource\Pages\ViewConfig;
use Webkul\PointOfSale\Filament\Admin\Clusters\Orders\Actions\CashMovementAction;
use Webkul\PointOfSale\Filament\Admin\Clusters\Orders\Actions\CloseSessionAction;
use Webkul\PointOfSale\Filament\Admin\Clusters\Orders\Actions\ConfirmOpeningControlAction;
use Webkul\PointOfSale\Filament\Admin\Clusters\Orders\Actions\InvoiceOrderAction;
use Webkul\PointOfSale\Filament\Admin\Clusters\Orders\Actions\OpenRescueSessionAction;
use Webkul\PointOfSale\Filament\Admin\Clusters\Orders\Actions\RefundOrderAction;
use Webkul\PointOfSale\Filament\Admin\Clusters\Orders\Actions\RetryOrderPickingAction;
use Webkul\PointOfSale\Filament\Admin\Clusters\Orders\Resources\OrderResource\Pages\ViewOrder;
use Webkul\PointOfSale\Filament\Admin\Clusters\Orders\Resources\SessionResource\Pages\ViewSession;
use Webkul\PointOfSale\Models\Order;
use Webkul\PointOfSale\Models\Session;
use Webkul\Security\PermissionRegistrar;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../../../inventories/tests/Helpers/InventoryHelper.php';
require_once __DIR__.'/../../Helpers/PosHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('inventories');
    TestBootstrapHelper::ensurePluginInstalled('accounts');
    TestBootstrapHelper::ensurePluginInstalled('point-of-sale');

    DB::table('plugins')->whereIn('name', ['inventories', 'accounts', 'point-of-sale'])->update([
        'is_installed' => true,
        'is_active'    => true,
        'updated_at'   => now(),
    ]);

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    InventoryHelper::actingAsAdmin();

    $warehouse = InventoryHelper::warehouse();
    $this->session = PosHelper::openSession($warehouse);
    $product = InventoryHelper::product();

    InventoryHelper::stockUp($product, $warehouse->lotStockLocation, 10);

    $this->order = PointOfSale::syncOrder(PosHelper::orderPayload(
        $this->session->config,
        $this->session,
        [PosHelper::line($product->id, 1, 50.0)],
        [PosHelper::payment($this->session->config->paymentMethods->first(), 50.0)],
    ));
});

function actingAsPosUser(array $permissions): void
{
    FilamentHelper::actingAs($permissions);

    app(PermissionRegistrar::class)->forgetCachedPermissions();
}

it('hides return products from a view-only user and refuses a crafted refund', function () {
    actingAsPosUser(['view_any_point_of_sale_order', 'view_point_of_sale_order']);

    Livewire::test(ViewOrder::class, ['record' => $this->order->getKey()])
        ->assertOk()
        ->assertActionHidden(RefundOrderAction::class)
        ->call('mountAction', RefundOrderAction::getDefaultName())
        ->call('callMountedAction');

    expect(Order::query()->where('refunded_order_id', $this->order->id)->exists())->toBeFalse();
});

it('offers return products to a user who may update pos orders', function () {
    actingAsPosUser(['view_any_point_of_sale_order', 'view_point_of_sale_order', 'update_point_of_sale_order']);

    Livewire::test(ViewOrder::class, ['record' => $this->order->getKey()])
        ->assertActionVisible(RefundOrderAction::class);
});

it('hides open rescue session from a view-only user and refuses a crafted call', function () {
    $this->session->forceFill(['state' => SessionState::CLOSED])->saveQuietly();

    actingAsPosUser(['view_any_point_of_sale_session', 'view_point_of_sale_session']);

    $sessions = Session::query()->count();

    Livewire::test(ViewSession::class, ['record' => $this->session->getKey()])
        ->assertOk()
        ->assertActionHidden(OpenRescueSessionAction::class)
        ->call('mountAction', OpenRescueSessionAction::getDefaultName())
        ->call('callMountedAction');

    expect(Session::query()->count())->toBe($sessions);
});

it('hides cash in out and close session from a view-only user and refuses a crafted close', function () {
    actingAsPosUser(['view_any_point_of_sale_session', 'view_point_of_sale_session']);

    $component = Livewire::test(ViewSession::class, ['record' => $this->session->getKey()])
        ->assertOk()
        ->assertActionHidden(CashMovementAction::class)
        ->assertActionHidden(CloseSessionAction::class);

    rescue(fn () => $component
        ->call('mountAction', CloseSessionAction::getDefaultName())
        ->call('callMountedAction'), report: false);

    expect($this->session->refresh()->isLive())->toBeTrue();
});

it('offers cash in out and close session to a user who may update sessions', function () {
    actingAsPosUser(['view_any_point_of_sale_session', 'view_point_of_sale_session', 'update_point_of_sale_session']);

    Livewire::test(ViewSession::class, ['record' => $this->session->getKey()])
        ->assertActionVisible(CashMovementAction::class)
        ->assertActionVisible(CloseSessionAction::class);
});

it('hides open terminal from a user who cannot use the till', function () {
    actingAsPosUser(['view_any_point_of_sale_config', 'view_point_of_sale_config']);

    Livewire::test(ViewConfig::class, ['record' => $this->session->config->getKey()])
        ->assertOk()
        ->assertActionHidden(OpenTerminalAction::class);
});

it('offers open terminal to a user who can use the till', function () {
    actingAsPosUser(['view_any_point_of_sale_config', 'view_point_of_sale_config', 'page_point_of_sale_registers']);

    Livewire::test(ViewConfig::class, ['record' => $this->session->config->getKey()])
        ->assertActionVisible(OpenTerminalAction::class);
});

it('hides create invoice and retry picking from a view-only user', function () {
    $this->order->forceFill(['has_failed_operation' => true])->saveQuietly();

    actingAsPosUser(['view_any_point_of_sale_order', 'view_point_of_sale_order']);

    Livewire::test(ViewOrder::class, ['record' => $this->order->getKey()])
        ->assertOk()
        ->assertActionHidden(InvoiceOrderAction::class)
        ->assertActionHidden(RetryOrderPickingAction::class);
});

it('offers create invoice and retry picking to a user who may update pos orders', function () {
    $this->order->forceFill(['has_failed_operation' => true])->saveQuietly();

    actingAsPosUser(['view_any_point_of_sale_order', 'view_point_of_sale_order', 'update_point_of_sale_order']);

    Livewire::test(ViewOrder::class, ['record' => $this->order->getKey()])
        ->assertActionVisible(InvoiceOrderAction::class)
        ->assertActionVisible(RetryOrderPickingAction::class);
});

it('hides confirm opening control from a view-only user', function () {
    $this->session->forceFill(['state' => SessionState::OPENING_CONTROL])->saveQuietly();

    actingAsPosUser(['view_any_point_of_sale_session', 'view_point_of_sale_session']);

    Livewire::test(ViewSession::class, ['record' => $this->session->getKey()])
        ->assertOk()
        ->assertActionHidden(ConfirmOpeningControlAction::class);
});

it('offers confirm opening control to a user who may update sessions', function () {
    $this->session->forceFill(['state' => SessionState::OPENING_CONTROL])->saveQuietly();

    actingAsPosUser(['view_any_point_of_sale_session', 'view_point_of_sale_session', 'update_point_of_sale_session']);

    Livewire::test(ViewSession::class, ['record' => $this->session->getKey()])
        ->assertActionVisible(ConfirmOpeningControlAction::class);
});
