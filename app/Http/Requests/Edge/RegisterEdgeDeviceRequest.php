<?php

namespace App\Http\Requests\Edge;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegisterEdgeDeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_id'                                                => ['nullable', 'integer', 'exists:companies,id'],
            'name'                                                      => ['required', 'string', 'max:255'],
            'type'                                                      => ['required', Rule::in(['pos', 'kds', 'waiter', 'server', 'integration'])],
            'abilities'                                                 => ['required', 'array', 'min:1', 'max:20'],
            'abilities.*'                                               => ['required', 'string', 'distinct', Rule::in(EdgeDeviceAbilities::all())],
            'expires_at'                                                => ['nullable', 'date', 'after:now'],
            'metadata'                                                  => ['nullable', 'array', 'max:25'],
            'metadata.maintenance_printer_equipment_ids'                => ['prohibited'],
            'metadata.maintenance_printer_request_ids'                  => ['prohibited'],
            'metadata.maintenance_equipment_id'                         => ['prohibited'],
            'metadata.maintenance_terminal_id'                          => ['prohibited'],
            'metadata.maintenance_outage_key'                           => ['prohibited'],
            'metadata.maintenance_request_id'                           => ['prohibited'],
            'metadata.maintenance_recovery_recorded_at'                 => ['prohibited'],
            'metadata.erp_accounting'                                   => ['sometimes', 'array:enabled,partner_id,sales_journal_id,tax_ids,payment_method_line_ids,refund_method_line_ids,delivery_remittance_journal_id,cost_center_keys'],
            'metadata.erp_accounting.enabled'                           => ['required_with:metadata.erp_accounting', 'boolean'],
            'metadata.erp_accounting.partner_id'                        => ['required_if:metadata.erp_accounting.enabled,true', 'integer', 'exists:partners_partners,id'],
            'metadata.erp_accounting.sales_journal_id'                  => ['required_if:metadata.erp_accounting.enabled,true', 'integer', 'exists:accounts_journals,id'],
            'metadata.erp_accounting.payment_method_line_ids'           => ['required_if:metadata.erp_accounting.enabled,true', 'array:CASH,CARD,WALLET,ONLINE,COD'],
            'metadata.erp_accounting.payment_method_line_ids.*'         => ['required', 'integer', 'exists:accounts_payment_method_lines,id'],
            'metadata.erp_accounting.refund_method_line_ids'            => ['sometimes', 'array:CASH,CARD,WALLET,ONLINE,COD'],
            'metadata.erp_accounting.refund_method_line_ids.*'          => ['required', 'integer'],
            'metadata.erp_accounting.delivery_remittance_journal_id'    => ['sometimes', 'nullable', 'integer'],
            'metadata.erp_accounting.tax_ids'                           => ['sometimes', 'array'],
            'metadata.erp_accounting.tax_ids.*'                         => ['required', 'integer', 'exists:accounts_taxes,id'],
            'metadata.erp_accounting.cost_center_keys'                  => ['sometimes', 'array', 'max:50'],
            'metadata.erp_accounting.cost_center_keys.*'                => ['required', 'string', 'max:94'],
        ];
    }
}
