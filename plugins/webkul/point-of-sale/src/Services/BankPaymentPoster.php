<?php

namespace Webkul\PointOfSale\Services;

use Webkul\Account\Enums\PaymentType;
use Webkul\Account\Models\Payment as AccountPayment;
use Webkul\Account\Services\MoveWorkflow;
use Webkul\PointOfSale\Enums\OrderState;
use Webkul\PointOfSale\Models\Payment;
use Webkul\PointOfSale\Models\PaymentMethod;
use Webkul\PointOfSale\Models\Session;

class BankPaymentPoster
{
    public function __construct(
        protected AccountResolver $accounts,
        protected MoveWorkflow $moves,
    ) {}

    public function post(Session $session, PaymentMethod $paymentMethod): ?AccountPayment
    {
        $expected = $this->expectedAmount($session, $paymentMethod);

        if (float_is_zero($expected, precisionDigits: 4)) {
            return null;
        }

        $outstanding = $this->accounts->outstandingAccountFor($paymentMethod);

        $receivable = $this->accounts->receivableAccountFor($session->config, $paymentMethod);

        $paymentType = $expected < 0 ? PaymentType::SEND : PaymentType::RECEIVE;

        $methodLine = $paymentMethod->journal?->getAvailablePaymentMethodLines($paymentType)->first();

        if (! $outstanding || ! $receivable || ! $methodLine) {
            return null;
        }

        $company = $session->config->company;

        $currencyId = $session->currency_id ?? $company->currency_id;

        $payment = AccountPayment::create([
            'date'                   => $session->stopped_at ?? now(),
            'amount'                 => abs($expected),
            'payment_type'           => $paymentType,
            'journal_id'             => $paymentMethod->journal_id,
            'company_id'             => $company->id,
            'currency_id'            => $currencyId,
            'payment_method_line_id' => $methodLine->id,
            'outstanding_account_id' => $outstanding->id,
            'destination_account_id' => $receivable->id,
            'memo'                   => __('point-of-sale::system.session-closer.bank-payment-memo', [
                'method'  => $paymentMethod->name,
                'session' => $session->name,
            ]),
        ]);

        $payment->generateJournalEntry();

        $payment->refresh();

        $this->moves->post($payment->move);

        return $payment;
    }

    protected function expectedAmount(Session $session, PaymentMethod $paymentMethod): float
    {
        return float_round((float) Payment::withoutGlobalScopes()
            ->where('session_id', $session->id)
            ->where('payment_method_id', $paymentMethod->id)
            ->whereHas('order', fn ($query) => $query->withoutGlobalScopes()->whereIn('state', [
                OrderState::PAID,
                OrderState::DONE,
                OrderState::INVOICED,
            ]))
            ->sum('amount'), precisionDigits: 4);
    }
}
