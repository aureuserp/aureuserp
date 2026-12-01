<?php

use Illuminate\Support\Facades\DB;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;
use Webkul\Purchase\Filament\Admin\Widgets\PurchaseStatsWidget;
use Webkul\Purchase\Filament\Admin\Widgets\PurchaseTrendWidget;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';

beforeEach(function () {
    foreach (['inventories', 'purchases', 'accounts'] as $plugin) {
        TestBootstrapHelper::ensurePluginInstalled($plugin);

        DB::table('plugins')->updateOrInsert(
            ['name' => $plugin],
            ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
        );
    }

    Package::$plugins = Plugin::all()->keyBy('name');

    FilamentHelper::actingAs([]);
});

it('ends the purchase trend on the selected end date', function () {
    $widget = new PurchaseTrendWidget;

    $widget->pageFilters = ['start_date' => '2001-01-01', 'end_date' => '2001-01-03'];

    $data = (fn () => $this->getData())->call($widget);

    expect($data['labels'])->toBe(['Jan 01', 'Jan 02', 'Jan 03']);
});

it('does not poll the server for new dashboard data', function (string $widget) {
    expect((fn () => $this->getPollingInterval())->call(new $widget))->toBeNull();
})->with([
    'stats' => [PurchaseStatsWidget::class],
    'trend' => [PurchaseTrendWidget::class],
]);
