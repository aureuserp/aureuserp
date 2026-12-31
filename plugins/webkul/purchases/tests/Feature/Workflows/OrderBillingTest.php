<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Enums\MoveType;
use Webkul\Account\Enums\TypeTaxUse;
use Webkul\Inventory\Facades\Inventory;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;
use Webkul\Purchase\Enums\OrderInvoiceStatus;
use Webkul\Purchase\Models\Order;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../inventories/tests/Helpers/InventoryHelper.php';
require_once __DIR__.'/../../../../accounts/tests/Helpers/AccountHelper.php';
require_once __DIR__.'/../../Helpers/PurchaseHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('inventories');
    TestBootstrapHelper::ensurePluginInstalled('purchases');
    TestBootstrapHelper::ensurePluginInstalled('accounts');

    foreach (['inventories', 'purchases', 'accounts'] as $plugin) {
        DB::table('plugins')->updateOrInsert(
            ['name' => $plugin],
            ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
        );
    }

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    PurchaseHelper::actingAsAdmin();

    $this->warehouse = InventoryHelper::warehouse();
    $this->product = PurchaseHelper::product();
});

it('marks a received purchase order as to invoice', function () {
    $order = PurchaseHelper::confirmedOrder($this->warehouse, $this->product, qty: 5);
    PurchaseHelper::receiveChain($order);

    expect($order->refresh()->invoice_status)->toBe(OrderInvoiceStatus::TO_INVOICED);
});

it('marks the order invoiced once a bill is created and posted', function () {
    $order = PurchaseHelper::confirmedOrder($this->warehouse, $this->product, qty: 5);
    PurchaseHelper::receiveChain($order);
    $line = $order->refresh()->lines->first();

    $bill = PurchaseHelper::createBill($order);
    PurchaseHelper::postBill($bill);

    expect($order->refresh()->invoice_status)->toBe(OrderInvoiceStatus::INVOICED)
        ->and((float) $line->refresh()->qty_invoiced)->toBe(5.0);
});

it('returns the order to invoice when its bill is cancelled', function () {
    $order = PurchaseHelper::confirmedOrder($this->warehouse, $this->product, qty: 5);
    PurchaseHelper::receiveChain($order);
    $line = $order->refresh()->lines->first();
    $bill = PurchaseHelper::createBill($order);
    PurchaseHelper::postBill($bill);

    PurchaseHelper::cancelBill($bill);

    expect($bill->refresh()->state)->toBe(MoveState::CANCEL)
        ->and((float) $line->refresh()->qty_invoiced)->toBe(0.0)
        ->and($order->refresh()->invoice_status)->toBe(OrderInvoiceStatus::TO_INVOICED);
});

it('re-bills the order when a cancelled bill is reset to draft', function () {
    $order = PurchaseHelper::confirmedOrder($this->warehouse, $this->product, qty: 5);
    PurchaseHelper::receiveChain($order);
    $line = $order->refresh()->lines->first();
    $bill = PurchaseHelper::createBill($order);
    PurchaseHelper::postBill($bill);
    PurchaseHelper::cancelBill($bill);

    PurchaseHelper::resetBillToDraft($bill);

    expect((float) $line->refresh()->qty_invoiced)->toBe(5.0)
        ->and($order->refresh()->invoice_status)->toBe(OrderInvoiceStatus::INVOICED);
});

it('nets the billed quantity down when the bill is reversed into a refund', function () {
    $order = PurchaseHelper::confirmedOrder($this->warehouse, $this->product, qty: 5);
    PurchaseHelper::receiveChain($order);
    $line = $order->refresh()->lines->first();
    $bill = PurchaseHelper::createBill($order);
    PurchaseHelper::postBill($bill);

    $refund = PurchaseHelper::reverseBill($bill);
    PurchaseHelper::postBill($refund);

    expect($refund->refresh()->move_type)->toBe(MoveType::IN_REFUND)
        ->and((float) $line->refresh()->qty_invoiced)->toBe(0.0)
        ->and($order->refresh()->invoice_status)->toBe(OrderInvoiceStatus::TO_INVOICED);
});

it('nets the billed quantity down when a received quantity is returned and refunded', function () {
    $order = PurchaseHelper::confirmedOrder($this->warehouse, $this->product, qty: 10);
    PurchaseHelper::receiveChain($order);
    $line = $order->refresh()->lines->first();

    $bill = PurchaseHelper::createBill($order);
    PurchaseHelper::postBill($bill);

    $receipt = $order->refresh()->operations->first();
    $receiptMove = $receipt->moves->first();
    $return = Inventory::createReturn($receipt, [$receiptMove->id => 4]);
    Inventory::completeTransfer($return->refresh());

    expect($order->refresh()->invoice_status)->toBe(OrderInvoiceStatus::TO_INVOICED);

    $refund = PurchaseHelper::createBill($order);
    PurchaseHelper::postBill($refund);

    expect($refund->refresh()->move_type)->toBe(MoveType::IN_REFUND)
        ->and((float) $line->refresh()->qty_invoiced)->toBe(6.0)
        ->and($order->refresh()->invoice_status)->toBe(OrderInvoiceStatus::INVOICED);
});

/**
 * Orders both products, bills the first receipt, returns part of the second product
 * and then receives the rest of the first one.
 */
function orderWithReturnAndBackorder($test, float $firstPrice, float $secondPrice, float $returned, array $taxes = []): Order
{
    $order = PurchaseHelper::order(['operation_type_id' => $test->warehouse->in_type_id]);

    PurchaseHelper::line($order, $test->product, 10, $firstPrice, taxes: $taxes);
    PurchaseHelper::line($order, PurchaseHelper::product(), 10, $secondPrice, taxes: $taxes);

    $order = PurchaseHelper::confirm($order);

    $receipt = PurchaseHelper::readyReceipt($order);
    $receipt->moves->firstWhere('product_id', $test->product->id)->update(['quantity' => 5]);
    Inventory::completeTransfer($receipt->refresh());

    PurchaseHelper::postBill(PurchaseHelper::createBill($order));

    $returnedMove = $receipt->refresh()->moves->firstWhere('product_id', '!=', $test->product->id);
    $return = Inventory::createReturn($receipt, [$returnedMove->id => $returned]);
    Inventory::completeTransfer($return->refresh());

    Inventory::completeTransfer(InventoryHelper::backorderOf($receipt)->refresh());

    return $order->refresh();
}

it('credits returned goods on the bill for the goods still to bill', function () {
    $order = orderWithReturnAndBackorder($this, firstPrice: 25, secondPrice: 2, returned: 3);

    expect($order->lines->map(fn ($line) => (float) $line->qty_to_invoice)->all())->toBe([5.0, -3.0]);

    $bill = PurchaseHelper::postBill(PurchaseHelper::createBill($order))->refresh();
    $order->refresh();

    expect($bill->move_type)->toBe(MoveType::IN_INVOICE)
        ->and($bill->state)->toBe(MoveState::POSTED)
        ->and((float) $bill->amount_total)->toBe(119.0)
        ->and($order->lines->map(fn ($line) => (float) $line->qty_invoiced)->all())->toBe([10.0, 7.0])
        ->and($order->invoice_status)->toBe(OrderInvoiceStatus::INVOICED);
});

it('takes the tax on returned goods off the bill', function () {
    $tax = AccountHelper::taxWithAccounts(10, type: TypeTaxUse::PURCHASE);
    $order = orderWithReturnAndBackorder($this, firstPrice: 25, secondPrice: 2, returned: 3, taxes: [$tax]);

    $bill = PurchaseHelper::postBill(PurchaseHelper::createBill($order))->refresh();

    expect((float) $bill->amount_untaxed)->toBe(119.0)
        ->and((float) $bill->amount_tax)->toBe(11.9)
        ->and((float) $bill->amount_total)->toBe(130.9);
});

it('makes a refund when the returned goods are worth more than the goods still to bill', function () {
    $order = orderWithReturnAndBackorder($this, firstPrice: 2, secondPrice: 25, returned: 3, taxes: [AccountHelper::taxWithAccounts(10, type: TypeTaxUse::PURCHASE)]);

    expect((float) $order->qty_to_invoice)->toBe(2.0);

    $refund = PurchaseHelper::postBill(PurchaseHelper::createBill($order))->refresh();
    $order->refresh();

    expect($refund->move_type)->toBe(MoveType::IN_REFUND)
        ->and($refund->state)->toBe(MoveState::POSTED)
        ->and((float) $refund->amount_untaxed)->toBe(65.0)
        ->and((float) $refund->amount_tax)->toBe(6.5)
        ->and((float) $refund->amount_total)->toBe(71.5)
        ->and($order->lines->map(fn ($line) => (float) $line->qty_invoiced)->all())->toBe([10.0, 7.0])
        ->and($order->invoice_status)->toBe(OrderInvoiceStatus::INVOICED);
});

it('makes a refund for returned goods that cost nothing', function () {
    $order = PurchaseHelper::confirmedOrder($this->warehouse, $this->product, qty: 10, price: 0);
    PurchaseHelper::receiveChain($order);
    PurchaseHelper::postBill(PurchaseHelper::createBill($order));

    $receipt = $order->refresh()->operations->first();
    $return = Inventory::createReturn($receipt, [$receipt->moves->first()->id => 4]);
    Inventory::completeTransfer($return->refresh());

    $refund = PurchaseHelper::createBill($order);

    expect($refund->move_type)->toBe(MoveType::IN_REFUND)
        ->and((float) $order->refresh()->lines->first()->qty_invoiced)->toBe(6.0);
});

it('assigns a bill number when creating a bill from a purchase order', function () {
    $order = PurchaseHelper::confirmedOrder($this->warehouse, $this->product, qty: 5);
    PurchaseHelper::receiveChain($order);

    $bill = PurchaseHelper::createBill($order);

    expect($bill->refresh()->name)->not->toBeNull()
        ->and($bill->name)->not->toBe('');
});
