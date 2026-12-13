<?php

namespace Webkul\RestaurantReports\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ReportPeriodRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'from'           => ['sometimes', 'date'],
            'to'             => ['sometimes', 'date', 'after_or_equal:from'],
            'company_id'     => ['sometimes', 'nullable', 'integer', Rule::exists('companies', 'id')],
            'terminal_id'    => ['sometimes', 'nullable', 'integer', Rule::exists('restaurant_pos_terminals', 'id')],
            'user_id'        => ['sometimes', 'nullable', 'integer', Rule::exists('users', 'id')],
            'source_channel' => ['sometimes', 'nullable', Rule::in(['pos', 'call_center', 'online', 'delivery', 'qr', 'kiosk'])],
            'order_type_id'  => ['sometimes', 'nullable', 'integer', Rule::exists('restaurant_pos_order_types', 'id')],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            $from = Carbon::parse($this->input('from', now()->subDays(29)));
            $to = Carbon::parse($this->input('to', now()));
            if ($from->diffInDays($to, true) > 366) {
                $validator->errors()->add('to', __('restaurant-reports::reports.validation.period'));
            }

            $companyId = $this->integer('company_id');
            $user = $this->user();

            if ($companyId > 0 && $user !== null && ! $user->is_default) {
                $canAccessCompany = $user->allowedCompanies()->whereKey($companyId)->exists()
                    || (int) $user->default_company_id === $companyId;

                if (! $canAccessCompany) {
                    $validator->errors()->add('company_id', __('restaurant-reports::reports.validation.company'));
                }
            }
        }];
    }
}
