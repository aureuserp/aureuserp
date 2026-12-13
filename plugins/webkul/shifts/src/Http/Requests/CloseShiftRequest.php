<?php

declare(strict_types=1);

namespace Webkul\Shifts\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CloseShiftRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'actual_counted_cash' => ['required', 'numeric', 'min:0'],
            'cash_sales'          => ['nullable', 'numeric', 'min:0'],
            'cash_returns'        => ['nullable', 'numeric', 'min:0'],
            'card_sales'          => ['nullable', 'numeric', 'min:0'],
            'other_sales'         => ['nullable', 'numeric', 'min:0'],
            'gross_sales'         => ['nullable', 'numeric', 'min:0'],
            'net_sales'           => ['nullable', 'numeric', 'min:0'],
            'total_tax'           => ['nullable', 'numeric', 'min:0'],
            'total_discounts'     => ['nullable', 'numeric', 'min:0'],
            'total_orders'        => ['nullable', 'integer', 'min:0'],
            'voided_orders'       => ['nullable', 'integer', 'min:0'],
            'cash_denominations'  => ['nullable', 'array'],
            'variance_reason'     => ['nullable', 'string', 'max:500'],
            'approved_by_user_id' => ['nullable', 'integer'],
        ];
    }
}
