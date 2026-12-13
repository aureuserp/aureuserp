<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Http\Requests;

use App\Models\EdgeDevice;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Webkul\RestaurantPos\Models\Profile;
use Webkul\RestaurantPos\Models\Terminal;

class SaveTerminalRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        $permission = $this->isMethod('post')
            ? 'create_restaurant_pos_terminal'
            : 'update_restaurant_pos_terminal';

        return (bool) ($user?->is_default || $user?->can($permission));
    }

    public function rules(): array
    {
        /** @var Terminal|null $terminal */
        $terminal = $this->route('terminal');

        return [
            'company_id'                            => ['required', 'integer', Rule::exists('companies', 'id')],
            'profile_id'                            => ['nullable', 'integer', Rule::exists('restaurant_pos_profiles', 'id')],
            'edge_device_id'                        => ['nullable', 'integer', Rule::exists('edge_devices', 'id')],
            'code'                                  => ['required', 'string', 'max:50', Rule::unique('restaurant_pos_terminals', 'code')->where('company_id', $this->integer('company_id'))->ignore($terminal?->getKey())],
            'name'                                  => ['required', 'string', 'max:255'],
            'order_type_codes'                      => ['required', 'array', 'min:1'],
            'order_type_codes.*'                    => ['required', 'string', 'distinct', 'max:50'],
            'source_channels'                       => ['required', 'array', 'min:1'],
            'source_channels.*'                     => ['required', 'string', 'distinct', Rule::in(['*', 'pos', 'call_center', 'online', 'delivery', 'qr', 'kiosk'])],
            'requires_user_assignment'              => ['sometimes', 'boolean'],
            'is_active'                             => ['sometimes', 'boolean'],
            'settings'                              => ['nullable', 'array'],
            'user_ids'                              => ['sometimes', 'array'],
            'user_ids.*'                            => ['required', 'integer', 'distinct', Rule::exists('users', 'id')],
            'user_assignments'                      => ['sometimes', 'array'],
            'user_assignments.*.user_id'            => ['required', 'integer', 'distinct', Rule::exists('users', 'id')],
            'user_assignments.*.order_type_codes'   => ['nullable', 'array', 'min:1'],
            'user_assignments.*.order_type_codes.*' => ['required', 'string', 'distinct', 'max:50'],
            'user_assignments.*.source_channels'    => ['nullable', 'array', 'min:1'],
            'user_assignments.*.source_channels.*'  => ['required', 'string', 'distinct', Rule::in(['*', 'pos', 'call_center', 'online', 'delivery', 'qr', 'kiosk'])],
            'user_assignments.*.can_view_all'       => ['sometimes', 'boolean'],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            $companyId = $this->integer('company_id');

            if ($this->filled('profile_id') && ! Profile::query()
                ->whereKey($this->integer('profile_id'))
                ->where('company_id', $companyId)
                ->exists()) {
                $validator->errors()->add('profile_id', 'The POS profile must belong to the selected branch.');
            }

            if ($this->filled('edge_device_id') && ! EdgeDevice::query()
                ->whereKey($this->integer('edge_device_id'))
                ->where('company_id', $companyId)
                ->exists()) {
                $validator->errors()->add('edge_device_id', 'The Edge server must belong to the selected branch.');
            }
        }];
    }
}
