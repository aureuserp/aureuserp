<?php

namespace App\Http\Requests\Edge;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEdgeAccountingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'erp_accounting'                                => ['required', 'array:enabled,partner_id,sales_journal_id,tax_ids,payment_method_line_ids,refund_method_line_ids,delivery_remittance_journal_id,cost_center_keys'],
            'erp_accounting.enabled'                        => ['required', 'boolean'],
            'erp_accounting.partner_id'                     => ['required_if:erp_accounting.enabled,true', 'integer'],
            'erp_accounting.sales_journal_id'               => ['required_if:erp_accounting.enabled,true', 'integer'],
            'erp_accounting.payment_method_line_ids'        => ['required_if:erp_accounting.enabled,true', 'array:CASH,CARD,WALLET,ONLINE,COD'],
            'erp_accounting.payment_method_line_ids.*'      => ['required', 'integer'],
            'erp_accounting.refund_method_line_ids'         => ['sometimes', 'array:CASH,CARD,WALLET,ONLINE,COD'],
            'erp_accounting.refund_method_line_ids.*'       => ['required', 'integer'],
            'erp_accounting.delivery_remittance_journal_id' => ['sometimes', 'nullable', 'integer'],
            'erp_accounting.tax_ids'                        => ['sometimes', 'array', 'max:100'],
            'erp_accounting.tax_ids.*'                      => ['required', 'integer'],
            'erp_accounting.cost_center_keys'               => ['sometimes', 'array', 'max:50'],
            'erp_accounting.cost_center_keys.*'             => ['required', 'string', 'max:94'],
        ];
    }
}
