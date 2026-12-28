<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Inventory\Enums\RuleAction;
use Webkul\Inventory\Filament\Clusters\Configurations\Resources\RuleResource\Pages\ViewRule;
use Webkul\Inventory\Models\Rule;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';

beforeEach(function () {
    foreach (['products', 'inventories'] as $plugin) {
        TestBootstrapHelper::ensurePluginInstalled($plugin);

        DB::table('plugins')->updateOrInsert(
            ['name' => $plugin],
            ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
        );
    }

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    FilamentHelper::actingAs(['view_any_inventory_rule', 'view_inventory_rule', 'update_inventory_rule']);
});

it('escapes the destination name in the rule description', function (RuleAction $action): void {
    $rule = Rule::factory()->create(['action' => $action]);
    $location = $rule->operationType->destinationLocation;
    $location->update(['name' => 'Stock <East> & West']);

    Livewire::test(ViewRule::class, ['record' => $rule->id])
        ->assertSeeHtml('<b>'.e($location->full_name).'</b>')
        ->assertDontSeeHtml('Stock <East> & West');
})->with([RuleAction::BUY, RuleAction::MANUFACTURE]);
