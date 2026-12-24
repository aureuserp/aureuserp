<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Enums\MoveType;
use Webkul\Account\Enums\PaymentState;
use Webkul\Account\Models\Journal;
use Webkul\Account\Models\Move;
use Webkul\Accounting\Filament\Widgets\JournalChartWidget;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../accounts/tests/Helpers/AccountHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('accounting');

    DB::table('plugins')->whereIn('name', ['accounts', 'accounting'])->update([
        'is_installed' => true,
        'is_active'    => true,
        'updated_at'   => now(),
    ]);

    Package::$plugins = Plugin::all()->keyBy('name');

    AccountHelper::actingAsAdmin();
});

function journalChartGraph(Journal $journal): array
{
    $widget = new JournalChartWidget;

    $widget->mount($journal);

    return (fn () => $this->getChartData())->call($widget);
}

function emptyDashboardJournal(Journal $journal): Journal
{
    return tap($journal->replicate()->fill(['code' => 'CHRT']))->save();
}

it('sums the unpaid residual per due date without loading every invoice', function () {
    $journal = emptyDashboardJournal(AccountHelper::saleJournal());

    foreach ([100, 50, 25] as $residual) {
        AccountHelper::invoice(MoveType::OUT_INVOICE, journal: $journal, overrides: [
            'state'            => MoveState::POSTED,
            'payment_state'    => PaymentState::NOT_PAID,
            'invoice_date_due' => now()->subMonth()->toDateString(),
            'amount_residual'  => $residual,
        ]);
    }

    $retrieved = 0;

    Event::listen('eloquent.retrieved: '.Move::class, function () use (&$retrieved) {
        $retrieved++;
    });

    $graph = journalChartGraph($journal);

    expect($graph['datasets'][0]['data'][0])->toEqual(175)->and($retrieved)->toBe(1);
});

it('keeps a running balance per day without loading every entry', function () {
    $journal = emptyDashboardJournal(AccountHelper::bankJournal());

    foreach ([[1, 100], [1, 50], [0, 25]] as [$daysAgo, $amount]) {
        AccountHelper::journalEntry(overrides: [
            'state'        => MoveState::POSTED,
            'date'         => now()->subDays($daysAgo)->toDateString(),
            'amount_total' => $amount,
        ])->forceFill(['journal_id' => $journal->id])->saveQuietly();
    }

    $retrieved = 0;

    Event::listen('eloquent.retrieved: '.Move::class, function () use (&$retrieved) {
        $retrieved++;
    });

    $graph = journalChartGraph($journal);

    expect($graph['datasets'][0]['data'])->toEqual([150, 175])->and($retrieved)->toBe(2);
});
