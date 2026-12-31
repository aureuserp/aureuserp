<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Account\Enums\DisplayType;
use Webkul\Account\Models\Account;
use Webkul\Account\Models\Partner as AccountPartner;
use Webkul\Account\Models\PaymentTerm;
use Webkul\Account\Services\MoveWorkflow;
use Webkul\Partner\Enums\AccountType;
use Webkul\Partner\Enums\AddressType;
use Webkul\Partner\Models\Partner;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;
use Webkul\Sale\Filament\Clusters\Orders\Resources\QuotationResource\Pages\CreateQuotation;
use Webkul\Sale\Filament\Clusters\Orders\Resources\QuotationResource\Pages\EditQuotation;
use Webkul\Sale\Filament\Clusters\Orders\Resources\SaleCustomerInvoiceResource;
use Webkul\Sale\Models\Order;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/CompanyHelper.php';
require_once __DIR__.'/../../Helpers/SaleHelper.php';

beforeEach(function () {
    foreach (['inventories', 'sales', 'accounts'] as $plugin) {
        TestBootstrapHelper::ensurePluginInstalled($plugin);

        DB::table('plugins')->updateOrInsert(
            ['name' => $plugin],
            ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
        );
    }

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');
});

function addressOf(Partner $customer, AddressType $type): Partner
{
    return Partner::factory()->create([
        'parent_id'    => $customer->id,
        'account_type' => AccountType::ADDRESS,
        'sub_type'     => $type,
    ]);
}

function customerWithAddresses(): array
{
    $customer = Partner::factory()->create();

    return [$customer, addressOf($customer, AddressType::INVOICE), addressOf($customer, AddressType::DELIVERY)];
}

it('fills the address fields when a customer is chosen on a quotation', function () {
    FilamentHelper::actingAs(['view_any_sale_quotation', 'create_sale_quotation']);

    [$customer, $invoiceAddress, $deliveryAddress] = customerWithAddresses();

    Livewire::test(CreateQuotation::class)
        ->fillForm(['partner_id' => $customer->id])
        ->assertSchemaStateSet([
            'partner_invoice_id'  => $invoiceAddress->id,
            'partner_shipping_id' => $deliveryAddress->id,
        ]);
});

it('saves the addresses changed on a quotation and delivers to the delivery address', function () {
    FilamentHelper::actingAs(['view_any_sale_quotation', 'create_sale_quotation']);

    [$customer] = customerWithAddresses();
    $invoiceAddress = addressOf($customer, AddressType::INVOICE);
    $deliveryAddress = addressOf($customer, AddressType::DELIVERY);

    Livewire::test(CreateQuotation::class)
        ->fillForm([
            'partner_id'      => $customer->id,
            'date_order'      => now(),
            'validity_date'   => now()->addDays(30),
            'payment_term_id' => PaymentTerm::query()->value('id'),
        ])
        ->fillForm([
            'partner_invoice_id'  => $invoiceAddress->id,
            'partner_shipping_id' => $deliveryAddress->id,
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $order = Order::query()->where('partner_id', $customer->id)->firstOrFail();

    expect($order->partner_invoice_id)->toBe($invoiceAddress->id)
        ->and($order->partner_shipping_id)->toBe($deliveryAddress->id);

    SaleHelper::line($order, SaleHelper::product(), qty: 1, priceUnit: 100);
    SaleHelper::confirm($order);

    expect($order->refresh()->operations->first()->partner_id)->toBe($deliveryAddress->id);
});

it('delivers to the new customer when the customer of a saved quotation is changed', function () {
    FilamentHelper::actingAs(['view_any_sale_quotation', 'update_sale_quotation']);

    [$original, $replacement] = Partner::factory()->count(2)->create();

    $order = SaleHelper::order([
        'partner_id'          => $original->id,
        'partner_shipping_id' => $original->id,
        'partner_invoice_id'  => $original->id,
        'validity_date'       => now()->addDays(30),
    ]);
    SaleHelper::line($order, SaleHelper::product(), qty: 1, priceUnit: 100);

    Livewire::test(EditQuotation::class, ['record' => $order->id])
        ->fillForm([
            'partner_id'      => $replacement->id,
            'payment_term_id' => PaymentTerm::query()->value('id'),
        ])
        ->call('save')
        ->assertHasNoFormErrors();

    SaleHelper::confirm($order);

    expect($order->refresh()->partner_shipping_id)->toBe($replacement->id)
        ->and($order->partner_invoice_id)->toBe($replacement->id)
        ->and($order->operations->first()->partner_id)->toBe($replacement->id);
});

it('invoices the invoice address while the accounting stays on the customer', function () {
    SaleHelper::actingAsAdmin();

    [$customer, $invoiceAddress, $deliveryAddress] = customerWithAddresses();

    $account = Account::factory()->receivable()->create();
    $accountingCustomer = AccountPartner::findOrFail($customer->id);
    $accountingCustomer->property_account_receivable_id = $account->id;
    $accountingCustomer->save();

    $order = SaleHelper::order([
        'partner_id'          => $customer->id,
        'partner_invoice_id'  => $invoiceAddress->id,
        'partner_shipping_id' => $deliveryAddress->id,
    ]);
    SaleHelper::line($order, SaleHelper::product(['invoice_policy' => 'order']), qty: 1, priceUnit: 100);
    SaleHelper::confirm($order);

    $invoice = SaleHelper::postInvoice(SaleHelper::createInvoice($order))->refresh();

    $receivable = $invoice->lines()->where('display_type', DisplayType::PAYMENT_TERM)->firstOrFail();

    expect($invoice->partner_id)->toBe($invoiceAddress->id)
        ->and($invoice->partner_shipping_id)->toBe($deliveryAddress->id)
        ->and($invoice->commercial_partner_id)->toBe($customer->id)
        ->and($receivable->partner_id)->toBe($customer->id)
        ->and($receivable->account_id)->toBe($account->id)
        ->and((int) $customer->refresh()->customer_rank)->toBe(1)
        ->and((int) $invoiceAddress->refresh()->customer_rank)->toBe(0)
        ->and(AccountPartner::findOrFail($customer->id)->invoices()->pluck('id')->all())->toContain($invoice->id);
});

it('keeps the accounting on the customer after the invoice address is archived', function () {
    SaleHelper::actingAsAdmin();

    [$customer, $invoiceAddress] = customerWithAddresses();

    $order = SaleHelper::order([
        'partner_id'         => $customer->id,
        'partner_invoice_id' => $invoiceAddress->id,
    ]);
    SaleHelper::line($order, SaleHelper::product(['invoice_policy' => 'order']), qty: 1, priceUnit: 100);
    SaleHelper::confirm($order);

    $invoice = SaleHelper::createInvoice($order);
    $invoiceAddress->delete();
    $invoice->update(['narration' => 'archived address']);

    expect($invoice->refresh()->commercial_partner_id)->toBe($customer->id);
});

it('does not invoice an address that belongs to another customer', function () {
    SaleHelper::actingAsAdmin();

    [$customer] = customerWithAddresses();
    [, $otherInvoiceAddress] = customerWithAddresses();

    $order = SaleHelper::order([
        'partner_id'         => $customer->id,
        'partner_invoice_id' => $otherInvoiceAddress->id,
    ]);
    SaleHelper::line($order, SaleHelper::product(['invoice_policy' => 'order']), qty: 1, priceUnit: 100);
    SaleHelper::confirm($order);

    expect(SaleHelper::createInvoice($order)->partner_id)->toBe($customer->id);
});

it('moves the delivery address with the customer of a draft invoice', function () {
    SaleHelper::actingAsAdmin();

    [$customer, , $deliveryAddress] = customerWithAddresses();
    $otherCustomer = Partner::factory()->create();

    $order = SaleHelper::order([
        'partner_id'          => $customer->id,
        'partner_shipping_id' => $deliveryAddress->id,
    ]);
    SaleHelper::line($order, SaleHelper::product(['invoice_policy' => 'order']), qty: 1, priceUnit: 100);
    SaleHelper::confirm($order);

    $invoice = SaleHelper::createInvoice($order);
    $invoice->update(['partner_id' => $otherCustomer->id]);

    expect($invoice->refresh()->partner_shipping_id)->toBe($otherCustomer->id);
});

it('opens an invoice issued to an address from the invoices of its customer', function () {
    SaleHelper::actingAsAdmin();

    [$customer, $invoiceAddress] = customerWithAddresses();

    $order = SaleHelper::order(['partner_id' => $customer->id, 'partner_invoice_id' => $invoiceAddress->id]);
    SaleHelper::line($order, SaleHelper::product(['invoice_policy' => 'order']), qty: 1, priceUnit: 100);
    SaleHelper::confirm($order);

    $invoice = SaleHelper::postInvoice(SaleHelper::createInvoice($order));

    $this->get(SaleCustomerInvoiceResource::getUrl('view', ['record' => $invoice, 'commercial_partner' => $customer->id]))->assertOk();
});

it('does not report an invoice as sent when no recipient has an email address', function () {
    Mail::fake();

    SaleHelper::actingAsAdmin();

    $customer = Partner::factory()->create(['email' => null]);

    $order = SaleHelper::order(['partner_id' => $customer->id]);
    SaleHelper::line($order, SaleHelper::product(['invoice_policy' => 'order']), qty: 1, priceUnit: 100);
    SaleHelper::confirm($order);

    $invoice = SaleHelper::postInvoice(SaleHelper::createInvoice($order));
    $messages = $invoice->messages()->count();

    app(MoveWorkflow::class)->sendByEmail($invoice, ['partners' => [$customer->id], 'files' => [], 'subject' => 'Invoice', 'description' => 'Invoice']);

    Mail::assertNothingSent();

    expect($invoice->messages()->count())->toBe($messages);
});

it('rejects an address that does not belong to the customer of the quotation', function () {
    FilamentHelper::actingAs(['view_any_sale_quotation', 'create_sale_quotation']);

    [$customer] = customerWithAddresses();
    [, $otherInvoiceAddress, $otherDeliveryAddress] = customerWithAddresses();

    Livewire::test(CreateQuotation::class)
        ->fillForm([
            'partner_id'      => $customer->id,
            'date_order'      => now(),
            'validity_date'   => now()->addDays(30),
            'payment_term_id' => PaymentTerm::query()->value('id'),
        ])
        ->fillForm([
            'partner_invoice_id'  => $otherInvoiceAddress->id,
            'partner_shipping_id' => $otherDeliveryAddress->id,
        ])
        ->call('create')
        ->assertHasFormErrors(['partner_invoice_id', 'partner_shipping_id']);

    expect(Order::query()->where('partner_id', $customer->id)->exists())->toBeFalse();
});

it('saves a quotation whose selected address was archived', function () {
    FilamentHelper::actingAs(['view_any_sale_quotation', 'update_sale_quotation']);

    [$customer, , $deliveryAddress] = customerWithAddresses();

    $order = SaleHelper::order(['partner_id' => $customer->id, 'partner_shipping_id' => $deliveryAddress->id, 'validity_date' => now()->addDays(30)]);
    SaleHelper::line($order, SaleHelper::product(), qty: 1, priceUnit: 100);

    $deliveryAddress->delete();

    Livewire::test(EditQuotation::class, ['record' => $order->id])
        ->fillForm(['payment_term_id' => PaymentTerm::query()->value('id')])
        ->call('save')
        ->assertHasNoFormErrors();
});

it('prints the selected invoice address on the quotation', function () {
    SaleHelper::actingAsAdmin();

    [$customer, $firstAddress] = customerWithAddresses();
    $secondAddress = addressOf($customer, AddressType::INVOICE);
    $firstAddress->update(['street1' => 'First Street']);
    $secondAddress->update(['street1' => 'Second Street']);

    $order = SaleHelper::order(['partner_id' => $customer->id, 'partner_invoice_id' => $secondAddress->id]);

    $html = view('sales::sales.quotation', ['record' => $order->refresh(), 'isPdf' => true])->render();

    expect($html)->toContain('Second Street')->not->toContain('First Street');
});

it('prints the customer address when the customer is the invoice address', function () {
    SaleHelper::actingAsAdmin();

    $customer = Partner::factory()->create(['street1' => 'Own Street']);
    addressOf($customer, AddressType::DELIVERY)->update(['street1' => 'Depot Lane']);

    $order = SaleHelper::order(['partner_id' => $customer->id]);

    $html = view('sales::sales.quotation', ['record' => $order->refresh(), 'isPdf' => true])->render();

    expect($html)->toContain('Own Street')->not->toContain('Depot Lane');
});

it('prints the address of a customer without any other address', function () {
    SaleHelper::actingAsAdmin();

    $customer = Partner::factory()->create(['street1' => 'Lonely Road']);

    $order = SaleHelper::order(['partner_id' => $customer->id]);

    $html = view('sales::sales.quotation', ['record' => $order->refresh(), 'isPdf' => true])->render();

    expect($html)->toContain('Lonely Road');
});
