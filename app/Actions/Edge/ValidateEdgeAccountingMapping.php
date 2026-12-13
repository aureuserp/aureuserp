<?php

namespace App\Actions\Edge;

use Illuminate\Validation\ValidationException;
use Webkul\Account\Enums\AccountType;
use Webkul\Account\Enums\PaymentType;
use Webkul\Account\Models\PaymentMethodLine;
use Webkul\Account\Models\Tax;
use Webkul\Accounting\Models\Journal;
use Webkul\Partner\Models\Partner;

class ValidateEdgeAccountingMapping
{
    public function execute(?int $companyId, array $mapping): array
    {
        if (! filter_var($mapping['enabled'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            return [...$mapping, 'enabled' => false];
        }

        if ($companyId === null) {
            $this->invalid('enabled', 'edge_accounting_company_required');
        }

        if (! Journal::query()->where('company_id', $companyId)->where('type', 'sale')
            ->whereKey($mapping['sales_journal_id'] ?? null)->exists()) {
            $this->invalid('sales_journal_id', 'edge_accounting_invalid_sales_journal');
        }

        if (! Partner::query()->where(fn ($query) => $query->whereNull('company_id')->orWhere('company_id', $companyId))
            ->whereKey($mapping['partner_id'] ?? null)->exists()) {
            $this->invalid('partner_id', 'edge_accounting_invalid_partner');
        }

        $methods = array_filter($mapping['payment_method_line_ids'] ?? []);
        if ($methods === []) {
            $this->invalid('payment_method_line_ids', 'edge_accounting_invalid_payment_method');
        }
        $refundMethods = array_filter($mapping['refund_method_line_ids'] ?? []);
        $this->validateMethods($companyId, $methods, PaymentType::RECEIVE, 'payment_method_line_ids');
        $this->validateMethods($companyId, $refundMethods, PaymentType::SEND, 'refund_method_line_ids');

        $remittanceJournalId = $mapping['delivery_remittance_journal_id'] ?? null;
        if ($remittanceJournalId !== null && (! isset($methods['CASH'], $methods['COD'])
            || ! Journal::query()->where('company_id', $companyId)->where('type', 'general')->whereKey($remittanceJournalId)->exists())) {
            $this->invalid('delivery_remittance_journal_id', 'edge_accounting_invalid_remittance');
        }

        if ($remittanceJournalId !== null) {
            $cash = PaymentMethodLine::query()->with('paymentAccount')->find($methods['CASH']);
            $cod = PaymentMethodLine::query()->with('paymentAccount')->find($methods['COD']);
            if ($cash?->paymentAccount?->account_type !== AccountType::ASSET_CASH
                || $cod?->paymentAccount?->account_type !== AccountType::ASSET_CURRENT) {
                $this->invalid('delivery_remittance_journal_id', 'edge_accounting_invalid_remittance');
            }
        }

        $taxes = array_filter($mapping['tax_ids'] ?? []);
        $taxModels = Tax::query()
            ->where(fn ($query) => $query->whereNull('company_id')->orWhere('company_id', $companyId))
            ->where('is_active', true)->whereKey(array_values($taxes))->get()->keyBy('id');

        foreach ($taxes as $rate => $id) {
            if (! is_numeric($rate) || (float) $rate < 0 || $taxModels->get($id) === null) {
                $this->invalid('tax_ids', 'edge_accounting_invalid_tax');
            }
        }

        $configuredCenters = $mapping['cost_center_keys'] ?? [];
        if (! is_array($configuredCenters) || count($configuredCenters) > 50) {
            $this->invalid('cost_center_keys', 'edge_accounting_invalid_cost_center');
        }
        $centers = [];
        foreach ($configuredCenters as $channel => $key) {
            $channel = strtolower(trim((string) $channel));
            $key = is_scalar($key) ? trim((string) $key) : '';
            if (! preg_match('/^(?:\*|[a-z][a-z0-9_-]{0,39})$/D', $channel)
                || ! preg_match('/^[1-9][0-9]{0,17}(?:,[1-9][0-9]{0,17}){0,4}$/D', $key)
                || isset($centers[$channel])) {
                $this->invalid('cost_center_keys', 'edge_accounting_invalid_cost_center');
            }
            $centers[$channel] = $key;
        }

        return [
            'enabled'                        => true,
            'delivery_remittance_journal_id' => $remittanceJournalId,
            'partner_id'                     => (int) $mapping['partner_id'],
            'sales_journal_id'               => (int) $mapping['sales_journal_id'],
            'payment_method_line_ids'        => $methods,
            'tax_ids'                        => $taxes,
            'refund_method_line_ids'         => $refundMethods,
            'cost_center_keys'               => $centers,
        ];
    }

    private function validateMethods(int $companyId, array $methods, PaymentType $direction, string $field): void
    {
        $methodLines = PaymentMethodLine::query()->with(['journal', 'paymentMethod'])
            ->whereKey(array_values($methods))->get()->keyBy('id');

        foreach ($methods as $method => $id) {
            $line = $methodLines->get($id);
            if (! in_array($method, ['CASH', 'CARD', 'WALLET', 'ONLINE', 'COD'], true) || $line === null
                || (int) $line->journal?->company_id !== $companyId
                || $line->payment_account_id === null || $line->payment_type !== $direction) {
                $this->invalid($field, 'edge_accounting_invalid_payment_method');
            }
        }
    }

    private function invalid(string $field, string $message): never
    {
        $translation = $field === 'cost_center_keys'
            ? 'restaurant-pos::filament.edge_cost_centers.invalid'
            : 'admin.plugins.restaurant_pos.'.$message;

        throw ValidationException::withMessages([
            "erp_accounting.{$field}" => __($translation),
        ]);
    }
}
