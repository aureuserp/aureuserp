<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TerminalWorkQueueRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        $terminal = $this->route('terminal');

        if (! $user || ! $terminal || ! $terminal->is_active) {
            return false;
        }

        if ($user->is_default || $user->can('view_all_restaurant_pos_orders')) {
            return true;
        }

        return ! $terminal->requires_user_assignment
            || $terminal->users()->whereKey($user->getKey())->exists();
    }

    public function rules(): array
    {
        return [
            'status'         => ['sometimes', 'nullable', 'string', 'max:50'],
            'source_channel' => ['sometimes', 'nullable', Rule::in(['pos', 'call_center', 'online', 'delivery', 'qr', 'kiosk'])],
            'order_type'     => ['sometimes', 'nullable', 'string', 'max:50'],
            'per_page'       => ['sometimes', 'integer', 'min:1', 'max:100'],
        ];
    }
}
