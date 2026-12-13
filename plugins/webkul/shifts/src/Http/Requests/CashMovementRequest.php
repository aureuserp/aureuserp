<?php

declare(strict_types=1);

namespace Webkul\Shifts\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CashMovementRequest extends FormRequest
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
            'type'             => ['required', 'string', 'in:PAY_IN,PAY_OUT,SAFE_DROP,DRIVER_SETTLE'],
            'amount'           => ['required', 'numeric', 'min:0.01'],
            'reason_category'  => ['nullable', 'string', 'max:100'],
            'description'      => ['nullable', 'string', 'max:500'],
            'authorized_by_id' => ['nullable', 'integer'],
        ];
    }
}
