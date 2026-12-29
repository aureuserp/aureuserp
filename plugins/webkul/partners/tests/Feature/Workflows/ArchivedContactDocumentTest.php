<?php

use Filament\Notifications\Notification;
use Webkul\Account\Facades\Account;
use Webkul\Account\Filament\Resources\PaymentResource\Pages\CreatePayment;
use Webkul\Account\Mail\Invoice\Actions\InvoiceEmail;
use Webkul\Account\Models\Move;
use Webkul\Account\Models\MoveLine;
use Webkul\Account\Models\Partner as AccountModelPartner;
use Webkul\Account\Models\Payment;
use Webkul\Inventory\Filament\Clusters\Operations\Resources\ReceiptResource\Pages\CreateReceipt;
use Webkul\Inventory\Models\Operation;
use Webkul\Partner\Models\Partner;
use Webkul\PointOfSale\Models\Order as PointOfSaleOrder;
use Webkul\PointOfSale\Models\Payment as PointOfSalePayment;
use Webkul\Purchase\Mail\VendorPurchaseOrderMail;
use Webkul\Purchase\Models\Order as PurchaseOrder;
use Webkul\Purchase\Models\Requisition;
use Webkul\Purchase\Services\OrderWorkflow as PurchaseOrderWorkflow;
use Webkul\Sale\Mail\SaleOrderCancelQuotation;
use Webkul\Sale\Models\Order as SaleOrder;
use Webkul\Sale\Services\OrderMailer;
use Webkul\Support\Services\EmailService;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../accounts/tests/Helpers/AccountHelper.php';

beforeEach(function (): void {
    foreach (['accounts', 'sales', 'purchases', 'inventories', 'point-of-sale'] as $plugin) {
        TestBootstrapHelper::ensurePluginInstalled($plugin);
    }

    AccountHelper::actingAsAdmin();
});

it('keeps showing an archived contact on an existing document', function (string $document): void {
    $partner = Partner::factory()->create();

    $record = (new $document)->forceFill(['partner_id' => $partner->id]);

    $partner->delete();

    expect($record->partner?->name)->toBe($partner->name);
})->with([
    'invoice or bill'        => Move::class,
    'journal item'           => MoveLine::class,
    'payment'                => Payment::class,
    'sales order'            => SaleOrder::class,
    'purchase order'         => PurchaseOrder::class,
    'purchase agreement'     => Requisition::class,
    'inventory operation'    => Operation::class,
    'point of sale order'    => PointOfSaleOrder::class,
    'point of sale payment'  => PointOfSalePayment::class,
]);

it('does not offer an archived contact on a new document', function (string $page): void {
    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    $active = Partner::factory()->create(['name' => 'Picker Active Contact']);

    $archived = Partner::factory()->create(['name' => 'Picker Archived Contact']);

    $archived->delete();

    $options = collect(Livewire\Livewire::test($page)->instance()->form->getFlatFields(withHidden: true))
        ->filter(fn ($field): bool => $field->getName() === 'partner_id')
        ->flatMap(fn ($field): array => array_keys($field->getSearchResults('Picker')));

    expect($options)->toContain($active->id)
        ->not->toContain($archived->id);
})->with([
    'payment' => CreatePayment::class,
    'receipt' => CreateReceipt::class,
]);

it('emails an invoice to an archived customer', function (): void {
    Mail::fake();

    $partner = Partner::factory()->create(['email' => 'archived@example.com']);

    $invoice = AccountHelper::invoice(partner: AccountModelPartner::find($partner->id));

    $partner->delete();

    Account::printAndSendMove($invoice, ['partners' => [$partner->id], 'files' => [], 'subject' => 'Invoice', 'description' => 'Invoice']);

    Mail::assertSent(InvoiceEmail::class, fn ($mail) => $mail->hasTo('archived@example.com'));
});

it('warns instead of reporting success when no invoice email can be sent', function (): void {
    Mail::fake();

    $partner = Partner::factory()->create(['email' => null]);

    $invoice = AccountHelper::invoice(partner: AccountModelPartner::find($partner->id));

    $partner->delete();

    Account::printAndSendMove($invoice, ['partners' => [$partner->id], 'files' => [], 'subject' => 'Invoice', 'description' => 'Invoice']);

    Mail::assertNothingSent();

    Notification::assertNotified('Invoice Not Sent');
});

it('shows an error instead of crashing when the invoice email fails', function (): void {
    $this->mock(EmailService::class, fn ($mock) => $mock->shouldReceive('send')->andThrow(new Exception('Connection refused')));

    $partner = Partner::factory()->create(['email' => 'archived@example.com']);

    $invoice = AccountHelper::invoice(partner: AccountModelPartner::find($partner->id));

    $partner->delete();

    Account::printAndSendMove($invoice, ['partners' => [$partner->id], 'files' => [], 'subject' => 'Invoice', 'description' => 'Invoice']);

    Notification::assertNotified('Unable to Send Invoice');
});

it('emails a sales order cancellation to an archived customer', function (): void {
    Mail::fake();

    $partner = Partner::factory()->create(['email' => 'archived@example.com']);

    $order = SaleOrder::factory()->create(['partner_id' => $partner->id, 'company_id' => AccountHelper::company()->id]);

    $partner->delete();

    app(OrderMailer::class)->sendCancellation($order, ['partners' => [$partner->id], 'subject' => 'Cancelled', 'description' => 'Cancelled']);

    Mail::assertSent(SaleOrderCancelQuotation::class, fn ($mail) => $mail->hasTo('archived@example.com'));
});

it('emails a purchase order to an archived vendor', function (): void {
    Mail::fake();

    $partner = Partner::factory()->create(['email' => 'archived@example.com']);

    $order = PurchaseOrder::factory()->create(['partner_id' => $partner->id, 'company_id' => AccountHelper::company()->id]);

    $partner->delete();

    app(PurchaseOrderWorkflow::class)->sendOrder($order, ['vendors' => [$partner->id], 'subject' => 'Order', 'message' => 'Order']);

    Mail::assertSent(VendorPurchaseOrderMail::class, fn ($mail) => $mail->hasTo('archived@example.com'));
});
