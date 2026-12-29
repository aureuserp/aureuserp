<?php

use Webkul\Account\Enums\MoveState;
use Webkul\Account\Enums\PaymentType;
use Webkul\Account\Models\MoveLine;
use Webkul\Account\Models\Payment as AccountPayment;
use Webkul\Account\Models\PaymentMethodLine;
use Webkul\Partner\Models\Partner;
use Webkul\PointOfSale\Facades\PointOfSale;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../inventories/tests/Helpers/InventoryHelper.php';
require_once __DIR__.'/../../Helpers/PosHelper.php';

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('inventories');
    TestBootstrapHelper::ensurePluginInstalled('accounts');
    TestBootstrapHelper::ensurePluginInstalled('point-of-sale');

    InventoryHelper::actingAsAdmin();

    $this->warehouse = InventoryHelper::warehouse();
    $this->session = PosHelper::openSession($this->warehouse);
    $this->config = $this->session->config;
    $this->config->update(['invoice_journal_id' => PosHelper::saleJournal()->id]);
    $this->product = InventoryHelper::product(['price' => 100.0]);
    $this->bank = PosHelper::bankMethod(['outstanding_account_id' => PosHelper::incomeAccount()->id]);
    PaymentMethodLine::create(['name' => 'Manual Payment', 'payment_method_id' => 1, 'journal_id' => $this->bank->journal_id]);
    $this->config->paymentMethods()->attach($this->bank);
    $this->config->refresh();

    InventoryHelper::stockUp($this->product, $this->warehouse->lotStockLocation, 50);
});

function cardSale(float $amount = 100.0, array $overrides = [])
{
    return PointOfSale::syncOrder(PosHelper::orderPayload(
        test()->config,
        test()->session,
        [PosHelper::line(test()->product->id, 1, $amount)],
        [PosHelper::payment(test()->bank, $amount)],
        $overrides,
    ));
}

it('posts a payment in the bank journal for card takings when the session closes', function (): void {
    cardSale();

    PointOfSale::closeSessionWithAccounting($this->session->refresh());

    $payment = AccountPayment::query()->where('journal_id', $this->bank->journal_id)->firstOrFail();

    $lines = $payment->move->lines;

    expect($payment->move->journal_id)->toBe($this->bank->journal_id)
        ->and($payment->move->state)->toBe(MoveState::POSTED)
        ->and($payment->payment_type)->toBe(PaymentType::RECEIVE)
        ->and((float) $payment->amount)->toBe(100.0)
        ->and((float) $lines->firstWhere('account_id', $this->bank->outstanding_account_id)->debit)->toBe(100.0)
        ->and((float) $lines->firstWhere('account_id', $this->config->receivable_account_id)->credit)->toBe(100.0);
});

it('reconciles the intermediary account against the bank payment', function (): void {
    cardSale();

    $session = PointOfSale::closeSessionWithAccounting($this->session->refresh());

    $open = MoveLine::query()
        ->where('account_id', $this->config->receivable_account_id)
        ->where('reconciled', false)
        ->count();

    expect($session->move_id)->not->toBeNull()
        ->and($open)->toBe(0);
});

it('leaves outstanding receipts at the counted amount when the card is counted short', function (): void {
    cardSale();

    $session = PointOfSale::closeSessionWithAccounting($this->session->refresh(), null, null, null, [$this->bank->id => -10.0]);

    $outstanding = MoveLine::query()
        ->where('account_id', $this->bank->outstanding_account_id)
        ->where('move_id', '!=', $session->move_id)
        ->selectRaw('SUM(debit) - SUM(credit) as balance')
        ->value('balance');

    expect((float) $outstanding)->toBe(90.0);
});

it('pays out a net card refund with an outbound payment method line', function (): void {
    $outbound = PaymentMethodLine::create(['name' => 'Manual Refund', 'payment_method_id' => 2, 'journal_id' => $this->bank->journal_id]);

    PointOfSale::syncOrder(PosHelper::orderPayload(
        $this->config,
        $this->session,
        [PosHelper::line($this->product->id, -1, 100.0)],
        [PosHelper::payment($this->bank, -100.0)],
    ));

    PointOfSale::closeSessionWithAccounting($this->session->refresh());

    $payment = AccountPayment::query()->where('journal_id', $this->bank->journal_id)->firstOrFail();

    expect($payment->payment_type)->toBe(PaymentType::SEND)
        ->and($payment->payment_method_line_id)->toBe($outbound->id);
});

it('clears the intermediary account when a card order was invoiced', function (): void {
    $order = cardSale(100.0, ['partner_id' => Partner::factory()->create(['company_id' => PosHelper::company()->id])->id]);

    PointOfSale::invoiceOrder($order);

    PointOfSale::closeSessionWithAccounting($this->session->refresh());

    $balance = MoveLine::query()
        ->where('account_id', $this->config->receivable_account_id)
        ->where('reconciled', false)
        ->count();

    expect($balance)->toBe(0)
        ->and(AccountPayment::query()->where('journal_id', $this->bank->journal_id)->count())->toBe(1);
});
