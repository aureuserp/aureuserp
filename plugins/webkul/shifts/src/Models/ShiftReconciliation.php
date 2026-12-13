<?php

declare(strict_types=1);

namespace Webkul\Shifts\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Security\Models\User;

class ShiftReconciliation extends Model
{
    protected $table = 'shift_reconciliations';

    protected $fillable = [
        'shift_id',
        'opening_float',
        'cash_sales_total',
        'cash_returns_total',
        'cash_in_total',
        'cash_out_total',
        'expected_cash_in_drawer',
        'actual_counted_cash',
        'cash_variance',
        'card_sales_total',
        'other_sales_total',
        'gross_sales_total',
        'net_sales_total',
        'total_tax_collected',
        'total_discounts_given',
        'total_orders_count',
        'voided_orders_count',
        'cash_denominations',
        'variance_reason',
        'approved_by_user_id',
    ];

    protected function casts(): array
    {
        return [
            'opening_float'           => 'decimal:4',
            'cash_sales_total'        => 'decimal:4',
            'cash_returns_total'      => 'decimal:4',
            'cash_in_total'           => 'decimal:4',
            'cash_out_total'          => 'decimal:4',
            'expected_cash_in_drawer' => 'decimal:4',
            'actual_counted_cash'     => 'decimal:4',
            'cash_variance'           => 'decimal:4',
            'card_sales_total'        => 'decimal:4',
            'other_sales_total'       => 'decimal:4',
            'gross_sales_total'       => 'decimal:4',
            'net_sales_total'         => 'decimal:4',
            'total_tax_collected'     => 'decimal:4',
            'total_discounts_given'   => 'decimal:4',
            'total_orders_count'      => 'integer',
            'voided_orders_count'     => 'integer',
            'cash_denominations'      => 'array',
        ];
    }

    public function reviewDetails(): ?array
    {
        $details = is_string($this->variance_reason) ? json_decode($this->variance_reason, true) : null;

        return is_array($details) && isset($details['review_note'], $details['reviewed_at']) ? $details : null;
    }

    public function edgeDiscrepancy(): ?array
    {
        $reason = is_string($this->variance_reason) ? json_decode($this->variance_reason, true) : null;

        return is_array($reason) && ($reason['reason'] ?? null) === 'edge_cloud_expected_cash_mismatch'
            ? $reason
            : null;
    }

    public function requiresReview(): bool
    {
        return $this->approved_by_user_id === null
            && ($this->edgeDiscrepancy() !== null || abs((float) $this->cash_variance) >= 0.01);
    }

    public function shift(): BelongsTo
    {
        return $this->belongsTo(Shift::class);
    }

    public function approvedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }
}
