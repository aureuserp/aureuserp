<?php

declare(strict_types=1);

namespace Webkul\Shifts\Actions;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Webkul\Shifts\Models\Shift;
use Webkul\Shifts\Models\ShiftReconciliation;

class CloseShiftAction
{
    public function __construct(
        protected CalculateExpectedCashAction $calculateExpectedCashAction
    ) {}

    /**
     * Close a shift using blind cash counting (E11.4).
     *
     * @param array{
     *     cash_sales?: float,
     *     cash_returns?: float,
     *     card_sales?: float,
     *     other_sales?: float,
     *     gross_sales?: float,
     *     net_sales?: float,
     *     total_tax?: float,
     *     total_discounts?: float,
     *     total_orders?: int,
     *     voided_orders?: int,
     *     cash_denominations?: array<string, int>,
     *     variance_reason?: string|null,
     *     approved_by_user_id?: int|null
     * } $salesMetrics
     */
    public function execute(
        Shift $shift,
        float $actualCountedCash,
        int $closedByUserId,
        array $salesMetrics = []
    ): ShiftReconciliation {
        if (! $shift->isOpen()) {
            throw ValidationException::withMessages([
                'shift' => ['Cannot close a shift that is not OPEN.'],
            ]);
        }

        $cashSales = (float) ($salesMetrics['cash_sales'] ?? 0.0);
        $cashReturns = (float) ($salesMetrics['cash_returns'] ?? 0.0);

        $calculation = $this->calculateExpectedCashAction->execute($shift, $cashSales, $cashReturns);
        $expectedCash = $calculation['expected_cash'];
        $variance = round($actualCountedCash - $expectedCash, 4);

        return DB::transaction(function () use ($shift, $actualCountedCash, $expectedCash, $variance, $closedByUserId, $calculation, $salesMetrics): ShiftReconciliation {
            $shift->update([
                'status'             => 'CLOSED',
                'closed_at'          => now(),
                'closed_by_user_id'  => $closedByUserId,
            ]);

            return ShiftReconciliation::query()->create([
                'shift_id'                => $shift->id,
                'opening_float'           => $calculation['opening_float'],
                'cash_sales_total'        => $calculation['cash_sales'],
                'cash_returns_total'      => $calculation['cash_returns'],
                'cash_in_total'           => $calculation['cash_in'],
                'cash_out_total'          => $calculation['cash_out'],
                'expected_cash_in_drawer' => $expectedCash,
                'actual_counted_cash'     => $actualCountedCash,
                'cash_variance'           => $variance,
                'card_sales_total'        => (float) ($salesMetrics['card_sales'] ?? 0.0),
                'other_sales_total'       => (float) ($salesMetrics['other_sales'] ?? 0.0),
                'gross_sales_total'       => (float) ($salesMetrics['gross_sales'] ?? 0.0),
                'net_sales_total'         => (float) ($salesMetrics['net_sales'] ?? 0.0),
                'total_tax_collected'     => (float) ($salesMetrics['total_tax'] ?? 0.0),
                'total_discounts_given'   => (float) ($salesMetrics['total_discounts'] ?? 0.0),
                'total_orders_count'      => (int) ($salesMetrics['total_orders'] ?? 0),
                'voided_orders_count'     => (int) ($salesMetrics['voided_orders'] ?? 0),
                'cash_denominations'      => $salesMetrics['cash_denominations'] ?? null,
                'variance_reason'         => $salesMetrics['variance_reason'] ?? null,
                'approved_by_user_id'     => $salesMetrics['approved_by_user_id'] ?? null,
            ]);
        });
    }
}
