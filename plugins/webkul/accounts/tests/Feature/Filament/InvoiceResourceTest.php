<?php

use Illuminate\Database\Eloquent\Model;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Enums\MoveType;
use Webkul\Account\Enums\PaymentState;
use Webkul\Account\Enums\PaymentStatus;
use Webkul\Account\Enums\TypeTaxUse;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\CancelAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\ConfirmAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\PayAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\PreviewAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\PrintAndSendAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\ResetToDraftAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\ReverseAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Actions\SetAsCheckedAction;
use Webkul\Account\Filament\Resources\InvoiceResource\Pages\CreateInvoice;
use Webkul\Account\Filament\Resources\InvoiceResource\Pages\EditInvoice;
use Webkul\Account\Filament\Resources\InvoiceResource\Pages\ListInvoices;
use Webkul\Account\Livewire\InvoiceSummary;
use Webkul\Account\Mail\Invoice\Actions\InvoiceEmail;
use Webkul\Account\Models\Bill;
use Webkul\Account\Models\Invoice;
use Webkul\Account\Models\Move;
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

afterEach(fn () => Model::preventSilentlyDiscardingAttributes(false));

it('forbids listing invoices without permission', function () {
    FilamentHelper::actingAs([]);

    Livewire::test(ListInvoices::class)->assertForbidden();
});

it('lists invoices with their key columns for authorized users', function () {
    FilamentHelper::actingAs(['view_any_account_invoice']);

    Livewire::test(ListInvoices::class)
        ->assertOk()
        ->assertCanRenderTableColumn('name')
        ->assertCanRenderTableColumn('state');
});

it('renders the invoice create page', function () {
    FilamentHelper::actingAs(['view_any_account_invoice', 'create_account_invoice']);

    Livewire::test(CreateInvoice::class)->assertOk();
});

it('posts a draft invoice through the confirm action', function () {
    FilamentHelper::actingAs(['view_any_account_invoice', 'update_account_invoice']);

    $invoice = AccountHelper::invoice(MoveType::OUT_INVOICE);
    AccountHelper::productLine($invoice, AccountHelper::account('income'), qty: 2, priceUnit: 100);
    AccountHelper::compute($invoice);

    Livewire::test(EditInvoice::class, ['record' => $invoice->id])
        ->assertOk()
        ->assertActionExists(ConfirmAction::class)
        ->callAction(ConfirmAction::class);

    expect($invoice->refresh()->state)->toBe(MoveState::POSTED);
});

it('cancels a draft invoice through the cancel action', function () {
    FilamentHelper::actingAs(['view_any_account_invoice', 'update_account_invoice']);

    $invoice = AccountHelper::invoice(MoveType::OUT_INVOICE);

    Livewire::test(EditInvoice::class, ['record' => $invoice->id])
        ->assertOk()
        ->callAction(CancelAction::class);

    expect($invoice->refresh()->state)->toBe(MoveState::CANCEL);
});

function postedInvoiceRecord(): Move
{
    $invoice = AccountHelper::invoice(MoveType::OUT_INVOICE);

    AccountHelper::productLine($invoice, AccountHelper::account('income'), qty: 2, priceUnit: 100);

    return AccountHelper::post($invoice);
}

it('reverses a posted invoice into a credit note through the action', function () {
    FilamentHelper::actingAs(['view_any_account_invoice', 'update_account_invoice', 'create_account_credit::note']);

    $invoice = postedInvoiceRecord();

    Livewire::test(EditInvoice::class, ['record' => $invoice->id])
        ->assertOk()
        ->callAction(ReverseAction::class, data: [
            'reason'     => 'Test reversal',
            'journal_id' => $invoice->journal_id,
            'date'       => now(),
        ]);

    expect(
        Move::query()
            ->where('reversed_entry_id', $invoice->id)
            ->where('move_type', MoveType::OUT_REFUND)
            ->exists()
    )->toBeTrue();
});

it('offers print and send on a posted invoice but not on a cancelled one', function () {
    FilamentHelper::actingAs(['view_any_account_invoice', 'update_account_invoice']);

    $invoice = postedInvoiceRecord();

    Livewire::test(EditInvoice::class, ['record' => $invoice->id])
        ->assertActionVisible(PrintAndSendAction::class);

    $invoice->update(['state' => MoveState::CANCEL]);

    Livewire::test(EditInvoice::class, ['record' => $invoice->id])
        ->assertActionHidden(PrintAndSendAction::class);
});

it('resets a posted invoice to draft through the action', function () {
    FilamentHelper::actingAs(['view_any_account_invoice', 'update_account_invoice']);

    $invoice = postedInvoiceRecord();

    Livewire::test(EditInvoice::class, ['record' => $invoice->id])
        ->assertOk()
        ->callAction(ResetToDraftAction::class);

    expect($invoice->refresh()->state)->toBe(MoveState::DRAFT);
});

it('marks a posted invoice as checked through the action', function () {
    FilamentHelper::actingAs(['view_any_account_invoice', 'update_account_invoice']);

    $invoice = postedInvoiceRecord();

    Livewire::test(EditInvoice::class, ['record' => $invoice->id])
        ->assertOk()
        ->callAction(SetAsCheckedAction::class);

    expect($invoice->refresh()->checked)->toBeTrue();
});

it('registers a full payment and marks the invoice paid through the action', function () {
    FilamentHelper::actingAs(['view_any_account_invoice', 'update_account_invoice', 'create_account_payment']);

    AccountHelper::bankJournal();

    $invoice = postedInvoiceRecord();

    Livewire::test(EditInvoice::class, ['record' => $invoice->id])
        ->assertOk()
        ->assertActionVisible(PayAction::class)
        ->callAction(PayAction::class)
        ->assertActionHidden(PayAction::class);

    expect($invoice->refresh()->payment_state)->toBe(PaymentState::PAID);

    expect($invoice->matchedPayments)->toHaveCount(1);

    expect($invoice->matchedPayments->first()->state)->toBe(PaymentStatus::PAID);
});

it('shows the day of the month in the paid on date of the summary', function () {
    FilamentHelper::actingAs(['view_account_invoice', 'view_any_account_invoice']);

    $document = AccountHelper::invoice(MoveType::OUT_INVOICE);
    AccountHelper::productLine($document, AccountHelper::account('income'), qty: 1, priceUnit: 100);
    AccountHelper::post($document);
    AccountHelper::pay($document);

    $record = Invoice::query()->findOrFail($document->id);
    $date = $record->getReconciledPayments()['lines'][0]['date'];

    Livewire::test(InvoiceSummary::class, ['record' => $record])
        ->assertSee(__('accounts::filament/resources/invoice.summary.paid-on', ['date' => $date->format('M j, Y')]))
        ->assertDontSee($date->format('M D, Y'));
});

it('translates the month in the paid on date of the summary', function () {
    FilamentHelper::actingAs(['view_account_invoice', 'view_any_account_invoice']);

    $document = AccountHelper::invoice(MoveType::OUT_INVOICE);
    AccountHelper::productLine($document, AccountHelper::account('income'), qty: 1, priceUnit: 100);
    AccountHelper::post($document);
    AccountHelper::pay($document);

    $record = Invoice::query()->findOrFail($document->id);
    $date = $record->getReconciledPayments()['lines'][0]['date'];

    app()->setLocale('fr');

    Livewire::test(InvoiceSummary::class, ['record' => $record])
        ->assertSee('Payé le '.$date->translatedFormat('M j, Y'))
        ->assertDontSee($date->format('M j, Y'));
});

it('restricts payment actions in the summary to users who can update the document', function (MoveType $type, string $model, string $component, string $permission, string $account) {
    $editor = FilamentHelper::actingAs(["update_{$permission}"]);

    $document = AccountHelper::invoice($type);
    AccountHelper::productLine($document, AccountHelper::account($account), qty: 1, priceUnit: 100);
    AccountHelper::post($document);
    AccountHelper::pay($document);

    $record = $model::query()->findOrFail($document->id);
    $match = $record->getReconciledPayments()['lines'][0];

    $viewer = FilamentHelper::actingAs(["view_{$permission}", "view_any_{$permission}"]);

    Livewire::test($component, ['record' => $record])
        ->assertSee($match['ref'])
        ->assertDontSee(__('accounts::filament/resources/invoice.summary.actions.unreconcile.label'))
        ->assertActionHidden('unReconcile')
        ->call('mountAction', 'unReconcile', ['partial_id' => $match['partial_id']])
        ->assertSet('mountedActions', []);

    expect($record->refresh()->payment_state)->toBe(PaymentState::PAID);

    $this->actingAs($editor);

    Livewire::test($component, ['record' => $record])
        ->assertActionVisible('unReconcile')
        ->callAction('unReconcile', arguments: ['partial_id' => $match['partial_id']]);

    expect($record->refresh()->payment_state)->toBe(PaymentState::NOT_PAID);

    Livewire::test($component, ['record' => $record])
        ->callAction('unReconcile', arguments: ['partial_id' => $match['partial_id']])
        ->assertNotFound();

    $credit = $record->getReconcilablePayments()['lines'][0];

    $this->actingAs($viewer);

    Livewire::test($component, ['record' => $record])
        ->assertSee($credit['journal_name'])
        ->assertActionHidden('reconcile')
        ->call('mountAction', 'reconcile', ['lineId' => $credit['id']])
        ->assertSet('mountedActions', []);

    expect($record->refresh()->payment_state)->toBe(PaymentState::NOT_PAID);

    $this->actingAs($editor);

    Livewire::test($component, ['record' => $record])
        ->assertActionVisible('reconcile')
        ->callAction('reconcile', arguments: ['lineId' => $credit['id']]);

    expect($record->refresh()->payment_state)->toBe(PaymentState::PAID);

    Livewire::test($component, ['record' => $record])
        ->callAction('reconcile', arguments: ['lineId' => $credit['id']])
        ->assertNotFound();
})->with([
    'accounts invoice'   => [MoveType::OUT_INVOICE, Invoice::class, InvoiceSummary::class, 'account_invoice', 'income'],
    'accounts bill'      => [MoveType::IN_INVOICE, Bill::class, InvoiceSummary::class, 'account_bill', 'expense'],
    'invoicing invoice'  => [MoveType::OUT_INVOICE, Webkul\Invoice\Models\Invoice::class, Webkul\Invoice\Livewire\InvoiceSummary::class, 'invoice_invoice', 'income'],
    'accounting bill'    => [MoveType::IN_INVOICE, Webkul\Accounting\Models\Bill::class, Webkul\Accounting\Livewire\InvoiceSummary::class, 'accounting_bill', 'expense'],
    'point of sale'      => [MoveType::OUT_INVOICE, Webkul\PointOfSale\Models\Invoice::class, Webkul\Invoice\Livewire\InvoiceSummary::class, 'point_of_sale_order::invoice', 'income'],
    'sales invoice'      => [MoveType::OUT_INVOICE, Webkul\Sale\Models\Invoice::class, Webkul\Invoice\Livewire\InvoiceSummary::class, 'sale_order::invoice', 'income'],
    'purchase bill'      => [MoveType::IN_INVOICE, Webkul\Purchase\Models\Bill::class, Webkul\Invoice\Livewire\InvoiceSummary::class, 'purchase_vendor::bill', 'expense'],
]);

it('marks all payments paid once the invoice is fully paid in installments', function () {
    FilamentHelper::actingAs(['view_any_account_invoice', 'update_account_invoice', 'create_account_payment']);

    AccountHelper::bankJournal();

    $invoice = postedInvoiceRecord();

    Livewire::test(EditInvoice::class, ['record' => $invoice->id])
        ->assertOk()
        ->callAction(PayAction::class, data: ['amount' => 100]);

    $invoice->refresh();

    expect($invoice->payment_state)->toBe(PaymentState::PARTIAL);

    expect($invoice->matchedPayments->first()->state)->toBe(PaymentStatus::IN_PROCESS);

    Livewire::test(EditInvoice::class, ['record' => $invoice->id])
        ->assertOk()
        ->callAction(PayAction::class, data: ['amount' => 100]);

    $invoice->refresh();

    expect($invoice->payment_state)->toBe(PaymentState::PAID);

    expect($invoice->matchedPayments)->toHaveCount(2);

    $invoice->matchedPayments->each(
        fn ($payment) => expect($payment->state)->toBe(PaymentStatus::PAID)
    );
});

it('creates an invoice with a taxed product line through the create form with strict model writes', function () {
    FilamentHelper::actingAs(['view_any_account_invoice', 'create_account_invoice']);

    $partner = AccountHelper::partner();

    $product = AccountHelper::product();

    $tax = AccountHelper::tax(type: TypeTaxUse::SALE);

    Model::preventSilentlyDiscardingAttributes();

    Livewire::test(CreateInvoice::class)
        ->fillForm([
            'partner_id'   => $partner->id,
            'invoice_date' => now(),
            'journal_id'   => AccountHelper::saleJournal()->id,
            'currency_id'  => AccountHelper::currency()->id,
            'products'     => [
                [
                    'product_id' => $product->id,
                    'quantity'   => 2,
                    'uom_id'     => AccountHelper::unitsUom()->id,
                    'price_unit' => 100,
                    'discount'   => 0,
                    'taxes'      => [$tax->id],
                ],
            ],
        ])
        ->call('create')
        ->assertHasNoFormErrors();

    $line = Move::query()
        ->where('partner_id', $partner->id)
        ->where('move_type', MoveType::OUT_INVOICE)
        ->firstOrFail()
        ->invoiceLines()
        ->firstOrFail();

    expect($line->product_id)->toBe($product->id)
        ->and((float) $line->quantity)->toBe(2.0)
        ->and($line->taxes->pluck('id')->all())->toBe([$tax->id]);
});

it('stores the print and send invoice pdf on the private disk', function () {
    Storage::fake('public');
    Storage::fake('local');
    Mail::fake();

    FilamentHelper::actingAs(['view_any_account_invoice', 'update_account_invoice']);

    $invoice = postedInvoiceRecord();
    $invoice->partner->update(['email' => 'customer@example.com']);

    $component = Livewire::test(EditInvoice::class, ['record' => $invoice->id])
        ->mountAction(PrintAndSendAction::class);

    $files = (array) $component->get('mountedActions.0.data.files');
    $path = array_values($files)[0];

    expect(Storage::disk('local')->exists($path))->toBeTrue()
        ->and(Storage::disk('public')->allFiles())->toBe([])
        ->and($path)->not->toBe('pdfs/invoice-'.$invoice->created_at->format('d-m-Y').'.pdf');

    $component->callMountedAction()->assertHasNoActionErrors();

    $pdf = Storage::disk('local')->get($path);

    Mail::assertSent(InvoiceEmail::class, fn (InvoiceEmail $mail) => collect($mail->attachments())
        ->contains(fn (Attachment $attachment) => $attachment->as === basename($path)
            && $attachment->attachWith(fn () => null, fn ($data) => $data()) === $pdf));
});

it('downloads the previewed invoice pdf from the private disk', function () {
    Storage::fake('public');
    Storage::fake('local');

    FilamentHelper::actingAs(['view_any_account_invoice', 'update_account_invoice']);

    $invoice = postedInvoiceRecord();

    Livewire::test(EditInvoice::class, ['record' => $invoice->id])
        ->callAction([PreviewAction::class, 'print'])
        ->assertFileDownloaded();

    expect(Storage::disk('local')->allFiles('pdfs'))->toHaveCount(1)
        ->and(Storage::disk('public')->allFiles())->toBe([]);
});
