<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Webkul\Account\Enums\PaymentState;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../Helpers/AccountHelper.php';

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('accounts');

    DB::table('plugins')->updateOrInsert(
        ['name' => 'accounts'],
        ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
    );

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    AccountHelper::actingAsAdmin();

    $this->debitAccount = AccountHelper::account('expense');
    $this->creditAccount = AccountHelper::account('income');
});

it('reverses a posted entry so every account nets to zero', function (): void {
    $entry = AccountHelper::journalEntry();
    AccountHelper::entryLine($entry, $this->debitAccount, debit: 100, credit: 0);
    AccountHelper::entryLine($entry, $this->creditAccount, debit: 0, credit: 100);

    AccountHelper::post($entry);

    $reversal = AccountHelper::reverse($entry);

    $all = $entry->refresh()->lines->concat($reversal->refresh()->lines);

    foreach ($all->groupBy('account_id') as $lines) {
        expect((float) $lines->sum(fn ($line) => (float) $line->debit - (float) $line->credit))->toBe(0.0);
    }
});

it('swaps debit and credit on a reversed entry', function (): void {
    $entry = AccountHelper::journalEntry();
    AccountHelper::entryLine($entry, $this->debitAccount, debit: 100, credit: 0);
    AccountHelper::entryLine($entry, $this->creditAccount, debit: 0, credit: 100);

    AccountHelper::post($entry);

    $reversal = AccountHelper::reverse($entry);

    $line = $reversal->refresh()->lines->first(fn ($line) => (float) $line->balance === -100.0);

    expect((float) $line->debit)->toBe(0.0)
        ->and((float) $line->credit)->toBe(100.0);
});

it('keeps reversed debit and credit stable through a later recompute', function (): void {
    $entry = AccountHelper::journalEntry();
    AccountHelper::entryLine($entry, $this->debitAccount, debit: 100, credit: 0);
    AccountHelper::entryLine($entry, $this->creditAccount, debit: 0, credit: 100);

    AccountHelper::post($entry);

    $reversal = AccountHelper::reverse($entry);

    AccountHelper::compute($reversal);

    $line = $reversal->refresh()->lines->first(fn ($line) => (float) $line->balance === -100.0);

    expect((float) $line->debit)->toBe(0.0)
        ->and((float) $line->credit)->toBe(100.0);
});

it('reverses a storno entry so debit and credit follow the storno branch', function (): void {
    $entry = AccountHelper::journalEntry(overrides: ['is_storno' => true]);
    AccountHelper::entryLine($entry, $this->debitAccount, debit: 100, credit: 0);
    AccountHelper::entryLine($entry, $this->creditAccount, debit: 0, credit: 100);

    AccountHelper::post($entry);

    $reversal = AccountHelper::reverse($entry);

    $line = $reversal->refresh()->lines->first(fn ($line) => (float) $line->balance === -100.0);

    expect((float) $line->debit)->toBe(-100.0)
        ->and((float) $line->credit)->toBe(0.0);
});

it('reopens a paid invoice when its matched receipt entry is reversed', function (): void {
    $invoice = AccountHelper::invoice();
    AccountHelper::productLine($invoice, $this->creditAccount, qty: 1, priceUnit: 200);
    AccountHelper::post($invoice);

    $receivable = $invoice->refresh()->paymentTermLines->first()->account;

    $receipt = AccountHelper::journalEntry(overrides: ['partner_id' => $invoice->partner_id]);
    AccountHelper::entryLine($receipt, $this->debitAccount, debit: 200, credit: 0);
    AccountHelper::entryLine($receipt, $receivable, debit: 0, credit: 200);
    AccountHelper::post($receipt);
    AccountHelper::reconcile($invoice, $receipt);

    expect($invoice->refresh()->payment_state)->toBe(PaymentState::PAID);

    $reversal = AccountHelper::reverseAndCancel($receipt);

    $lines = $receipt->refresh()->lines->merge($reversal->refresh()->lines)->where('account_id', $receivable->id);

    expect($invoice->refresh()->payment_state)->toBe(PaymentState::NOT_PAID)
        ->and((float) $invoice->amount_residual)->toBe(200.0)
        ->and((bool) $invoice->paymentTermLines->first()->reconciled)->toBeFalse()
        ->and($lines)->toHaveCount(2)
        ->and($lines->every(fn ($line) => $line->reconciled))->toBeTrue()
        ->and($lines->pluck('full_reconcile_id')->unique())->toHaveCount(1);
});

it('keeps the other matches when one of two receipt entries is reversed', function (): void {
    $invoice = AccountHelper::invoice();
    AccountHelper::productLine($invoice, $this->creditAccount, qty: 1, priceUnit: 200);
    AccountHelper::post($invoice);

    $receivable = $invoice->refresh()->paymentTermLines->first()->account;

    [$kept, $reversed] = collect([50, 150])->map(function (int $amount) use ($invoice, $receivable) {
        $receipt = AccountHelper::journalEntry(overrides: ['partner_id' => $invoice->partner_id]);
        AccountHelper::entryLine($receipt, $this->debitAccount, debit: $amount, credit: 0);
        AccountHelper::entryLine($receipt, $receivable, debit: 0, credit: $amount);
        AccountHelper::post($receipt);
        AccountHelper::reconcile($invoice, $receipt);

        return $receipt;
    });

    AccountHelper::reverseAndCancel($reversed);

    expect($invoice->refresh()->payment_state)->toBe(PaymentState::PARTIAL)
        ->and((float) $invoice->amount_residual)->toBe(150.0)
        ->and((bool) $kept->refresh()->lines->firstWhere('account_id', $receivable->id)->reconciled)->toBeTrue();
});
