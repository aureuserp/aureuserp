<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Accounting\Filament\Clusters\Settings\Pages\ManageDefaultAccounts;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../../../accounts/tests/Helpers/AccountHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('accounting');

    DB::table('plugins')->updateOrInsert(
        ['name' => 'accounting'],
        ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
    );

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');
});

it('labels default account settings options with code and name', function () {
    FilamentHelper::actingAs(['page_accounting_manage_default_accounts']);

    $account = AccountHelper::account('income');
    $account->update(['code' => '990613', 'name' => 'Picker Sales']);

    $options = Livewire::test(ManageDefaultAccounts::class)->instance()
        ->getSchema('form')->getFlatFields(withHidden: true)['income_account_id']->getOptions();

    expect($options[$account->id])->toBe('990613 Picker Sales');
});
