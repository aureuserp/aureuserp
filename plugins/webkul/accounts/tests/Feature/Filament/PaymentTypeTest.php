<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Account\Enums\PaymentStatus;
use Webkul\Account\Enums\PaymentType;
use Webkul\Account\Filament\Resources\PaymentResource\Actions\ConfirmAction;
use Webkul\Account\Filament\Resources\PaymentResource\Pages\ViewPayment;
use Webkul\Account\Models\Payment;
use Webkul\Accounting\Filament\Clusters\Customers\Resources\PaymentResource\Pages\CreatePayment as AccountingCustomerPayment;
use Webkul\Accounting\Filament\Clusters\Vendors\Resources\PaymentResource\Pages\CreatePayment as AccountingVendorPayment;
use Webkul\Invoice\Filament\Clusters\Customers\Resources\PaymentResource\Pages\CreatePayment as InvoiceCustomerPayment;
use Webkul\Invoice\Filament\Clusters\Vendors\Resources\PaymentResource\Pages\CreatePayment as InvoiceVendorPayment;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../Helpers/AccountHelper.php';

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('accounts');

    foreach (['accounts', 'invoices', 'accounting'] as $plugin) {
        DB::table('plugins')->updateOrInsert(
            ['name' => $plugin],
            ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
        );
    }

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    FilamentHelper::actingAs(collect(['account', 'invoice', 'accounting'])
        ->crossJoin(['view_any', 'view', 'create', 'update'])
        ->map(fn (array $pair) => "{$pair[1]}_{$pair[0]}_payment")
        ->all());
});

function paymentFormData(array $overrides = []): array
{
    $journal = AccountHelper::bankJournal();

    $methodLines = ($overrides['payment_type'] ?? null) === PaymentType::SEND
        ? $journal->outboundPaymentMethodLines
        : $journal->inboundPaymentMethodLines;

    return [
        'partner_id'             => AccountHelper::partner()->id,
        'amount'                 => 48.30,
        'journal_id'             => $journal->id,
        'payment_method_line_id' => $methodLines->first()->id,
        ...$overrides,
    ];
}

it('refuses to create a payment without a payment type', function (): void {
    Livewire::test(InvoiceCustomerPayment::class)
        ->fillForm(paymentFormData(['payment_type' => null]))
        ->call('create')
        ->assertHasFormErrors(['payment_type' => 'required']);
});

it('saves the partner type of the page whatever the payment type', function (string $page, PaymentType $type, string $partnerType): void {
    $data = paymentFormData(['payment_type' => $type]);

    Livewire::test($page)
        ->fillForm($data)
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Payment::latest('id')->first()->partner_type)->toBe($partnerType);
})->with([
    'invoices customer refund'   => [InvoiceCustomerPayment::class, PaymentType::SEND, 'customer'],
    'accounting customer refund' => [AccountingCustomerPayment::class, PaymentType::SEND, 'customer'],
    'invoices vendor refund'     => [InvoiceVendorPayment::class, PaymentType::RECEIVE, 'supplier'],
    'accounting vendor refund'   => [AccountingVendorPayment::class, PaymentType::RECEIVE, 'supplier'],
]);

it('refuses to confirm a payment that has no payment type', function (): void {
    Livewire::test(InvoiceCustomerPayment::class)
        ->fillForm(paymentFormData(['payment_type' => PaymentType::RECEIVE]))
        ->call('create');

    $payment = Payment::latest('id')->first();

    $payment->updateQuietly(['payment_type' => null]);

    Livewire::test(ViewPayment::class, ['record' => $payment->id])
        ->callAction(ConfirmAction::class);

    expect($payment->refresh()->state)->toBe(PaymentStatus::DRAFT)
        ->and($payment->move_id)->toBeNull();
});

it('labels the partner by the page whatever the payment type', function (string $page, string $label): void {
    $expected = __("accounts::filament/resources/payment.form.sections.fields.{$label}");

    $hasLabel = fn ($field) => $field->getLabel() === $expected;

    Livewire::test($page)
        ->fillForm(['payment_type' => PaymentType::SEND])
        ->assertFormFieldExists('partner_id', $hasLabel)
        ->fillForm(['payment_type' => PaymentType::RECEIVE])
        ->assertFormFieldExists('partner_id', $hasLabel);
})->with([
    'invoices customer'   => [InvoiceCustomerPayment::class, 'customer'],
    'accounting customer' => [AccountingCustomerPayment::class, 'customer'],
    'invoices vendor'     => [InvoiceVendorPayment::class, 'vendor'],
    'accounting vendor'   => [AccountingVendorPayment::class, 'vendor'],
]);

it('labels the partner of a customer refund as customer on the payment page', function (): void {
    Livewire::test(InvoiceCustomerPayment::class)
        ->fillForm(paymentFormData(['payment_type' => PaymentType::SEND]))
        ->call('create');

    Livewire::test(ViewPayment::class, ['record' => Payment::latest('id')->first()->id])
        ->assertSee(__('accounts::filament/resources/payment.infolist.sections.payment-information.entries.customer'))
        ->assertDontSee(__('accounts::filament/resources/payment.infolist.sections.payment-information.entries.vendor'));
});
