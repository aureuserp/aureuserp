<?php

declare(strict_types=1);

namespace Webkul\Shifts\Actions;

use Illuminate\Validation\ValidationException;
use Webkul\Shifts\Models\Shift;

class GenerateZReportAction
{
    /**
     * Generate an immutable Z-Report for a closed shift.
     * Re-requesting this returns the existing stored state without recalculating (E11.6).
     *
     * @return array<string, mixed>
     */
    public function execute(Shift $shift): array
    {
        if (! $shift->isClosed()) {
            throw ValidationException::withMessages([
                'shift' => ['Cannot generate Z-Report for a shift that is not CLOSED.'],
            ]);
        }

        $reconciliation = $shift->reconciliation;
        if (! $reconciliation) {
            throw ValidationException::withMessages([
                'shift' => ['Shift reconciliation record not found.'],
            ]);
        }

        $discrepancy = $reconciliation->edgeDiscrepancy();
        $review = $reconciliation->reviewDetails();

        return [
            'report_type'  => 'Z_REPORT',
            'shift'        => [
                'id'           => $shift->id,
                'public_id'    => $shift->public_id,
                'shift_number' => $shift->shift_number,
                'status'       => $shift->status,
                'opened_at'    => $shift->opened_at?->toIso8601String(),
                'closed_at'    => $shift->closed_at?->toIso8601String(),
                'cashier_id'   => $shift->user_id,
                'closed_by_id' => $shift->closed_by_user_id,
                'vault_id'     => $shift->vault_id,
            ],
            'cash_summary' => [
                'opening_float'           => (float) $reconciliation->opening_float,
                'cash_sales'              => (float) $reconciliation->cash_sales_total,
                'cash_returns'            => (float) $reconciliation->cash_returns_total,
                'cash_in'                 => (float) $reconciliation->cash_in_total,
                'cash_out'                => (float) $reconciliation->cash_out_total,
                'expected_cash_in_drawer' => (float) $reconciliation->expected_cash_in_drawer,
                'actual_counted_cash'     => (float) $reconciliation->actual_counted_cash,
                'cash_variance'           => (float) $reconciliation->cash_variance,
                'variance_reason'         => $discrepancy['reason'] ?? $review['previous_note'] ?? ($review === null ? $reconciliation->variance_reason : null),
                'edge_expected_cash'      => $discrepancy['edge_expected_cash'] ?? null,
                'requires_review'         => $reconciliation->requiresReview(),
            ],
            'sales_summary' => [
                'card_sales'      => (float) $reconciliation->card_sales_total,
                'other_sales'     => (float) $reconciliation->other_sales_total,
                'gross_sales'     => (float) $reconciliation->gross_sales_total,
                'net_sales'       => (float) $reconciliation->net_sales_total,
                'total_tax'       => (float) $reconciliation->total_tax_collected,
                'total_discounts' => (float) $reconciliation->total_discounts_given,
                'total_orders'    => $reconciliation->total_orders_count,
                'voided_orders'   => $reconciliation->voided_orders_count,
            ],
            'review' => [
                'approved_by_user_id' => $reconciliation->approved_by_user_id,
                'note'                => $review['review_note'] ?? null,
                'reviewed_at'         => $review['reviewed_at'] ?? null,
            ],
            'denominations' => $reconciliation->cash_denominations,
            'is_immutable'  => true,
            'generated_at'  => now()->toIso8601String(),
        ];
    }
}
