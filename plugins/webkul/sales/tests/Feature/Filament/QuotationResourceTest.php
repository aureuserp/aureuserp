<?php

use Filament\Actions\Testing\TestAction;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Account\Models\PaymentTerm;
use Webkul\Partner\Models\Partner;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;
use Webkul\Product\Models\PriceList;
use Webkul\Product\Settings\ProductSettings;
use Webkul\Sale\Enums\OrderState;
use Webkul\Sale\Filament\Clusters\Orders\Resources\QuotationResource\Actions\BackToQuotationAction;
use Webkul\Sale\Filament\Clusters\Orders\Resources\QuotationResource\Actions\CancelQuotationAction;
use Webkul\Sale\Filament\Clusters\Orders\Resources\QuotationResource\Actions\ConfirmAction;
use Webkul\Sale\Filament\Clusters\Orders\Resources\QuotationResource\Actions\LockAndUnlockAction;
use Webkul\Sale\Filament\Clusters\Orders\Resources\QuotationResource\Pages\CreateQuotation;
use Webkul\Sale\Filament\Clusters\Orders\Resources\QuotationResource\Pages\EditQuotation;
use Webkul\Sale\Filament\Clusters\Orders\Resources\QuotationResource\Pages\ListQuotations;
use Webkul\Sale\Mail\SaleOrderCancelQuotation;
use Webkul\Sale\Models\Order;
use Webkul\Support\Models\Currency;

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

function quotationRecord(?int $userId = null, OrderState $state = OrderState::DRAFT): Order
{
    $order = SaleHelper::order([
        'state'   => $state,
        'user_id' => $userId,
    ]);

    SaleHelper::line($order, SaleHelper::product(), qty: 2, priceUnit: 100);

    return $order->refresh();
}

it('forbids listing quotations without permission', function () {
    FilamentHelper::actingAs([]);

    Livewire::test(ListQuotations::class)->assertForbidden();
});

it('lists quotations with their key columns for authorized users', function () {
    $user = FilamentHelper::actingAs(['view_any_sale_quotation']);

    $quotation = quotationRecord($user->id);

    Livewire::test(ListQuotations::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$quotation])
        ->assertCanRenderTableColumn('name')
        ->assertCanRenderTableColumn('partner.name')
        ->assertCanRenderTableColumn('state');
});

it('finds a quotation by searching its number', function () {
    $user = FilamentHelper::actingAs(['view_any_sale_quotation']);

    $quotation = quotationRecord($user->id);

    Livewire::test(ListQuotations::class)
        ->searchTable($quotation->name)
        ->assertCanSeeTableRecords([$quotation]);
});

it('renders the quotation create page', function () {
    FilamentHelper::actingAs(['view_any_sale_quotation', 'create_sale_quotation']);

    Livewire::test(CreateQuotation::class)->assertOk();
});

it('creates a quotation through the create form', function () {
    FilamentHelper::actingAs(['view_any_sale_quotation', 'create_sale_quotation']);

    $partner = SaleHelper::partner();

    Livewire::test(CreateQuotation::class)
        ->fillForm([
            'partner_id'      => $partner->id,
            'date_order'      => now(),
            'validity_date'   => now()->addDays(30),
            'payment_term_id' => PaymentTerm::query()->value('id'),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Order::query()->where('partner_id', $partner->id)->exists())->toBeTrue();
});

it('requires a customer to create a quotation', function () {
    FilamentHelper::actingAs(['view_any_sale_quotation', 'create_sale_quotation']);

    Livewire::test(CreateQuotation::class)
        ->fillForm([
            'partner_id' => null,
            'date_order' => now(),
        ])
        ->call('create')
        ->assertHasFormErrors(['partner_id']);
});

it('renders the quotation edit page', function () {
    $user = FilamentHelper::actingAs(['view_any_sale_quotation', 'update_sale_quotation']);

    $quotation = quotationRecord($user->id);

    Livewire::test(EditQuotation::class, ['record' => $quotation->id])->assertOk();
});

it('shows the expiration field on the edit page of a saved quotation', function () {
    $user = FilamentHelper::actingAs(['view_any_sale_quotation', 'update_sale_quotation']);

    $quotation = quotationRecord($user->id);

    Livewire::test(EditQuotation::class, ['record' => $quotation->id])
        ->assertFormFieldIsVisible('validity_date');
});

it('offers the confirm action on a draft quotation', function () {
    $user = FilamentHelper::actingAs(['view_any_sale_quotation', 'update_sale_quotation']);

    $quotation = quotationRecord($user->id);

    Livewire::test(EditQuotation::class, ['record' => $quotation->id])
        ->assertOk()
        ->assertActionVisible(ConfirmAction::class)
        ->assertActionHidden(LockAndUnlockAction::class);
});

it('confirms a draft quotation into a sale order through the action', function () {
    $user = FilamentHelper::actingAs(['view_any_sale_quotation', 'update_sale_quotation']);

    $quotation = quotationRecord($user->id);

    Livewire::test(EditQuotation::class, ['record' => $quotation->id])
        ->assertOk()
        ->callAction(ConfirmAction::class);

    expect($quotation->refresh()->state)->toBe(OrderState::SALE);
});

it('hides the confirm action and offers lock once the quotation is confirmed', function () {
    $user = FilamentHelper::actingAs(['view_any_sale_quotation', 'update_sale_quotation']);

    $quotation = quotationRecord($user->id, OrderState::SALE);

    Livewire::test(EditQuotation::class, ['record' => $quotation->id])
        ->assertOk()
        ->assertActionHidden(ConfirmAction::class)
        ->assertActionVisible(LockAndUnlockAction::class);
});

it('offers the cancel action on a draft quotation', function () {
    $user = FilamentHelper::actingAs(['view_any_sale_quotation', 'update_sale_quotation']);

    $quotation = quotationRecord($user->id);

    Livewire::test(EditQuotation::class, ['record' => $quotation->id])
        ->assertOk()
        ->assertActionVisible(CancelQuotationAction::class)
        ->assertActionHidden(BackToQuotationAction::class);
});

it('keeps a quotation open when a cancellation email recipient has no address', function (bool $includeOtherRecipient) {
    Mail::fake();

    $user = FilamentHelper::actingAs(['view_any_sale_quotation', 'update_sale_quotation']);
    $otherRecipient = $includeOtherRecipient ? Partner::factory()->create(['email' => 'recipient@example.com']) : null;
    $customer = Partner::factory()->create(['email' => null]);
    $quotation = quotationRecord($user->id);
    $quotation->update(['partner_id' => $customer->id]);

    $component = Livewire::test(EditQuotation::class, ['record' => $quotation->id])
        ->callAction(CancelQuotationAction::class, data: [
            'partners' => $otherRecipient ? [$otherRecipient->id, $customer->id] : [$customer->id],
        ])
        ->assertNotified(Notification::make()->danger()->body(__('sales::filament/clusters/orders/resources/quotation/actions/cancel-quotation.footer-actions.send-and-cancel.notification.missing-email', ['partner' => $customer->name])));

    expect($quotation->refresh()->state)->toBe(OrderState::DRAFT);

    Mail::assertNotSent(SaleOrderCancelQuotation::class);

    $component->callMountedAction(['cancel' => true]);

    expect($quotation->refresh()->state)->toBe(OrderState::CANCEL);

    Mail::assertNotSent(SaleOrderCancelQuotation::class);
})->with([
    'only a recipient with no email'             => [false],
    'a mix of recipients with and without email' => [true],
]);

it('requires a recipient for send and cancel but allows cancellation without email', function () {
    Mail::fake();

    $user = FilamentHelper::actingAs(['view_any_sale_quotation', 'update_sale_quotation']);
    $quotation = quotationRecord($user->id);

    $component = Livewire::test(EditQuotation::class, ['record' => $quotation->id])
        ->callAction(CancelQuotationAction::class, data: ['partners' => []]);

    expect($quotation->refresh()->state)->toBe(OrderState::DRAFT);

    $component->assertNotified(Notification::make()->danger()->body(__('sales::filament/clusters/orders/resources/quotation/actions/cancel-quotation.footer-actions.send-and-cancel.notification.missing-recipient')));

    Mail::assertNotSent(SaleOrderCancelQuotation::class);

    $component->callMountedAction(['cancel' => true]);

    expect($quotation->refresh()->state)->toBe(OrderState::CANCEL);

    Mail::assertNotSent(SaleOrderCancelQuotation::class);
});

it('requires a subject and a message for send and cancel but allows cancellation without them', function (string $field, array $data) {
    Mail::fake();

    $user = FilamentHelper::actingAs(['view_any_sale_quotation', 'update_sale_quotation']);
    $customer = Partner::factory()->create(['email' => 'recipient@example.com']);
    $quotation = quotationRecord($user->id);
    $quotation->update(['partner_id' => $customer->id]);

    $component = Livewire::test(EditQuotation::class, ['record' => $quotation->id])
        ->callAction(CancelQuotationAction::class, data: ['partners' => [$customer->id], 'subject' => 'Cancelled', 'description' => '<p>Hello</p>', ...$data])
        ->assertNotified(Notification::make()->danger()->body(__('sales::filament/clusters/orders/resources/quotation/actions/cancel-quotation.footer-actions.send-and-cancel.notification.missing-'.$field)));

    expect($quotation->refresh()->state)->toBe(OrderState::DRAFT);

    Mail::assertNotSent(SaleOrderCancelQuotation::class);

    $component->callMountedAction(['cancel' => true]);

    expect($quotation->refresh()->state)->toBe(OrderState::CANCEL);
})->with([
    'empty subject' => ['subject', ['subject' => '']],
    'empty message' => ['description', ['description' => '<p></p>']],
]);

it('sends the cancellation email when the recipient has an address', function (bool $archived) {
    Mail::fake();

    $user = FilamentHelper::actingAs(['view_any_sale_quotation', 'update_sale_quotation']);
    $customer = Partner::factory()->create(['email' => 'recipient@example.com']);
    $quotation = quotationRecord($user->id);
    $quotation->update(['partner_id' => $customer->id]);

    if ($archived) {
        $customer->delete();
    }

    Livewire::test(EditQuotation::class, ['record' => $quotation->id])
        ->callAction(CancelQuotationAction::class);

    expect($quotation->refresh()->state)->toBe(OrderState::CANCEL);

    Mail::assertSent(SaleOrderCancelQuotation::class, $customer->email);
})->with([
    'active customer'   => [false],
    'archived customer' => [true],
]);

it('offers the back to quotation action only on a cancelled quotation', function () {
    $user = FilamentHelper::actingAs(['view_any_sale_quotation', 'update_sale_quotation']);

    $quotation = quotationRecord($user->id, OrderState::CANCEL);

    Livewire::test(EditQuotation::class, ['record' => $quotation->id])
        ->assertOk()
        ->assertActionVisible(BackToQuotationAction::class)
        ->assertActionHidden(CancelQuotationAction::class)
        ->assertActionHidden(ConfirmAction::class);
});

it('returns a cancelled quotation to draft through the back to quotation action', function () {
    $user = FilamentHelper::actingAs(['view_any_sale_quotation', 'update_sale_quotation']);

    $quotation = quotationRecord($user->id, OrderState::CANCEL);

    Livewire::test(EditQuotation::class, ['record' => $quotation->id])
        ->assertOk()
        ->callAction(BackToQuotationAction::class);

    expect($quotation->refresh()->state)->toBe(OrderState::DRAFT);
});

it('lists a quotation to a user of the owning company', function () {
    FilamentHelper::actingAsCompanyUser(SaleHelper::company(), ['view_any_sale_quotation']);

    $quotation = quotationRecord();

    Livewire::test(ListQuotations::class)
        ->assertOk()
        ->assertCanSeeTableRecords([$quotation]);
});

it('hides a quotation owned by another company from the list', function () {
    FilamentHelper::actingAsCompanyUser(SaleHelper::company(), ['view_any_sale_quotation']);

    $quotation = quotationRecord();

    FilamentHelper::actingAsCompanyUser(CompanyHelper::company(), ['view_any_sale_quotation']);

    Livewire::test(ListQuotations::class)
        ->assertOk()
        ->assertCanNotSeeTableRecords([$quotation]);
});

it('refuses to open a quotation owned by another company', function () {
    FilamentHelper::actingAsCompanyUser(SaleHelper::company(), ['view_any_sale_quotation']);

    $quotation = quotationRecord();

    FilamentHelper::actingAsCompanyUser(CompanyHelper::company(), [
        'view_any_sale_quotation',
        'update_sale_quotation',
    ]);

    Livewire::test(EditQuotation::class, ['record' => $quotation->id])
        ->assertNotFound();
});

it('takes the order currency from the selected price list', function () {
    $settings = app(ProductSettings::class);
    $settings->enable_price_lists = true;
    $settings->save();

    FilamentHelper::actingAs(['view_any_sale_quotation', 'create_sale_quotation']);

    $partner = SaleHelper::partner();

    $otherCurrency = Currency::query()->whereKeyNot(SaleHelper::currency()->id)->first();

    $priceList = PriceList::factory()->create(['currency_id' => $otherCurrency->id]);

    Livewire::test(CreateQuotation::class)
        ->fillForm([
            'partner_id'      => $partner->id,
            'date_order'      => now(),
            'validity_date'   => now()->addDays(30),
            'payment_term_id' => PaymentTerm::query()->value('id'),
            'price_list_id'   => $priceList->id,
        ])
        ->assertFormSet(['currency_id' => $otherCurrency->id])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Order::query()->where('partner_id', $partner->id)->value('currency_id'))->toBe($otherCurrency->id);
});

it('still saves a currency when no price list is chosen', function () {
    FilamentHelper::actingAs(['view_any_sale_quotation', 'create_sale_quotation']);

    $partner = SaleHelper::partner();

    Livewire::test(CreateQuotation::class)
        ->fillForm([
            'partner_id'      => $partner->id,
            'date_order'      => now(),
            'validity_date'   => now()->addDays(30),
            'payment_term_id' => PaymentTerm::query()->value('id'),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Order::query()->where('partner_id', $partner->id)->value('currency_id'))->not->toBeNull();
});

it('keeps the chosen payment term when the customer has none', function () {
    FilamentHelper::actingAs(['view_any_sale_quotation', 'create_sale_quotation']);

    $partner = SaleHelper::partner();
    $partner->update(['property_payment_term_id' => null]);

    $paymentTerm = PaymentTerm::query()->value('id');

    Livewire::test(CreateQuotation::class)
        ->fillForm(['payment_term_id' => $paymentTerm])
        ->fillForm(['partner_id' => $partner->id])
        ->assertFormSet(['payment_term_id' => $paymentTerm])
        ->fillForm([
            'date_order'    => now(),
            'validity_date' => now()->addDays(30),
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Order::query()->where('partner_id', $partner->id)->value('payment_term_id'))->toBe($paymentTerm);
});

it('fills the payment term from the customer when the customer has one', function () {
    FilamentHelper::actingAs(['view_any_sale_quotation', 'create_sale_quotation']);

    $partner = SaleHelper::partner();
    $customerTerm = PaymentTerm::query()->orderByDesc('id')->first();
    $partner->update(['property_payment_term_id' => $customerTerm->id]);

    Livewire::test(CreateQuotation::class)
        ->fillForm(['payment_term_id' => PaymentTerm::query()->orderBy('id')->value('id')])
        ->fillForm(['partner_id' => $partner->id])
        ->assertFormSet(['payment_term_id' => $customerTerm->id]);
});

it('clears the payment term of the previous customer when the new customer has none', function () {
    FilamentHelper::actingAs(['view_any_sale_quotation', 'create_sale_quotation']);

    $termCustomer = SaleHelper::partner();
    $termCustomer->update(['property_payment_term_id' => PaymentTerm::query()->value('id')]);

    $noTermCustomer = Partner::factory()->create(['property_payment_term_id' => null]);

    Livewire::test(CreateQuotation::class)
        ->fillForm(['partner_id' => $termCustomer->id])
        ->assertFormSet(['payment_term_id' => $termCustomer->property_payment_term_id])
        ->fillForm(['partner_id' => $noTermCustomer->id])
        ->assertFormSet(['payment_term_id' => null]);
});

it('clears the payment term of a deleted previous customer when the new customer has none', function () {
    FilamentHelper::actingAs(['view_any_sale_quotation', 'create_sale_quotation']);

    $termCustomer = Partner::factory()->create();
    $termCustomer->forceFill(['property_payment_term_id' => PaymentTerm::query()->value('id')])->save();

    $noTermCustomer = Partner::factory()->create(['property_payment_term_id' => null]);

    $component = Livewire::test(CreateQuotation::class)
        ->fillForm(['partner_id' => $termCustomer->id])
        ->assertFormSet(['payment_term_id' => $termCustomer->property_payment_term_id]);

    $termCustomer->delete();

    $component->fillForm(['partner_id' => $noTermCustomer->id])
        ->assertFormSet(['payment_term_id' => null]);
});

it('clears the payment term of the previous customer when a new customer without one is created from the customer field', function () {
    FilamentHelper::actingAs(['view_any_sale_quotation', 'create_sale_quotation', 'create_partner_partner']);

    $termCustomer = SaleHelper::partner();
    $termCustomer->update(['property_payment_term_id' => PaymentTerm::query()->value('id')]);

    Livewire::test(CreateQuotation::class)
        ->fillForm(['partner_id' => $termCustomer->id])
        ->assertFormSet(['payment_term_id' => $termCustomer->property_payment_term_id])
        ->callAction(TestAction::make('createOption')->schemaComponent('partner_id'), data: [
            'account_type' => 'individual',
            'name'         => 'Inline Customer',
        ])
        ->assertHasNoActionErrors()
        ->assertFormSet(['payment_term_id' => null]);

    expect(Partner::query()->where('name', 'Inline Customer')->exists())->toBeTrue();
});
