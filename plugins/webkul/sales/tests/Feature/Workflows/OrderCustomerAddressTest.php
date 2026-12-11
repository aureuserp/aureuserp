<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Webkul\Inventory\Enums\DeliveryStep;
use Webkul\Inventory\Enums\ReceptionStep;
use Webkul\Partner\Enums\AccountType;
use Webkul\Partner\Enums\AddressType;
use Webkul\Partner\Models\Partner;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../inventories/tests/Helpers/InventoryHelper.php';
require_once __DIR__.'/../../Helpers/SaleHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('inventories');
    TestBootstrapHelper::ensurePluginInstalled('sales');

    foreach (['inventories', 'sales'] as $plugin) {
        DB::table('plugins')->updateOrInsert(
            ['name' => $plugin],
            ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
        );
    }

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    SaleHelper::actingAsAdmin();
});

function customerAddress(Partner $customer, AddressType $type): Partner
{
    return Partner::factory()->create([
        'account_type' => AccountType::ADDRESS,
        'sub_type'     => $type,
        'parent_id'    => $customer->id,
    ]);
}

it('delivers to the new customer when the customer of a quotation changes', function () {
    $warehouse = InventoryHelper::warehouse(ReceptionStep::ONE_STEP, DeliveryStep::ONE_STEP);
    [$original, $replacement] = Partner::factory()->count(2)->create();

    $order = SaleHelper::order([
        'partner_id'          => $original->id,
        'partner_shipping_id' => $original->id,
        'partner_invoice_id'  => $original->id,
        'warehouse_id'        => $warehouse->id,
    ]);

    SaleHelper::line($order, SaleHelper::product(), 1, 100);

    $order->refresh()->update(['partner_id' => $replacement->id]);

    $order = SaleHelper::confirm($order);

    expect($order->partner_shipping_id)->toBe($replacement->id)
        ->and($order->partner_invoice_id)->toBe($replacement->id)
        ->and($order->operations()->sole()->partner_id)->toBe($replacement->id);
});

it('uses the delivery and invoice addresses of the new customer when the customer changes', function () {
    [$original, $replacement] = Partner::factory()->count(2)->create();
    $delivery = customerAddress($replacement, AddressType::DELIVERY);
    $invoice = customerAddress($replacement, AddressType::INVOICE);

    $order = SaleHelper::order([
        'partner_id'          => $original->id,
        'partner_shipping_id' => $original->id,
        'partner_invoice_id'  => $original->id,
    ]);

    $order->update(['partner_id' => $replacement->id]);

    expect($order->refresh()->partner_shipping_id)->toBe($delivery->id)
        ->and($order->partner_invoice_id)->toBe($invoice->id);
});

it('keeps the addresses chosen in the same save when the customer changes', function () {
    [$original, $replacement] = Partner::factory()->count(2)->create();
    customerAddress($replacement, AddressType::DELIVERY);
    $chosenDelivery = customerAddress($replacement, AddressType::DELIVERY);
    $chosenInvoice = customerAddress($replacement, AddressType::INVOICE);

    $order = SaleHelper::order([
        'partner_id'          => $original->id,
        'partner_shipping_id' => $original->id,
        'partner_invoice_id'  => $original->id,
    ]);

    $order->update([
        'partner_id'          => $replacement->id,
        'partner_shipping_id' => $chosenDelivery->id,
        'partner_invoice_id'  => $chosenInvoice->id,
    ]);

    expect($order->refresh()->partner_shipping_id)->toBe($chosenDelivery->id)
        ->and($order->partner_invoice_id)->toBe($chosenInvoice->id);
});

it('uses the delivery and invoice addresses of the customer on a new quotation', function () {
    $customer = Partner::factory()->create();
    $delivery = customerAddress($customer, AddressType::DELIVERY);
    $invoice = customerAddress($customer, AddressType::INVOICE);

    $order = SaleHelper::order([
        'partner_id'          => $customer->id,
        'partner_shipping_id' => null,
        'partner_invoice_id'  => null,
    ]);

    expect($order->refresh()->partner_shipping_id)->toBe($delivery->id)
        ->and($order->partner_invoice_id)->toBe($invoice->id);
});

it('keeps the addresses chosen when a quotation is created', function () {
    [$customer, $delivery, $invoice] = Partner::factory()->count(3)->create();

    $order = SaleHelper::order([
        'partner_id'          => $customer->id,
        'partner_shipping_id' => $delivery->id,
        'partner_invoice_id'  => $invoice->id,
    ]);

    expect($order->refresh()->partner_shipping_id)->toBe($delivery->id)
        ->and($order->partner_invoice_id)->toBe($invoice->id);
});
