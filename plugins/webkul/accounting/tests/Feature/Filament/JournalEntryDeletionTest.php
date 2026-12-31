<?php

use Filament\Actions\DeleteAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Account\Enums\MoveState;
use Webkul\Accounting\Filament\Clusters\Accounting\Resources\JournalEntryResource\Pages\EditJournalEntry;
use Webkul\Accounting\Filament\Clusters\Accounting\Resources\JournalEntryResource\Pages\ListJournalEntries;
use Webkul\Accounting\Filament\Clusters\Accounting\Resources\JournalEntryResource\Pages\ViewJournalEntry;
use Webkul\Accounting\Models\JournalEntry;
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

    FilamentHelper::actingAs([
        'view_any_accounting_journal::entry',
        'view_accounting_journal::entry',
        'update_accounting_journal::entry',
        'delete_accounting_journal::entry',
        'delete_any_accounting_journal::entry',
    ]);
});

function deletionTestEntry(bool $posted): JournalEntry
{
    $entry = AccountHelper::journalEntry();

    AccountHelper::entryLine($entry, AccountHelper::account('income'), debit: 0, credit: 100);
    AccountHelper::entryLine($entry, AccountHelper::account('receivable'), debit: 100, credit: 0);

    if ($posted) {
        AccountHelper::post($entry);
    }

    return JournalEntry::query()->findOrFail($entry->id);
}

it('offers delete on the view and edit pages only for entries that are not posted', function (string $page): void {
    $posted = deletionTestEntry(posted: true);
    $draft = deletionTestEntry(posted: false);

    expect($posted->state)->toBe(MoveState::POSTED);

    Livewire::test($page, ['record' => $posted->id])
        ->assertOk()
        ->assertActionHidden(DeleteAction::class);

    Livewire::test($page, ['record' => $draft->id])
        ->assertOk()
        ->assertActionVisible(DeleteAction::class);
})->with([
    'view page' => ViewJournalEntry::class,
    'edit page' => EditJournalEntry::class,
]);

it('offers delete in the row menu only for entries that are not posted', function (): void {
    $posted = deletionTestEntry(posted: true);
    $draft = deletionTestEntry(posted: false);

    Livewire::test(ListJournalEntries::class)
        ->assertActionHidden(TestAction::make(DeleteAction::class)->table($posted))
        ->call('loadView', 'draft')
        ->assertActionVisible(TestAction::make(DeleteAction::class)->table($draft));
});

it('does not let a posted entry be selected for bulk delete', function (): void {
    $posted = deletionTestEntry(posted: true);
    $draft = deletionTestEntry(posted: false);

    $table = Livewire::test(ListJournalEntries::class)->instance()->getTable();

    expect($table->isRecordSelectable($posted))->toBeFalse()
        ->and($table->isRecordSelectable($draft))->toBeTrue();
});
