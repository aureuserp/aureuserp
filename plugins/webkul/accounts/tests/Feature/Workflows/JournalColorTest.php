<?php

use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Webkul\Account\Filament\Resources\JournalResource\Pages\EditJournal;
use Webkul\Account\Models\Journal;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('accounts');
});

it('seeds the default journals with a valid hex color or none', function () {
    $colors = DB::table('accounts_journals')
        ->whereIn('key', ['journal.sale', 'journal.purchase', 'journal.miscellaneous', 'journal.exchange-difference'])
        ->pluck('color');

    expect($colors)->not->toBeEmpty()
        ->and($colors->filter()->every(fn ($color) => preg_match('/^#[0-9A-Fa-f]{6}$/', $color)))->toBeTrue();
});

it('saves a seeded default journal without touching its color', function () {
    FilamentHelper::actingAs(['view_any_account_journal', 'view_account_journal', 'update_account_journal']);

    $journal = Journal::query()->where('key', 'journal.sale')->firstOrFail();

    Livewire::test(EditJournal::class, ['record' => $journal->id])
        ->call('save')
        ->assertHasNoFormErrors();
});

it('clears stored journal colors that are not valid hex colors and keeps the rest', function () {
    $numeric = Journal::factory()->create();
    $zero = Journal::factory()->create();
    $hex = Journal::factory()->create(['color' => '#3B82F6']);
    $none = Journal::factory()->create(['color' => null]);

    DB::table('accounts_journals')->where('id', $numeric->id)->update(['color' => '11']);
    DB::table('accounts_journals')->where('id', $zero->id)->update(['color' => '0']);

    $migration = require __DIR__.'/../../../database/migrations/2026_12_24_100000_clear_invalid_journal_colors.php';

    $migration->up();
    $migration->up();

    $color = fn (Journal $journal) => DB::table('accounts_journals')->where('id', $journal->id)->value('color');

    expect($color($numeric))->toBeNull()
        ->and($color($zero))->toBeNull()
        ->and($color($hex))->toBe('#3B82F6')
        ->and($color($none))->toBeNull();
});
