<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Accounting\Filament\Clusters\Reporting\Pages\BalanceSheet;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../../../accounts/tests/Helpers/AccountHelper.php';
require_once __DIR__.'/../../Helpers/ReportHelper.php';

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('accounting');

    DB::table('plugins')->whereIn('name', ['accounts', 'accounting'])->update([
        'is_installed' => true,
        'is_active'    => true,
        'updated_at'   => now(),
    ]);

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    FilamentHelper::actingAs(['page_accounting_balance_sheet']);

    $this->income = AccountHelper::account('income');
    $this->expense = AccountHelper::account('expense');
    $this->partner = AccountHelper::partner();
});

it('renders the balance sheet page', function (): void {
    Livewire::test(BalanceSheet::class)->assertOk();
});

it('keeps assets equal to liabilities plus equity', function (): void {
    ReportHelper::postedSale('2026-03-10', 2, 100, $this->income, $this->partner);

    $data = ReportHelper::data(BalanceSheet::class, 'balanceSheetData', ['date_range' => '2026-03-01 - 2026-03-31']);

    expect((float) $data['sections'][0]['total'])->toBe((float) $data['grand_total']);
});

it('reports the receivable as an asset', function (): void {
    ReportHelper::postedSale('2026-03-10', 2, 100, $this->income, $this->partner);

    $data = ReportHelper::data(BalanceSheet::class, 'balanceSheetData', ['date_range' => '2026-03-01 - 2026-03-31']);

    expect((float) $data['sections'][0]['total'])->toBe(200.0);
});

it('carries current year revenue into equity', function (): void {
    ReportHelper::postedSale('2026-03-10', 2, 100, $this->income, $this->partner);

    $data = ReportHelper::data(BalanceSheet::class, 'balanceSheetData', ['date_range' => '2026-03-01 - 2026-03-31']);

    expect((float) $data['sections'][2]['total'])->toBe(200.0);
});

it('stays balanced once expenses are posted too', function (): void {
    ReportHelper::postedSale('2026-03-10', 2, 100, $this->income, $this->partner);
    ReportHelper::postedBill('2026-03-12', 1, 60, $this->expense, $this->partner);

    $data = ReportHelper::data(BalanceSheet::class, 'balanceSheetData', ['date_range' => '2026-03-01 - 2026-03-31']);

    expect((float) $data['sections'][0]['total'])->toBe((float) $data['grand_total']);
});

it('keeps a net loss negative in total equity', function (): void {
    ReportHelper::postedBill('2026-03-12', 1, 60, $this->expense, $this->partner);

    $data = ReportHelper::data(BalanceSheet::class, 'balanceSheetData', ['date_range' => '2026-03-01 - 2026-03-31']);

    expect((float) $data['sections'][2]['total'])->toBe(-60.0)
        ->and((float) $data['grand_total'])->toBe((float) $data['sections'][0]['total']);
});

it('splits unallocated earnings by the year of the report date', function (): void {
    ReportHelper::postedSale('2024-05-10', 1, 50, $this->income, $this->partner);
    ReportHelper::postedSale('2025-06-10', 1, 200, $this->income, $this->partner);
    ReportHelper::postedSale('2025-10-10', 1, 100, $this->income, $this->partner);

    $data = ReportHelper::data(BalanceSheet::class, 'balanceSheetData', ['date_range' => '2025-06-01 - 2025-06-30']);

    [$currentYear, $previousYears] = $data['sections'][2]['subsections'][0]['accounts'];

    expect((float) $currentYear['balance'])->toBe(200.0)
        ->and((float) $previousYears['balance'])->toBe(50.0)
        ->and((float) $data['grand_total'])->toBe((float) $data['sections'][0]['total']);
});

it('excludes draft entries from the balance sheet', function (): void {
    ReportHelper::draftSale('2026-03-10', 7, 100, $this->income, $this->partner);
    ReportHelper::postedSale('2026-03-10', 2, 100, $this->income, $this->partner);

    $data = ReportHelper::data(BalanceSheet::class, 'balanceSheetData', ['date_range' => '2026-03-01 - 2026-03-31']);

    expect((float) $data['sections'][0]['total'])->toBe(200.0);
});
