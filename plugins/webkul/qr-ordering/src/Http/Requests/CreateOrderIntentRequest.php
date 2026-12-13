<?php

namespace Webkul\QrOrdering\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateOrderIntentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'idempotency_key'               => [$this->routeIs('api.v1.public.qr.orders.quote') ? 'sometimes' : 'required', 'string', 'max:100'],
            'quote_fingerprint'             => ['sometimes', 'required', 'regex:/^[a-f0-9]{64}$/D'],
            'catalog_version'               => ['required', 'integer', 'min:1'],
            'order_type'                    => ['required', Rule::in(['takeaway', 'dine_in', 'delivery'])],
            'scheduled_at'                  => ['sometimes', 'required', 'date_format:Y-m-d\TH:i:sP'],
            'delivery_zone_id'              => ['required_if:order_type,delivery', 'prohibited_unless:order_type,delivery', 'integer', 'min:1'],
            'payment_method'                => ['required_if:order_type,takeaway,delivery', Rule::in(match ($this->input('order_type')) {
                'delivery' => ['cod'],
                default    => ['pay_at_counter', 'online'],
            })],
            'customer'                      => ['sometimes', 'nullable', 'array'],
            'customer.name'                 => ['required_if:order_type,delivery', 'nullable', 'string', 'max:255'],
            'customer.phone'                => ['required_if:order_type,delivery', 'required_if:customer.whatsapp_consent,true', 'nullable', 'string', 'max:50'],
            'customer.address'              => ['required_if:order_type,delivery', 'nullable', 'string', 'max:500'],
            'customer.whatsapp_consent'     => ['sometimes', 'boolean'],
            'notes'                         => ['sometimes', 'nullable', 'string', 'max:2000'],
            'items'                         => ['required', 'array', 'min:1', 'max:100'],
            'items.*.menu_item_id'          => ['required', 'integer'],
            'items.*.quantity'              => ['required', 'integer', 'min:1', 'max:100'],
            'items.*.modifier_option_ids'   => ['sometimes', 'array'],
            'items.*.modifier_option_ids.*' => ['integer', 'distinct'],
        ];
    }

    public function messages(): array
    {
        return [
            'payment_method.required_if' => 'Choose how the takeaway order will be paid.',
        ];
    }
}
