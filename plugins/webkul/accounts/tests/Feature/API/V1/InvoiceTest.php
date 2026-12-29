<?php

use Webkul\Account\Contracts\PostingValidator;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Enums\MoveType;
use Webkul\Account\Enums\PostingError;
use Webkul\Account\Enums\PostingOperation;
use Webkul\Account\Exceptions\PostingRejectedException;
use Webkul\Account\Facades\Account as AccountFacade;
use Webkul\Account\Models\Invoice;
use Webkul\Account\Models\Journal;
use Webkul\Account\Models\Move;
use Webkul\Account\Models\Partner;
use Webkul\Account\Models\Product;
use Webkul\Account\Support\Posting\PostingContext;
use Webkul\Security\Enums\PermissionType;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\Currency;
use Webkul\Support\Models\UOM;

require_once __DIR__.'/../../../../../support/tests/Helpers/SecurityHelper.php';
require_once __DIR__.'/../../../../../support/tests/Helpers/TestBootstrapHelper.php';

const INVOICE_JSON_STRUCTURE = [
    'id',
    'partner_id',
    'currency_id',
    'journal_id',
    'invoice_date',
    'state',
];

const INVOICE_REQUIRED_FIELDS = [
    'partner_id',
    'currency_id',
    'journal_id',
    'invoice_date',
    'invoice_lines',
];

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('accounts');
    SecurityHelper::disableUserEvents();
});

afterEach(fn () => SecurityHelper::restoreUserEvents());

function actingAsInvoiceApiUser(array $permissions = []): User
{
    $user = SecurityHelper::authenticateWithPermissions($permissions);

    $user->forceFill([
        'resource_permission' => PermissionType::GLOBAL,
    ])->saveQuietly();

    return $user;
}

function invoiceRoute(string $action, mixed $invoice = null): string
{
    $name = "admin.api.v1.accounts.invoices.{$action}";

    return $invoice ? route($name, $invoice) : route($name);
}

function makeInvoiceLinePayload(array $overrides = []): array
{
    $product = Product::factory()->withAccounts()->create(['is_configurable' => false]);
    $uom = UOM::factory()->create();

    return array_merge([
        'product_id' => $product->id,
        'quantity'   => 1,
        'uom_id'     => $uom->id,
        'price_unit' => 100.00,
    ], $overrides);
}

function invoicePayload(int $lineCount = 1, array $overrides = []): array
{
    $currency = Currency::first() ?? Currency::factory()->create();
    $company = Company::factory()->create(['currency_id' => $currency->id]);
    $partner = Partner::factory()->withAccounts()->create();
    $journal = Journal::factory()->sale()->create(['currency_id' => $currency->id, 'company_id' => $company->id]);

    if (auth()->check()) {
        auth()->user()->forceFill(['default_company_id' => $company->id])->saveQuietly();
    }

    $payload = [
        'partner_id'       => $partner->id,
        'currency_id'      => $currency->id,
        'journal_id'       => $journal->id,
        'invoice_date'     => now()->format('Y-m-d'),
        'invoice_date_due' => now()->addDays(30)->format('Y-m-d'),
        'invoice_lines'    => collect(range(1, $lineCount))
            ->map(fn () => makeInvoiceLinePayload())
            ->all(),
    ];

    return array_replace_recursive($payload, $overrides);
}

// ── Authentication ─────────────────────────────────────────────────────────────

it('requires authentication to list invoices', function (): void {
    $this->getJson(invoiceRoute('index'))
        ->assertUnauthorized();
});

it('requires authentication to create an invoice', function (): void {
    $this->postJson(invoiceRoute('store'), [])
        ->assertUnauthorized();
});

// ── Authorization ──────────────────────────────────────────────────────────────

it('forbids listing invoices without permission', function (): void {
    actingAsInvoiceApiUser();

    $this->getJson(invoiceRoute('index'))
        ->assertForbidden();
});

it('forbids creating an invoice without permission', function (): void {
    actingAsInvoiceApiUser();

    $this->postJson(invoiceRoute('store'), invoicePayload())
        ->assertForbidden();
});

it('forbids updating an invoice without permission', function (): void {
    actingAsInvoiceApiUser();

    $invoice = Invoice::factory()->create();

    $this->patchJson(invoiceRoute('update', $invoice), [])
        ->assertForbidden();
});

it('forbids deleting an invoice without permission', function (): void {
    actingAsInvoiceApiUser();

    $invoice = Invoice::factory()->create();

    $this->deleteJson(invoiceRoute('destroy', $invoice))
        ->assertForbidden();
});

// ── Index ──────────────────────────────────────────────────────────────────────

it('lists invoices for authorized users', function (): void {
    actingAsInvoiceApiUser(['view_any_account_invoice']);

    Invoice::factory()->count(3)->create();

    $this->getJson(invoiceRoute('index'))
        ->assertOk()
        ->assertJsonStructure(['data', 'meta', 'links']);
});

it('only returns OUT_INVOICE type records in the invoice list', function (): void {
    actingAsInvoiceApiUser(['view_any_account_invoice']);

    Invoice::factory()->count(2)->create();
    Move::factory()->vendorBill()->count(2)->create();

    $response = $this->getJson(invoiceRoute('index'))
        ->assertOk();

    collect($response->json('data'))->each(function ($item): void {
        expect($item['move_type'] ?? MoveType::OUT_INVOICE->value)->toBe(MoveType::OUT_INVOICE->value);
    });
});

// ── Store ──────────────────────────────────────────────────────────────────────

it('creates an invoice with lines', function (): void {
    actingAsInvoiceApiUser(['create_account_invoice']);

    $payload = invoicePayload(lineCount: 2);

    $response = $this->postJson(invoiceRoute('store'), $payload);

    $response
        ->assertCreated()
        ->assertJsonPath('message', 'Invoice created successfully.')
        ->assertJsonPath('data.partner_id', $payload['partner_id'])
        ->assertJsonPath('data.state', MoveState::DRAFT->value)
        ->assertJsonStructure(['data' => INVOICE_JSON_STRUCTURE]);

    $invoiceId = $response->json('data.id');

    $this->assertDatabaseHas('accounts_account_moves', [
        'id'         => $invoiceId,
        'partner_id' => $payload['partner_id'],
        'move_type'  => MoveType::OUT_INVOICE->value,
        'state'      => MoveState::DRAFT->value,
    ]);
});

it('validates required fields when creating an invoice', function (string $field): void {
    actingAsInvoiceApiUser(['create_account_invoice']);

    $payload = invoicePayload();
    unset($payload[$field]);

    $this->postJson(invoiceRoute('store'), $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors([$field]);
})->with(INVOICE_REQUIRED_FIELDS);

it('validates that either invoice_date_due or invoice_payment_term_id is required', function (): void {
    actingAsInvoiceApiUser(['create_account_invoice']);

    $payload = invoicePayload();
    unset($payload['invoice_date_due']);

    $this->postJson(invoiceRoute('store'), $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['invoice_date_due']);
});

// ── Show ───────────────────────────────────────────────────────────────────────

it('shows an invoice for authorized users', function (): void {
    actingAsInvoiceApiUser(['view_account_invoice']);

    $invoice = Invoice::factory()->create();

    $this->getJson(invoiceRoute('show', $invoice))
        ->assertOk()
        ->assertJsonPath('data.id', $invoice->id)
        ->assertJsonStructure(['data' => INVOICE_JSON_STRUCTURE]);
});

it('returns 404 for a non-existent invoice', function (): void {
    actingAsInvoiceApiUser(['view_account_invoice']);

    $this->getJson(invoiceRoute('show', 999999))
        ->assertNotFound();
});

it('cannot show a bill via the invoices endpoint', function (): void {
    actingAsInvoiceApiUser(['view_account_invoice']);

    $bill = Move::factory()->vendorBill()->create();

    $this->getJson(invoiceRoute('show', $bill))
        ->assertNotFound();
});

// ── Update ─────────────────────────────────────────────────────────────────────

it('updates a draft invoice', function (): void {
    actingAsInvoiceApiUser(['update_account_invoice']);

    $invoice = Invoice::factory()->create();

    $this->patchJson(invoiceRoute('update', $invoice), ['reference' => 'REF-001'])
        ->assertOk()
        ->assertJsonPath('message', 'Invoice updated successfully.');

    $this->assertDatabaseHas('accounts_account_moves', [
        'id'        => $invoice->id,
        'reference' => 'REF-001',
    ]);
});

it('cannot update a posted invoice', function (): void {
    actingAsInvoiceApiUser(['update_account_invoice']);

    $invoice = Invoice::factory()->posted()->create();

    $this->patchJson(invoiceRoute('update', $invoice), ['reference' => 'REF-001'])
        ->assertUnprocessable()
        ->assertJsonPath('message', 'Cannot update a posted invoice.');
});

// ── Destroy ────────────────────────────────────────────────────────────────────

it('deletes a draft invoice', function (): void {
    actingAsInvoiceApiUser(['delete_account_invoice']);

    $invoice = Invoice::factory()->create();

    $this->deleteJson(invoiceRoute('destroy', $invoice))
        ->assertOk()
        ->assertJsonPath('message', 'Invoice deleted successfully.');

    $this->assertDatabaseMissing('accounts_account_moves', ['id' => $invoice->id]);
});

it('cannot delete a posted invoice', function (): void {
    actingAsInvoiceApiUser(['delete_account_invoice']);

    $invoice = Invoice::factory()->posted()->create();

    $this->deleteJson(invoiceRoute('destroy', $invoice))
        ->assertUnprocessable()
        ->assertJsonPath('message', 'Cannot delete a posted or cancelled invoice.');
});

// ── Confirm ────────────────────────────────────────────────────────────────────

it('rejects confirming a posted invoice', function (): void {
    actingAsInvoiceApiUser(['update_account_invoice']);

    $invoice = Invoice::factory()->posted()->create();

    $this->postJson(route('admin.api.v1.accounts.invoices.confirm', ['id' => $invoice->id]))
        ->assertUnprocessable()
        ->assertJsonPath('message', 'Only draft invoices can be confirmed.');
});

it('rejects confirming a cancelled invoice', function (): void {
    actingAsInvoiceApiUser(['update_account_invoice']);

    $invoice = Invoice::factory()->cancelled()->create();

    $this->postJson(route('admin.api.v1.accounts.invoices.confirm', ['id' => $invoice->id]))
        ->assertUnprocessable()
        ->assertJsonPath('message', 'Only draft invoices can be confirmed.');
});

// ── Cancel ─────────────────────────────────────────────────────────────────────

it('rejects cancelling a posted invoice', function (): void {
    actingAsInvoiceApiUser(['update_account_invoice']);

    $invoice = Invoice::factory()->posted()->create();

    $this->postJson(route('admin.api.v1.accounts.invoices.cancel', ['id' => $invoice->id]))
        ->assertUnprocessable()
        ->assertJsonPath('message', 'Only draft invoices can be cancelled.');
});

it('cancels a draft invoice', function (): void {
    actingAsInvoiceApiUser(['update_account_invoice']);

    $invoice = Invoice::factory()->create();

    $this->postJson(route('admin.api.v1.accounts.invoices.cancel', ['id' => $invoice->id]))
        ->assertOk()
        ->assertJsonPath('message', 'Invoice cancelled successfully.');
});

// ── Reset to Draft ─────────────────────────────────────────────────────────────

it('rejects resetting a draft invoice to draft', function (): void {
    actingAsInvoiceApiUser(['update_account_invoice']);

    $invoice = Invoice::factory()->create();

    $this->postJson(route('admin.api.v1.accounts.invoices.reset-to-draft', ['id' => $invoice->id]))
        ->assertUnprocessable()
        ->assertJsonPath('message', 'Only posted or cancelled invoices can be reset to draft.');
});

it('resets a cancelled invoice to draft', function (): void {
    actingAsInvoiceApiUser(['update_account_invoice']);

    $invoice = Invoice::factory()->cancelled()->create();

    $this->postJson(route('admin.api.v1.accounts.invoices.reset-to-draft', ['id' => $invoice->id]))
        ->assertOk()
        ->assertJsonPath('message', 'Invoice reset to draft successfully.')
        ->assertJsonPath('data.state', MoveState::DRAFT->value);
});

// ── Set As Checked ─────────────────────────────────────────────────────────────

it('rejects setting a draft invoice as checked', function (): void {
    actingAsInvoiceApiUser(['update_account_invoice']);

    $invoice = Invoice::factory()->create();

    $this->postJson(route('admin.api.v1.accounts.invoices.set-as-checked', ['id' => $invoice->id]))
        ->assertUnprocessable()
        ->assertJsonPath('message', 'Only non-draft and unchecked invoices can be marked as checked.');
});

it('rejects setting an already-checked invoice as checked', function (): void {
    actingAsInvoiceApiUser(['update_account_invoice']);

    $invoice = Invoice::factory()->posted()->create(['checked' => true]);

    $this->postJson(route('admin.api.v1.accounts.invoices.set-as-checked', ['id' => $invoice->id]))
        ->assertUnprocessable()
        ->assertJsonPath('message', 'Only non-draft and unchecked invoices can be marked as checked.');
});

// ── Reverse ────────────────────────────────────────────────────────────────────

it('rejects reversing a draft invoice', function (): void {
    actingAsInvoiceApiUser(['update_account_invoice']);

    $invoice = Invoice::factory()->create();

    $this->postJson(route('admin.api.v1.accounts.invoices.reverse', ['id' => $invoice->id]), [
        'reason'     => 'Reversal reason',
        'journal_id' => Journal::factory()->create()->id,
        'date'       => now()->format('Y-m-d'),
    ])->assertUnprocessable()
        ->assertJsonPath('message', 'Only posted invoices can be reversed.');
});

it('reverses a posted invoice into a linked draft credit note', function (): void {
    actingAsInvoiceApiUser(['create_account_invoice', 'update_account_invoice']);

    $invoiceId = $this->postJson(invoiceRoute('store'), invoicePayload())
        ->assertCreated()
        ->json('data.id');

    $this->postJson(invoiceRoute('confirm', $invoiceId))->assertOk();

    $this->postJson(invoiceRoute('reverse', $invoiceId), [
        'reason'     => 'Reversal reason',
        'journal_id' => Journal::factory()->create()->id,
        'date'       => now()->format('Y-m-d'),
    ])->assertCreated()
        ->assertJsonPath('data.state', MoveState::DRAFT->value)
        ->assertJsonPath('data.reversed_entry_id', $invoiceId);
});

it('returns 422 and keeps the invoice posted when a validator rejects the reversal', function (): void {
    actingAsInvoiceApiUser(['create_account_invoice', 'update_account_invoice']);

    $invoiceId = $this->postJson(invoiceRoute('store'), invoicePayload())
        ->assertCreated()
        ->json('data.id');

    $this->postJson(invoiceRoute('confirm', $invoiceId))->assertOk();

    AccountFacade::posting()->registerValidator(new class implements PostingValidator
    {
        public function validate(PostingContext $context): void
        {
            if ($context->operation === PostingOperation::REVERSE) {
                throw new PostingRejectedException('closed period');
            }
        }
    });

    $this->postJson(invoiceRoute('reverse', $invoiceId), [
        'reason'     => 'Reversal reason',
        'journal_id' => Journal::factory()->create()->id,
        'date'       => now()->format('Y-m-d'),
    ])->assertUnprocessable()
        ->assertJsonPath('message', __('accounts::system.posting.rejected-by-validator', ['reason' => 'closed period']))
        ->assertJsonPath('error', PostingError::REJECTED_BY_VALIDATOR->value);

    expect(Move::query()->where('reversed_entry_id', $invoiceId)->exists())->toBeFalse()
        ->and(Invoice::find($invoiceId)->state)->toBe(MoveState::POSTED);
});

it('returns 422 with the validator message and keeps the invoice draft when cancelling is rejected', function (): void {
    actingAsInvoiceApiUser(['create_account_invoice', 'update_account_invoice']);

    $invoiceId = $this->postJson(invoiceRoute('store'), invoicePayload())
        ->assertCreated()
        ->json('data.id');

    AccountFacade::posting()->registerValidator(new class implements PostingValidator
    {
        public function validate(PostingContext $context): void
        {
            if ($context->operation === PostingOperation::CANCEL) {
                throw new PostingRejectedException('closed period');
            }
        }
    });

    $this->postJson(invoiceRoute('cancel', $invoiceId))
        ->assertUnprocessable()
        ->assertJsonPath('message', __('accounts::system.posting.rejected-by-validator', ['reason' => 'closed period']))
        ->assertJsonPath('error', PostingError::REJECTED_BY_VALIDATOR->value);

    expect(Invoice::find($invoiceId)->state)->toBe(MoveState::DRAFT);
});

it('returns 422 with the validator message and keeps the invoice posted when reset to draft is rejected', function (): void {
    actingAsInvoiceApiUser(['create_account_invoice', 'update_account_invoice']);

    $invoiceId = $this->postJson(invoiceRoute('store'), invoicePayload())
        ->assertCreated()
        ->json('data.id');

    $this->postJson(invoiceRoute('confirm', $invoiceId))->assertOk();

    AccountFacade::posting()->registerValidator(new class implements PostingValidator
    {
        public function validate(PostingContext $context): void
        {
            if ($context->operation === PostingOperation::RESET_TO_DRAFT) {
                throw new PostingRejectedException('closed period');
            }
        }
    });

    $this->postJson(invoiceRoute('reset-to-draft', $invoiceId))
        ->assertUnprocessable()
        ->assertJsonPath('message', __('accounts::system.posting.rejected-by-validator', ['reason' => 'closed period']));

    expect(Invoice::find($invoiceId)->state)->toBe(MoveState::POSTED);
});

it('dates and references the credit note with the values chosen for the reversal', function (): void {
    actingAsInvoiceApiUser(['create_account_invoice', 'update_account_invoice']);

    $invoiceId = $this->postJson(invoiceRoute('store'), invoicePayload())
        ->assertCreated()
        ->json('data.id');

    $this->postJson(invoiceRoute('confirm', $invoiceId))->assertOk();

    $reversalId = $this->postJson(invoiceRoute('reverse', $invoiceId), [
        'reason'     => 'Damaged goods',
        'journal_id' => Move::find($invoiceId)->journal_id,
        'date'       => '2026-01-15',
    ])->assertCreated()
        ->json('data.id');

    $reversal = Move::find($reversalId);

    expect($reversal->date->toDateString())->toBe('2026-01-15')
        ->and($reversal->invoice_date->toDateString())->toBe('2026-01-15')
        ->and($reversal->reference)->toContain('Damaged goods');
});
