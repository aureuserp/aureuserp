<?php

use Livewire\Livewire;
use Webkul\PluginManager\Filament\Resources\PluginResource\Pages\ListPlugins;
use Webkul\PluginManager\Models\Plugin;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensureERPInstalled();
});

it('hides the plugin lifecycle actions from a view-only user and refuses crafted calls', function () {
    $available = Plugin::create(['name' => 'zz-available-plugin', 'is_installed' => false, 'is_active' => false]);
    $installed = Plugin::create(['name' => 'zz-installed-plugin', 'is_installed' => true, 'is_active' => true]);

    FilamentHelper::actingAs(['view_any_plugin_manager_plugin', 'view_plugin_manager_plugin']);

    Livewire::test(ListPlugins::class)
        ->assertActionHidden('sync_plugins')
        ->assertTableActionHidden('install', $available)
        ->assertTableActionHidden('uninstall', $installed)
        ->call('mountAction', 'install', [], ['table' => true, 'recordKey' => $available->getKey()])
        ->call('callMountedAction')
        ->call('mountAction', 'uninstall', [], ['table' => true, 'recordKey' => $installed->getKey()])
        ->call('callMountedAction')
        ->assertNotNotified();

    expect($available->refresh()->is_installed)->toBeFalsy()
        ->and($installed->refresh()->is_installed)->toBeTruthy();
});

it('offers the plugin lifecycle actions to a user who can manage plugins', function () {
    $available = Plugin::create(['name' => 'zz-available-plugin', 'is_installed' => false, 'is_active' => false]);
    $installed = Plugin::create(['name' => 'zz-installed-plugin', 'is_installed' => true, 'is_active' => true]);

    FilamentHelper::actingAs([
        'view_any_plugin_manager_plugin',
        'view_plugin_manager_plugin',
        'create_plugin_manager_plugin',
        'update_plugin_manager_plugin',
        'delete_plugin_manager_plugin',
    ]);

    Livewire::test(ListPlugins::class)
        ->assertActionVisible('sync_plugins')
        ->assertTableActionVisible('install', $available)
        ->assertTableActionVisible('uninstall', $installed);
});
