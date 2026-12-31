<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\CancelAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\ConfirmAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\ResetToDraftAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\ReverseAction;
use Webkul\Accounting\Filament\Clusters\Accounting\Resources\JournalEntryResource\Pages\ViewJournalEntry;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../../../accounts/tests/Helpers/AccountHelper.php';

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('accounting');

    DB::table('plugins')->whereIn('name', ['accounts', 'accounting'])->update([
        'is_installed' => true,
        'is_active'    => true,
        'updated_at'   => now(),
    ]);

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');
});

it('hides the draft journal entry actions from a view-only user and refuses a crafted confirm', function (): void {
    FilamentHelper::actingAs(['view_any_accounting_journal::entry', 'view_accounting_journal::entry']);

    $entry = AccountHelper::journalEntry();
    AccountHelper::entryLine($entry, AccountHelper::account('receivable'), 100, 0);
    AccountHelper::entryLine($entry, AccountHelper::account('income'), 0, 100);

    Livewire::test(ViewJournalEntry::class, ['record' => $entry->id])
        ->assertActionHidden(ConfirmAction::class)
        ->assertActionHidden(CancelAction::class)
        ->call('mountAction', ConfirmAction::getDefaultName())
        ->call('callMountedAction');

    expect($entry->refresh()->state)->toBe(MoveState::DRAFT);
});

it('hides the posted journal entry actions from a view-only user and refuses a crafted reset', function (): void {
    FilamentHelper::actingAs(['view_any_accounting_journal::entry', 'view_accounting_journal::entry']);

    $entry = AccountHelper::journalEntry();
    AccountHelper::entryLine($entry, AccountHelper::account('receivable'), 100, 0);
    AccountHelper::entryLine($entry, AccountHelper::account('income'), 0, 100);
    $entry = AccountHelper::post($entry);

    Livewire::test(ViewJournalEntry::class, ['record' => $entry->id])
        ->assertActionHidden(ReverseAction::class)
        ->assertActionHidden(ResetToDraftAction::class)
        ->call('mountAction', ResetToDraftAction::getDefaultName())
        ->call('callMountedAction');

    expect($entry->refresh()->state)->toBe(MoveState::POSTED);
});

it('offers confirm and reverse on a journal entry to a user who may update and create entries', function (): void {
    FilamentHelper::actingAs(['view_any_accounting_journal::entry', 'view_accounting_journal::entry', 'update_accounting_journal::entry', 'create_accounting_journal::entry']);

    $entry = AccountHelper::journalEntry();
    AccountHelper::entryLine($entry, AccountHelper::account('receivable'), 100, 0);
    AccountHelper::entryLine($entry, AccountHelper::account('income'), 0, 100);

    Livewire::test(ViewJournalEntry::class, ['record' => $entry->id])
        ->assertActionVisible(ConfirmAction::class);

    $entry = AccountHelper::post($entry);

    Livewire::test(ViewJournalEntry::class, ['record' => $entry->id])
        ->assertActionVisible(ReverseAction::class)
        ->assertActionVisible(ResetToDraftAction::class);
});
