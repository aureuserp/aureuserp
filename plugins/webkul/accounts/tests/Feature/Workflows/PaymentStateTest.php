<?php

use Webkul\Account\Enums\AccountType;
use Webkul\Account\Enums\MoveType;
use Webkul\Account\Enums\PaymentState;
use Webkul\Account\Enums\PaymentStatus;
use Webkul\Account\Facades\Account as AccountFacade;
use Webkul\Account\Models\Move;
use Webkul\Account\Models\Partner;
use Webkul\Account\Models\Payment;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../Helpers/AccountHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('accounts');

    AccountHelper::actingAsAdmin();
});

function postedDocument(MoveType $type, float $amount, ?Partner $partner = null): Move
{
    $move = AccountHelper::invoice($type, $partner);

    $account = AccountHelper::account($type === MoveType::OUT_INVOICE ? 'income' : 'expense');

    AccountHelper::productLine($move, $account, qty: 1, priceUnit: $amount);

    return AccountHelper::post($move);
}

function paymentOf(Move $move): Payment
{
    return $move->refresh()->matchedPayments->last();
}

it('moves a payment back to in process when it is unlinked and to paid when it is matched again', function (MoveType $type) {
    $invoice = AccountHelper::pay(postedDocument($type, 100));

    $payment = paymentOf($invoice);

    expect($payment->state)->toBe(PaymentStatus::PAID);

    AccountHelper::unreconcile($invoice);

    expect($invoice->refresh()->payment_state)->toBe(PaymentState::NOT_PAID)
        ->and($payment->refresh()->state)->toBe(PaymentStatus::IN_PROCESS)
        ->and((bool) $payment->is_reconciled)->toBeFalse();

    AccountHelper::reconcile($invoice, $payment->move);

    expect($invoice->refresh()->payment_state)->toBe(PaymentState::PAID)
        ->and($payment->refresh()->state)->toBe(PaymentStatus::PAID);
})->with([
    'customer invoice' => [MoveType::OUT_INVOICE],
    'vendor bill'      => [MoveType::IN_INVOICE],
]);

it('keeps an unlinked payment in process when another payment pays the invoice', function () {
    $invoice = AccountHelper::pay(postedDocument(MoveType::OUT_INVOICE, 100));

    $unlinked = paymentOf($invoice);

    AccountHelper::unreconcile($invoice);

    AccountHelper::pay($invoice);

    expect($invoice->refresh()->payment_state)->toBe(PaymentState::PAID)
        ->and($unlinked->refresh()->state)->toBe(PaymentStatus::IN_PROCESS);
});

it('keeps a payment in process while part of it is not matched', function () {
    $partner = AccountHelper::partner();

    $invoice = AccountHelper::pay(postedDocument(MoveType::OUT_INVOICE, 100, $partner), amount: 150);

    $payment = paymentOf($invoice);

    expect($payment->state)->toBe(PaymentStatus::IN_PROCESS);

    $otherInvoice = postedDocument(MoveType::OUT_INVOICE, 50, $partner);

    AccountHelper::reconcile($otherInvoice, $payment->move);

    expect($payment->refresh()->state)->toBe(PaymentStatus::PAID);

    AccountHelper::unreconcile($otherInvoice);

    expect($payment->refresh()->state)->toBe(PaymentStatus::IN_PROCESS);
});

it('moves a payment back to in process when its invoice is reset to draft', function () {
    $invoice = AccountHelper::pay(postedDocument(MoveType::OUT_INVOICE, 100));

    $payment = paymentOf($invoice);

    AccountHelper::resetToDraft($invoice);

    expect($payment->refresh()->state)->toBe(PaymentStatus::IN_PROCESS);
});

it('shows a payment in process when it is confirmed again after a reset to draft', function () {
    $invoice = AccountHelper::pay(postedDocument(MoveType::OUT_INVOICE, 100));

    $payment = AccountFacade::resetToDraftPayment(paymentOf($invoice));

    expect($payment->refresh()->state)->toBe(PaymentStatus::DRAFT);

    AccountFacade::confirmMove(AccountFacade::postPayment($payment)->move);

    expect($invoice->refresh()->payment_state)->toBe(PaymentState::NOT_PAID)
        ->and($payment->refresh()->state)->toBe(PaymentStatus::IN_PROCESS);
});

it('keeps a payment posted straight to a cash account paid when it is unlinked', function () {
    $invoice = AccountHelper::pay(postedDocument(MoveType::OUT_INVOICE, 100));

    $payment = paymentOf($invoice);

    $payment->outstandingAccount->update(['account_type' => AccountType::ASSET_CASH]);

    AccountHelper::unreconcile($invoice);

    expect($payment->refresh()->state)->toBe(PaymentStatus::PAID);
});
