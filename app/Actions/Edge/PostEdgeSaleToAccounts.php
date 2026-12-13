<?php

namespace App\Actions\Edge;

use UnexpectedValueException;
use Webkul\Account\Enums\DisplayType;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Enums\MoveType;
use Webkul\Account\Enums\PaymentType;
use Webkul\Account\Facades\Account as AccountFacade;
use Webkul\Account\Models\Invoice;
use Webkul\Account\Models\Move;
use Webkul\Account\Models\Payment;
use Webkul\Account\Models\PaymentMethodLine;
use Webkul\Account\Models\PaymentRegister;
use Webkul\Account\Models\Tax;
use Webkul\Accounting\Models\Journal;
use Webkul\Partner\Models\Partner;

class PostEdgeSaleToAccounts
{
    public function execute(
        string $eventType,
        array $payload,
        string $reference,
        string $businessDate,
        int $companyId,
        int $currencyId,
        array $settings,
    ): void {
        $invoice = Invoice::query()->where('company_id', $companyId)
            ->where('reference', $reference)->lockForUpdate()->first();

        if ($invoice !== null && $invoice->invoice_origin !== 'Edge ERP') {
            throw new UnexpectedValueException('The Edge sale already has a legacy accounting entry.');
        }

        if ($eventType === 'sale_order.refunded') {
            if ($invoice !== null) {
                $this->refundInvoice($invoice, $payload, $businessDate, $settings);
            }

            return;
        }

        $total = round((float) ($payload['total'] ?? $payload['grand_total'] ?? 0), 4);
        if ($invoice === null && $eventType !== 'sale_order.created') {
            throw new UnexpectedValueException('The Edge payment has no ERP invoice.');
        }

        if ($invoice === null && $total <= 0) {
            return;
        }

        $invoice ??= $this->createInvoice($payload, $reference, $businessDate, $companyId, $currencyId, $settings);
        $this->registerCaptures($invoice, $payload, $businessDate, $settings);
    }

    private function createInvoice(
        array $payload,
        string $reference,
        string $date,
        int $companyId,
        int $currencyId,
        array $settings,
    ): Invoice {
        $journal = Journal::query()->where('company_id', $companyId)
            ->where('type', 'sale')->findOrFail($settings['sales_journal_id'] ?? null);
        $partner = Partner::query()
            ->where(fn ($query) => $query->whereNull('company_id')->orWhere('company_id', $companyId))
            ->findOrFail($settings['partner_id'] ?? null);
        $invoice = Invoice::query()->create([
            'company_id'     => $companyId,
            'journal_id'     => $journal->getKey(),
            'currency_id'    => $currencyId,
            'partner_id'     => $partner->getKey(),
            'reference'      => $reference,
            'invoice_origin' => 'Edge ERP',
            'move_type'      => MoveType::OUT_INVOICE,
            'state'          => MoveState::DRAFT,
            'date'           => $date,
            'invoice_date'   => $date,
        ]);

        $lineSubtotal = collect($payload['items'] ?? [])->sum('total_price');
        $discount = (float) ($payload['discount_amount'] ?? 0);
        $multiplier = $lineSubtotal > 0 ? ($lineSubtotal - $discount) / $lineSubtotal : 1;
        $channel = strtolower(trim((string) ($payload['source_channel'] ?? $payload['channel'] ?? 'pos')));
        $center = $settings['cost_center_keys'][$channel] ?? $settings['cost_center_keys']['*'] ?? null;

        foreach ($payload['items'] ?? [] as $item) {
            $taxRate = (float) ($item['tax_percentage'] ?? 0);
            $taxId = $settings['tax_ids'][(string) $taxRate] ?? null;
            if ($taxRate > 0 && ! $taxId) {
                throw new UnexpectedValueException('An Edge sale tax is missing its ERP mapping.');
            }

            if ($taxId !== null) {
                Tax::query()->where(fn ($query) => $query->whereNull('company_id')->orWhere('company_id', $companyId))
                    ->findOrFail($taxId);
            }

            $line = $invoice->invoiceLines()->create([
                'name'                  => $item['item_name_ar'] ?? $item['item_name_en'] ?? 'POS item',
                'product_id'            => $item['item_id'],
                'quantity'              => $item['quantity'],
                'price_unit'            => round((float) $item['unit_price'] * $multiplier, 4),
                'display_type'          => DisplayType::PRODUCT,
                'analytic_distribution' => $center === null ? null : [(string) $center => 100],
            ]);
            $line->taxes()->sync($taxId ? [$taxId] : []);
        }

        $invoice = AccountFacade::computeAccountMove($invoice);
        $expected = (float) ($payload['total'] ?? $payload['grand_total'] ?? 0);
        if (! $invoice->currency->isZero((float) $invoice->amount_total - $expected)) {
            throw new UnexpectedValueException('The ERP invoice total differs from the Edge sale snapshot.');
        }

        return AccountFacade::confirmMove($invoice);
    }

    private function refundInvoice(Invoice $invoice, array $payload, string $date, array $settings): void
    {
        $reference = 'REFUND-'.$invoice->reference;
        if (Move::query()->where('company_id', $invoice->company_id)
            ->where('reference', $reference)->where('reversed_entry_id', $invoice->id)->exists()) {
            return;
        }

        $collected = (float) $invoice->amount_total - (float) $invoice->amount_residual;
        $refunds = array_values($payload['refunded_payments'] ?? []);

        if (! $invoice->currency->isZero($collected - collect($refunds)->sum('amount'))) {
            throw new UnexpectedValueException('The Edge refund differs from the amount collected in ERP.');
        }

        $creditNote = AccountFacade::reverseMoves([$invoice], [[
            'reference'    => $reference,
            'date'         => $date,
            'invoice_date' => $date,
        ]], cancel: false)->sole();
        $creditNote = AccountFacade::confirmMove($creditNote);

        foreach ($refunds as $index => $refund) {
            $method = ($refund['custody'] ?? null) === 'DRIVER' ? 'COD' : strtoupper((string) ($refund['method'] ?? ''));
            $amount = (float) ($refund['amount'] ?? 0);
            $capture = Payment::query()->where('company_id', $invoice->company_id)
                ->where('memo', $this->captureReference($invoice, $index))->first();

            if ($capture === null || ! $invoice->currency->isZero((float) $capture->amount - $amount)
                || (int) $capture->payment_method_line_id !== (int) ($settings['payment_method_line_ids'][$method] ?? null)) {
                throw new UnexpectedValueException('The Edge refund does not match its original capture.');
            }

            $this->registerPayment(
                $creditNote, $amount, $date,
                'EDGE-REFUND-'.hash('sha256', $invoice->reference.':'.$index),
                $settings['refund_method_line_ids'][$method] ?? null, PaymentType::SEND,
            );
        }

        if (! $invoice->currency->isZero((float) $creditNote->refresh()->amount_residual)) {
            throw new UnexpectedValueException('The Edge credit note was not fully reconciled.');
        }
    }

    private function captureReference(Invoice $invoice, int $index): string
    {
        return 'EDGE-'.hash('sha256', $invoice->reference.':'.$index);
    }

    private function registerCaptures(Invoice $invoice, array $payload, string $date, array $settings): void
    {
        $captures = $payload['payments'] ?? [];
        if ($captures === [] && (float) ($payload['paid_amount'] ?? 0) > 0) {
            if (empty($payload['payment_method'])) {
                throw new UnexpectedValueException('The Edge capture is missing its payment method.');
            }

            $captures = [['method' => $payload['payment_method'], 'amount' => $payload['paid_amount']]];
        }

        foreach (array_values($captures) as $index => $capture) {
            $amount = (float) ($capture['amount'] ?? 0);
            $method = ($capture['custody'] ?? null) === 'DRIVER' && isset($settings['payment_method_line_ids']['COD'])
                ? 'COD'
                : strtoupper((string) ($capture['method'] ?? ''));
            $memo = $this->captureReference($invoice, $index);

            $payment = Payment::query()->where('company_id', $invoice->company_id)->where('memo', $memo)->first();
            $methodLineId = $settings['payment_method_line_ids'][$method] ?? null;
            if ($payment !== null) {
                if (! $invoice->currency->isZero((float) $payment->amount - $amount)
                    || (int) $payment->payment_method_line_id !== (int) $methodLineId) {
                    throw new UnexpectedValueException('The Edge capture differs from its existing ERP payment.');
                }

                continue;
            }

            $this->registerPayment($invoice, $amount, $date, $memo, $methodLineId, PaymentType::RECEIVE);
        }
    }

    private function registerPayment(Move $move, float $amount, string $date, string $memo, int|string|null $methodLineId, PaymentType $direction): void
    {
        $methodLine = PaymentMethodLine::query()->with(['journal', 'paymentMethod'])->findOrFail($methodLineId);
        if (! $methodLine->journal || (int) $methodLine->journal->company_id !== (int) $move->company_id
            || $methodLine->payment_account_id === null || $methodLine->payment_type !== $direction) {
            throw new UnexpectedValueException('The Edge payment method has no valid company clearing account.');
        }

        $lines = $move->paymentTermLines()->where('reconciled', false)->get();
        if ($lines->isEmpty() || $amount <= 0 || $move->currency->compareAmounts($amount, abs($lines->sum('amount_residual_currency'))) > 0) {
            throw new UnexpectedValueException('The Edge payment exceeds the remaining document balance.');
        }

        $register = PaymentRegister::query()->create([
            'amount'                 => $amount,
            'payment_date'           => $date,
            'currency_id'            => $move->currency_id,
            'journal_id'             => $methodLine->journal_id,
            'payment_method_line_id' => $methodLine->getKey(),
            'communication'          => $memo,
            'group_payment'          => true,
        ]);
        $register->lines()->sync($lines->modelKeys());
        $register->refresh();
        $register->computeFromLines();
        $register->save();

        AccountFacade::createPayments($register);

        if (! Payment::query()->where('company_id', $move->company_id)->where('memo', $memo)
            ->where('payment_type', $direction->value)->whereNotNull('move_id')->exists()) {
            throw new UnexpectedValueException('The ERP payment did not produce a journal entry.');
        }
    }
}
