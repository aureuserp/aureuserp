<?php

use Illuminate\Support\Facades\Route;
use Webkul\PointOfSale\Models\Session;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../../../inventories/tests/Helpers/InventoryHelper.php';
require_once __DIR__.'/../../Helpers/PosHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('inventories');
    TestBootstrapHelper::ensurePluginInstalled('accounts');
    TestBootstrapHelper::ensurePluginInstalled('point-of-sale');

    if (! Route::has('point-of-sale.till.registers')) {
        require base_path('plugins/webkul/point-of-sale/routes/web.php');

        app('router')->getRoutes()->refreshNameLookups();
    }

    $this->config = PosHelper::configWithCashMethod(InventoryHelper::warehouse());
});

function actingAsTillUser(array $permissions): void
{
    FilamentHelper::actingAs($permissions)->forceFill(['is_active' => true])->saveQuietly();
}

it('refuses the till to a user without the point of sale registers permission', function () {
    actingAsTillUser(['view_any_point_of_sale_order']);

    $this->getJson(route('point-of-sale.till.registers'))->assertForbidden();

    $this->postJson(route('point-of-sale.till.configs.session.open', $this->config))->assertForbidden();

    expect(Session::query()->where('config_id', $this->config->id)->exists())->toBeFalse();
});

it('lets a user with the point of sale registers permission use the till', function () {
    actingAsTillUser(['page_point_of_sale_registers']);

    $this->getJson(route('point-of-sale.till.registers'))->assertOk();
});
