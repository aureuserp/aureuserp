<?php

declare(strict_types=1);

namespace Webkul\Shifts\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OpenShiftRequest extends FormRequest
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
            'vault_id'      => ['required', 'integer'],
            'opening_float' => ['required', 'numeric', 'min:0'],
            'company_id'    => ['nullable', 'integer'],
            'notes'         => ['nullable', 'string', 'max:500'],
        ];
    }
}
