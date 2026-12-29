<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Enums\MoveType;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\CancelAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\ConfirmAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\PayAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\ResetToDraftAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\ReverseAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\SetAsCheckedAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Pages\ViewInvoice;
use Webkul\Account\Models\Move;
use Webkul\PluginManager\Models\Plugin;
use Webkul\PluginManager\Package;
use Webkul\PointOfSale\Models\Invoice as PosInvoice;
use Webkul\Purchase\Models\Bill as PurchaseBill;
use Webkul\Sale\Models\Invoice as SaleInvoice;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../Helpers/AccountHelper.php';

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('accounts');

    DB::table('plugins')->updateOrInsert(
        ['name' => 'accounts'],
        ['is_installed' => true, 'is_active' => true, 'updated_at' => now()],
    );

    Package::$plugins = Plugin::all()->keyBy('name');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');
});

function postedInvoiceForActions(): Move
{
    $invoice = AccountHelper::invoice(MoveType::OUT_INVOICE);
    AccountHelper::productLine($invoice, AccountHelper::account('income'), qty: 2, priceUnit: 100);

    return AccountHelper::post($invoice);
}

it('hides the draft invoice actions from a view-only user and refuses a crafted confirm', function (): void {
    FilamentHelper::actingAs(['view_any_account_invoice', 'view_account_invoice']);

    $invoice = AccountHelper::invoice(MoveType::OUT_INVOICE);
    AccountHelper::productLine($invoice, AccountHelper::account('income'), qty: 2, priceUnit: 100);
    AccountHelper::compute($invoice);

    Livewire::test(ViewInvoice::class, ['record' => $invoice->id])
        ->assertActionHidden(ConfirmAction::class)
        ->assertActionHidden(CancelAction::class)
        ->call('mountAction', ConfirmAction::getDefaultName())
        ->call('callMountedAction');

    expect($invoice->refresh()->state)->toBe(MoveState::DRAFT);
});

it('hides the posted invoice actions from a view-only user and refuses a crafted reset', function (): void {
    FilamentHelper::actingAs(['view_any_account_invoice', 'view_account_invoice']);

    AccountHelper::bankJournal();

    $invoice = postedInvoiceForActions();

    Livewire::test(ViewInvoice::class, ['record' => $invoice->id])
        ->assertActionHidden(PayAction::class)
        ->assertActionHidden(ReverseAction::class)
        ->assertActionHidden(ResetToDraftAction::class)
        ->assertActionHidden(SetAsCheckedAction::class)
        ->call('mountAction', ResetToDraftAction::getDefaultName())
        ->call('callMountedAction');

    expect($invoice->refresh()->state)->toBe(MoveState::POSTED);
});

it('offers pay and credit note only to a user who may create payments and credit notes', function (): void {
    FilamentHelper::actingAs(['view_any_account_invoice', 'view_account_invoice', 'update_account_invoice']);

    AccountHelper::bankJournal();

    $invoice = postedInvoiceForActions();

    Livewire::test(ViewInvoice::class, ['record' => $invoice->id])
        ->assertActionVisible(ResetToDraftAction::class)
        ->assertActionHidden(PayAction::class)
        ->assertActionHidden(ReverseAction::class);
});

it('offers confirm and cancel on an app invoice page to a user who may update its invoices', function (string $model, string $permission, string $account): void {
    FilamentHelper::actingAs([$permission]);

    $invoice = AccountHelper::invoice($account === 'expense' ? MoveType::IN_INVOICE : MoveType::OUT_INVOICE);
    AccountHelper::productLine($invoice, AccountHelper::account($account), qty: 1, priceUnit: 100);

    $record = $model::findOrFail($invoice->id);

    expect(ConfirmAction::make()->record($record)->isVisible())->toBeTrue()
        ->and(CancelAction::make()->record($record)->isVisible())->toBeTrue();

    FilamentHelper::actingAs([]);

    expect(ConfirmAction::make()->record($record)->isVisible())->toBeFalse();
})->with([
    'point of sale' => [PosInvoice::class, 'update_point_of_sale_order::invoice', 'income'],
    'sales'         => [SaleInvoice::class, 'update_sale_order::invoice', 'income'],
    'purchase'      => [PurchaseBill::class, 'update_purchase_vendor::bill', 'expense'],
]);

it('offers pay to a user who may create payments in the invoicing or accounting app', function (string $permission): void {
    FilamentHelper::actingAs(['view_any_account_invoice', 'view_account_invoice', $permission]);

    AccountHelper::bankJournal();

    $invoice = postedInvoiceForActions();

    Livewire::test(ViewInvoice::class, ['record' => $invoice->id])
        ->assertActionVisible(PayAction::class);
})->with([
    'invoicing'  => ['create_invoice_payment'],
    'accounting' => ['create_accounting_payment'],
]);
