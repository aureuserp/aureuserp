<?php

declare(strict_types=1);

namespace Webkul\Shifts\Actions;

use Webkul\Shifts\Models\Shift;

class CalculateExpectedCashAction
{
    /**
     * Calculate expected cash in drawer based on opening float, movements, and net cash sales.
     *
     * @return array{
     *     opening_float: float,
     *     cash_sales: float,
     *     cash_returns: float,
     *     cash_in: float,
     *     cash_out: float,
     *     expected_cash: float
     * }
     */
    public function execute(Shift $shift, float $cashSales = 0.0, float $cashReturns = 0.0): array
    {
        $openingFloat = (float) $shift->opening_float;

        $cashIn = (float) $shift->movements()
            ->whereIn('type', ['PAY_IN', 'CASH_IN', 'FLOAT_ADJUSTMENT', 'DELIVERY_CASH_IN'])
            ->sum('amount');

        $cashOut = (float) $shift->movements()
            ->whereIn('type', ['PAY_OUT', 'SAFE_DROP', 'CASH_OUT', 'PAYOUT'])
            ->sum('amount');

        $expectedCash = round($openingFloat + $cashSales - $cashReturns + $cashIn - $cashOut, 4);

        return [
            'opening_float' => $openingFloat,
            'cash_sales'    => $cashSales,
            'cash_returns'  => $cashReturns,
            'cash_in'       => $cashIn,
            'cash_out'      => $cashOut,
            'expected_cash' => $expectedCash,
        ];
    }
}
