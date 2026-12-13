<?php

namespace App\Http\Requests\Edge;

use Illuminate\Foundation\Http\FormRequest;

class PairEdgeDeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'pairing_token'       => ['required', 'string', 'max:64'],
            'device'              => ['nullable', 'array'],
            'device.fingerprint'  => ['nullable', 'string', 'max:255'],
            'device.hostname'     => ['nullable', 'string', 'max:255'],
            'device.edge_version' => ['nullable', 'string', 'max:32'],
        ];
    }
}
