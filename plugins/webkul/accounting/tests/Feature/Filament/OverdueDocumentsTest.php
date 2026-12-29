<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Account\Enums\MoveType;
use Webkul\Account\Filament\Resources\InvoiceResource\Pages\ListInvoices;
use Webkul\Account\Models\Move;
use Webkul\Accounting\Filament\Widgets\JournalChartWidget;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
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

    AccountHelper::actingAsAdmin();
});

function partlyPaidPastDueDocument(MoveType $type, string $accountType): Move
{
    $move = AccountHelper::invoice($type, null, null, [
        'invoice_date'     => now()->subDays(30)->toDateString(),
        'date'             => now()->subDays(30)->toDateString(),
        'invoice_date_due' => now()->subDays(10)->toDateString(),
    ]);

    AccountHelper::productLine($move, AccountHelper::account($accountType), qty: 1, priceUnit: 100);

    AccountHelper::post($move);

    return AccountHelper::pay($move, 40);
}

it('lists a partly paid past due invoice on the overdue tab', function (): void {
    $invoice = partlyPaidPastDueDocument(MoveType::OUT_INVOICE, 'income');

    $page = Livewire::test(ListInvoices::class)->set('activeTableView', 'overdue');

    expect($page->instance()->getFilteredTableQuery()->whereKey($invoice->id)->exists())->toBeTrue();
});

it('counts a partly paid past due document as late on the journal card', function (MoveType $type, string $accountType): void {
    $move = partlyPaidPastDueDocument($type, $accountType);

    $widget = new JournalChartWidget;
    $widget->mount($move->journal);

    $late = $widget->getDashboardData()['stats']['late'];

    $expected = Move::query()
        ->where('journal_id', $move->journal_id)
        ->where('invoice_date_due', '<', today())
        ->where('state', $move->state)
        ->where('amount_residual', '>', 0);

    expect($late['value'])->toBe((clone $expected)->count())
        ->and((float) $late['amount'])->toBe((float) $expected->sum('amount_residual'));
})->with([
    'customer invoice' => [MoveType::OUT_INVOICE, 'income'],
    'vendor bill'      => [MoveType::IN_INVOICE, 'expense'],
]);
