<?php

use Illuminate\Support\Facades\Event;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Enums\MoveType;
use Webkul\Account\Enums\PaymentState;
use Webkul\Invoice\Filament\Widgets\BillStatsWidget;
use Webkul\Invoice\Filament\Widgets\CustomerRevenueChart;
use Webkul\Invoice\Filament\Widgets\InvoiceStatsWidget;
use Webkul\Invoice\Filament\Widgets\InvoiceStatusChart;
use Webkul\Invoice\Filament\Widgets\RevenueOverTimeWidget;
use Webkul\Invoice\Filament\Widgets\SalespersonPerformanceChart;
use Webkul\Invoice\Models\Invoice;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../Helpers/AccountHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('accounts');

    AccountHelper::actingAsAdmin();

    foreach ([['2001-01-01', 100], ['2001-01-01', 50], ['2001-01-03', 25]] as [$date, $amount]) {
        AccountHelper::invoice(MoveType::OUT_INVOICE, overrides: [
            'state'               => MoveState::POSTED,
            'payment_state'       => PaymentState::PAID,
            'invoice_date'        => $date,
            'amount_total_signed' => $amount,
        ]);
    }
});

function invoiceDashboardWidget(string $widget): object
{
    $instance = new $widget;

    $instance->pageFilters = ['start_date' => '2001-01-01', 'end_date' => '2001-01-03'];

    return $instance;
}

it('builds the daily stat series without loading the invoices', function (bool $money, array $expected) {
    $retrieved = 0;

    Event::listen('eloquent.retrieved: '.Invoice::class, function () use (&$retrieved) {
        $retrieved++;
    });

    $series = (function () use ($money) {
        [$start, $end] = $this->periodRange();

        return $this->dailyBuckets($this->customerInvoices($start, $end), $money);
    })->call(invoiceDashboardWidget(InvoiceStatsWidget::class));

    expect($series)->toBe($expected)->and($retrieved)->toBe(0);
})->with([
    'amount' => [true, [150.0, 0.0, 25.0]],
    'count'  => [false, [2.0, 0.0, 1.0]],
]);

it('builds the revenue chart without loading the invoices', function () {
    $retrieved = 0;

    Event::listen('eloquent.retrieved: '.Invoice::class, function () use (&$retrieved) {
        $retrieved++;
    });

    $data = (fn () => $this->getData())->call(invoiceDashboardWidget(RevenueOverTimeWidget::class));

    expect($data['datasets'][0]['data'])->toEqual([150, 0, 25])->and($retrieved)->toBe(0);
});

it('ends the revenue chart on the selected end date', function () {
    $data = (fn () => $this->getData())->call(invoiceDashboardWidget(RevenueOverTimeWidget::class));

    expect($data['labels'])->toBe(['Jan 01', 'Jan 02', 'Jan 03']);
});

it('does not poll the server for new dashboard data', function (string $widget) {
    expect((fn () => $this->getPollingInterval())->call(new $widget))->toBeNull();
})->with([
    InvoiceStatsWidget::class,
    BillStatsWidget::class,
    RevenueOverTimeWidget::class,
    InvoiceStatusChart::class,
    CustomerRevenueChart::class,
    SalespersonPerformanceChart::class,
]);
