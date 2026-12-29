<?php

use Illuminate\Support\Facades\DB;
use Webkul\Account\Enums\JournalType;
use Webkul\Account\Models\Journal;
use Webkul\Support\Models\Company;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('accounts');
});

it('adds manual payment lines only to bank and cash journals that have none', function (): void {
    foreach (['inbound', 'outbound'] as $paymentType) {
        if (! DB::table('accounts_payment_methods')->where('code', 'manual')->where('payment_type', $paymentType)->exists()) {
            DB::table('accounts_payment_methods')->insert(['code' => 'manual', 'payment_type' => $paymentType, 'name' => 'Manual Payment']);
        }
    }

    $company = Company::factory()->create();

    $bank = Journal::factory()->bank()->company($company)->create();
    $cash = Journal::factory()->company($company)->create(['type' => JournalType::CASH]);
    $configured = Journal::factory()->bank()->company($company)->create();
    $sale = Journal::factory()->sale()->company($company)->create();

    DB::table('accounts_payment_method_lines')->whereIn('journal_id', [$bank->id, $cash->id, $configured->id, $sale->id])->delete();

    DB::table('accounts_payment_method_lines')->insert(['journal_id' => $configured->id, 'name' => 'Cheque']);

    $migration = require __DIR__.'/../../../database/migrations/2026_12_03_100000_backfill_bank_cash_journal_payment_method_lines.php';

    $migration->up();
    $migration->up();

    $paymentTypes = fn (Journal $journal) => DB::table('accounts_payment_method_lines as lines')
        ->join('accounts_payment_methods as methods', 'methods.id', '=', 'lines.payment_method_id')
        ->where('lines.journal_id', $journal->id)
        ->orderBy('methods.payment_type')
        ->pluck('methods.payment_type')
        ->all();

    expect($paymentTypes($bank))->toBe(['inbound', 'outbound'])
        ->and($paymentTypes($cash))->toBe(['inbound', 'outbound'])
        ->and(DB::table('accounts_payment_method_lines')->where('journal_id', $configured->id)->pluck('name')->all())->toBe(['Cheque'])
        ->and(DB::table('accounts_payment_method_lines')->where('journal_id', $sale->id)->count())->toBe(0);
});
