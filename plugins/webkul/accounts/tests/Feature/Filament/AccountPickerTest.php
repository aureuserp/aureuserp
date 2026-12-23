<?php

use Filament\Forms\Components\Select;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Account\Filament\Resources\CashRoundingResource\Pages\CreateCashRounding;
use Webkul\Account\Filament\Resources\JournalResource\Pages\CreateJournal;
use Webkul\Account\Filament\Resources\ProductCategoryResource\Pages\CreateProductCategory;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../Helpers/AccountHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('accounts');

    DB::table('plugins')->where('name', 'accounts')->update([
        'is_installed' => true,
        'is_active'    => true,
        'updated_at'   => now(),
    ]);

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    FilamentHelper::actingAs([
        'view_any_account_cash::rounding',
        'create_account_cash::rounding',
        'view_any_account_journal',
        'create_account_journal',
        'view_any_account_product::category',
        'create_account_product::category',
    ]);

    $this->account = AccountHelper::account('income');
    $this->account->update(['code' => '990612', 'name' => 'Picker Rent']);
});

function accountPicker(string $page, string $field): Select
{
    $component = Livewire::test($page)->instance();

    return $component->getSchema('form')->getFlatFields(withHidden: true)[$field];
}

it('finds an account by code and by name and labels it with both', function (string $search) {
    $results = accountPicker(CreateCashRounding::class, 'profit_account_id')->getSearchResults($search);

    expect($results)->toBe([$this->account->id => '990612 Picker Rent']);
})->with(['990612', 'Picker Rent']);

it('labels an account without a code with its name only', function () {
    $this->account->update(['code' => null]);

    $results = accountPicker(CreateCashRounding::class, 'profit_account_id')->getSearchResults('Picker Rent');

    expect($results)->toBe([$this->account->id => 'Picker Rent']);
});

it('lists preloaded accounts in code order', function () {
    $this->account->update(['code' => '000001']);

    $options = accountPicker(CreateCashRounding::class, 'profit_account_id')->getOptions();

    expect(array_key_first($options))->toBe($this->account->id);
});

it('searches the allowed accounts of a journal by code', function () {
    $picker = accountPicker(CreateJournal::class, 'invoices_journal_accounts');

    expect($picker->isSearchable())->toBeTrue()
        ->and($picker->getSearchResults('990612'))->toBe([$this->account->id => '990612 Picker Rent']);
});

it('labels the category income account with code and name', function () {
    $options = accountPicker(CreateProductCategory::class, 'property_account_income_id')->getOptions();

    expect($options[$this->account->id])->toBe('990612 Picker Rent');
});
