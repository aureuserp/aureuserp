<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Enums\MoveType;
use Webkul\Account\Enums\PaymentStatus;
use Webkul\Account\Facades\Account as AccountFacade;
use Webkul\Account\Filament\Resources\PaymentResource\Actions\CancelAction;
use Webkul\Account\Filament\Resources\PaymentResource\Actions\ConfirmAction;
use Webkul\Account\Filament\Resources\PaymentResource\Actions\MarkAsSendAdnUnsentAction;
use Webkul\Account\Filament\Resources\PaymentResource\Actions\ResetToDraftAction;
use Webkul\Account\Filament\Resources\PaymentResource\Pages\ViewPayment;
use Webkul\Account\Models\Payment;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../Helpers/AccountHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('accounts');

    DB::table('plugins')->updateOrInsert(
        ['name' => 'accounts'],
        ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
    );

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');
});

function paidInvoicePayment(): Payment
{
    $invoice = AccountHelper::invoice(MoveType::OUT_INVOICE);

    AccountHelper::productLine($invoice, AccountHelper::account('income'), qty: 2, priceUnit: 100);

    return AccountHelper::pay(AccountHelper::post($invoice))->matchedPayments->first();
}

it('hides the draft payment actions from a view-only user and refuses a crafted confirm', function () {
    $payment = paidInvoicePayment();
    $payment->update(['state' => PaymentStatus::DRAFT]);
    AccountFacade::resetToDraftMove($payment->move);

    FilamentHelper::actingAs(['view_any_account_payment', 'view_account_payment']);

    Livewire::test(ViewPayment::class, ['record' => $payment->id])
        ->assertActionHidden(ConfirmAction::class)
        ->assertActionHidden(CancelAction::class)
        ->call('mountAction', ConfirmAction::getDefaultName())
        ->call('callMountedAction');

    expect($payment->refresh()->state)->toBe(PaymentStatus::DRAFT)
        ->and($payment->move->state)->toBe(MoveState::DRAFT);
});

it('hides the posted payment actions from a view-only user and refuses a crafted reset', function () {
    $payment = paidInvoicePayment();
    $state = $payment->state;

    FilamentHelper::actingAs(['view_any_account_payment', 'view_account_payment']);

    Livewire::test(ViewPayment::class, ['record' => $payment->id])
        ->assertActionHidden(ResetToDraftAction::class)
        ->assertActionHidden(MarkAsSendAdnUnsentAction::class)
        ->call('mountAction', ResetToDraftAction::getDefaultName())
        ->call('callMountedAction');

    expect($payment->refresh()->state)->toBe($state)
        ->and($payment->move->state)->toBe(MoveState::POSTED);
});

it('offers the payment actions to a user who can update payments', function () {
    $payment = paidInvoicePayment();

    FilamentHelper::actingAs(['view_any_account_payment', 'view_account_payment', 'update_account_payment']);

    Livewire::test(ViewPayment::class, ['record' => $payment->id])
        ->assertActionVisible(ResetToDraftAction::class);
});
