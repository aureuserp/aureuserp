<?php

namespace App\Http\Requests\Edge;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class PullEdgeConfigurationRequest extends FormRequest
{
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
            'config_version'             => ['nullable', 'string', 'max:64'],
            'config_checksum'            => ['nullable', 'string', 'size:64'],
            'config_applied_at'          => ['nullable', 'date'],
            'pending_sync_count'         => ['nullable', 'integer', 'min:0'],
            'latency_ms'                 => ['nullable', 'integer', 'min:0', 'max:600000'],
            'last_sync_error'            => ['nullable', 'string', 'max:4000'],
            'pre_order_enabled'          => ['nullable', 'boolean'],
            'pre_order_revision'         => ['nullable', 'integer', 'min:1', 'max:9007199254740991'],
            'pre_order_disabled_message' => ['nullable', 'string', 'max:500'],
        ];
    }
}
