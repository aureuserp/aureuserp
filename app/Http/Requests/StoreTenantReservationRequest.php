<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTenantReservationRequest extends FormRequest
{
    protected $errorBag = 'reservation';

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'company_id'  => ['required', 'integer', 'min:1'],
            'request_id'  => ['required', 'uuid'],
            'guest_name'  => ['required', 'string', 'max:255'],
            'guest_phone' => ['required', 'string', 'max:50'],
            'party_size'  => ['required', 'integer', 'between:1,1000'],
            'starts_at'   => ['required', 'date_format:Y-m-d\TH:i'],
            'notes'       => ['nullable', 'string', 'max:500'],
        ];
    }

    public function attributes(): array
    {
        return [
            'company_id'  => __('tenant-site.reservation.branch'),
            'guest_name'  => __('tenant-site.reservation.name'),
            'guest_phone' => __('tenant-site.reservation.phone'),
            'party_size'  => __('tenant-site.reservation.guests'),
            'starts_at'   => __('tenant-site.reservation.time'),
            'notes'       => __('tenant-site.reservation.notes'),
        ];
    }
}
