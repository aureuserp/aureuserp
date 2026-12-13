# accounts HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::name('admin.api.v1.accounts.')->prefix('admin/api/v1/accounts')->middleware(['auth:sanctum'])->group(function () { Route::softDeletableApiResource('payment-terms', PaymentTermController::class);`
- `Route::apiResource('payment-terms.due-terms', PaymentDueTermController::class);`
- `Route::softDeletableApiResource('incoterms', IncotermController::class);`
- `Route::apiResource('accounts', AccountController::class);`
- `Route::apiResource('journals', JournalController::class);`
- `Route::apiResource('fiscal-positions', FiscalPositionController::class);`
- `Route::apiResource('cash-roundings', CashRoundingController::class);`
- `Route::apiResource('tax-groups', TaxGroupController::class);`
- `Route::apiResource('taxes', TaxController::class);`
- `Route::apiResource('categories', CategoryController::class);`
- `Route::softDeletableApiResource('products', ProductController::class);`
- `Route::softDeletableApiResource('products.variants', ProductVariantController::class);`
- `Route::softDeletableApiResource('customers', CustomerController::class);`
- `Route::softDeletableApiResource('vendors', VendorController::class);`
- `Route::apiResource('invoices', InvoiceController::class);`
- `Route::prefix('invoices/{id}')->name('invoices.')->group(function () { Route::post('confirm', [InvoiceController::class, 'confirm'])->name('confirm');`
- `Route::post('cancel', [InvoiceController::class, 'cancel'])->name('cancel');`
- `Route::post('pay', [InvoiceController::class, 'pay'])->name('pay');`
- `Route::post('reverse', [InvoiceController::class, 'reverse'])->name('reverse');`
- `Route::post('reset-to-draft', [InvoiceController::class, 'resetToDraft'])->name('reset-to-draft');`
- `Route::post('set-as-checked', [InvoiceController::class, 'setAsChecked'])->name('set-as-checked');`
- `Route::apiResource('credit-notes', CreditNoteController::class);`
- `Route::prefix('credit-notes/{id}')->name('credit-notes.')->group(function () { Route::post('confirm', [CreditNoteController::class, 'confirm'])->name('confirm');`
- `Route::post('cancel', [CreditNoteController::class, 'cancel'])->name('cancel');`
- `Route::post('pay', [CreditNoteController::class, 'pay'])->name('pay');`
- `Route::post('reset-to-draft', [CreditNoteController::class, 'resetToDraft'])->name('reset-to-draft');`
- `Route::post('set-as-checked', [CreditNoteController::class, 'setAsChecked'])->name('set-as-checked');`
- `Route::apiResource('bills', BillController::class);`
- `Route::prefix('bills/{id}')->name('bills.')->group(function () { Route::post('confirm', [BillController::class, 'confirm'])->name('confirm');`
- `Route::post('cancel', [BillController::class, 'cancel'])->name('cancel');`
- `Route::post('pay', [BillController::class, 'pay'])->name('pay');`
- `Route::post('reverse', [BillController::class, 'reverse'])->name('reverse');`
- `Route::post('reset-to-draft', [BillController::class, 'resetToDraft'])->name('reset-to-draft');`
- `Route::post('set-as-checked', [BillController::class, 'setAsChecked'])->name('set-as-checked');`
- `Route::apiResource('refunds', RefundController::class);`
- `Route::prefix('refunds/{id}')->name('refunds.')->group(function () { Route::post('confirm', [RefundController::class, 'confirm'])->name('confirm');`
- `Route::post('cancel', [RefundController::class, 'cancel'])->name('cancel');`
- `Route::post('pay', [RefundController::class, 'pay'])->name('pay');`
- `Route::post('reset-to-draft', [RefundController::class, 'resetToDraft'])->name('reset-to-draft');`
- `Route::post('set-as-checked', [RefundController::class, 'setAsChecked'])->name('set-as-checked');`

## Controllers and endpoint effects

### `AccountController`

- File: `src/Http/Controllers/API/V1/AccountController.php`
- Public methods:
  - `index()`
  - `store(AccountRequest $request)`
  - `show(string $id)`
  - `update(AccountRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `BillController`

- File: `src/Http/Controllers/API/V1/BillController.php`
- Public methods:
  - `index()`
  - `store(BillRequest $request)`
  - `show(string $id)`
  - `update(BillRequest $request, string $id)`
  - `destroy(string $id)`
  - `confirm(string $id)`
  - `cancel(string $id)`
  - `pay(MovePaymentRequest $request, string $id)`
  - `reverse(Request $request, string $id)`
  - `resetToDraft(string $id)`
  - `setAsChecked(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `CashRoundingController`

- File: `src/Http/Controllers/API/V1/CashRoundingController.php`
- Public methods:
  - `index()`
  - `store(CashRoundingRequest $request)`
  - `show(string $id)`
  - `update(CashRoundingRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `CategoryController`

- File: `src/Http/Controllers/API/V1/CategoryController.php`
- Public methods:
  - `index()`
  - `store(CategoryRequest $request)`
  - `show(string $id)`
  - `update(CategoryRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `Controller`

- File: `src/Http/Controllers/API/V1/Controller.php`
- Public endpoint methods: none detected.

### `CreditNoteController`

- File: `src/Http/Controllers/API/V1/CreditNoteController.php`
- Public methods:
  - `index()`
  - `store(InvoiceRequest $request)`
  - `show(string $id)`
  - `update(InvoiceRequest $request, string $id)`
  - `destroy(string $id)`
  - `confirm(string $id)`
  - `cancel(string $id)`
  - `pay(MovePaymentRequest $request, string $id)`
  - `resetToDraft(string $id)`
  - `setAsChecked(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `CustomerController`

- File: `src/Http/Controllers/API/V1/CustomerController.php`
- Public methods:
  - `index()`
  - `store(CustomerRequest $request)`
  - `show(string $id)`
  - `update(CustomerRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `FiscalPositionController`

- File: `src/Http/Controllers/API/V1/FiscalPositionController.php`
- Public methods:
  - `index()`
  - `store(FiscalPositionRequest $request)`
  - `show(string $id)`
  - `update(FiscalPositionRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `IncotermController`

- File: `src/Http/Controllers/API/V1/IncotermController.php`
- Public methods:
  - `index()`
  - `store(IncotermRequest $request)`
  - `show(string $id)`
  - `update(IncotermRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `InvoiceController`

- File: `src/Http/Controllers/API/V1/InvoiceController.php`
- Public methods:
  - `index()`
  - `store(InvoiceRequest $request)`
  - `show(string $id)`
  - `update(InvoiceRequest $request, string $id)`
  - `destroy(string $id)`
  - `confirm(string $id)`
  - `cancel(string $id)`
  - `pay(MovePaymentRequest $request, string $id)`
  - `reverse(Request $request, string $id)`
  - `resetToDraft(string $id)`
  - `setAsChecked(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `JournalController`

- File: `src/Http/Controllers/API/V1/JournalController.php`
- Public methods:
  - `index()`
  - `store(JournalRequest $request)`
  - `show(string $id)`
  - `update(JournalRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `PaymentDueTermController`

- File: `src/Http/Controllers/API/V1/PaymentDueTermController.php`
- Public methods:
  - `index(string $paymentTerm)`
  - `store(PaymentDueTermRequest $request, string $paymentTerm)`
  - `show(string $paymentTerm, string $paymentDueTerm)`
  - `update(PaymentDueTermRequest $request, string $paymentTerm, string $paymentDueTerm)`
  - `destroy(string $paymentTerm, string $paymentDueTerm)`
- Gate abilities: `view`, `update`

### `PaymentTermController`

- File: `src/Http/Controllers/API/V1/PaymentTermController.php`
- Public methods:
  - `index()`
  - `store(PaymentTermRequest $request)`
  - `show(string $id)`
  - `update(PaymentTermRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `ProductController`

- File: `src/Http/Controllers/API/V1/ProductController.php`
- Public methods:
  - `index()`
  - `store(ProductRequest $request)`
  - `show(string $id)`
  - `update(ProductRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `ProductVariantController`

- File: `src/Http/Controllers/API/V1/ProductVariantController.php`
- Public methods:
  - `index(string $product)`
  - `store(string $product)`
  - `show(string $product, string $variant)`
  - `update(ProductRequest $request, string $product, string $variant)`
  - `destroy(string $product, string $variant)`
  - `restore(string $product, string $variant)`
  - `forceDestroy(string $product, string $variant)`
- Gate abilities: `viewAny`, `update`, `view`, `delete`, `restore`, `forceDelete`

### `RefundController`

- File: `src/Http/Controllers/API/V1/RefundController.php`
- Public methods:
  - `index()`
  - `store(BillRequest $request)`
  - `show(string $id)`
  - `update(BillRequest $request, string $id)`
  - `destroy(string $id)`
  - `confirm(string $id)`
  - `cancel(string $id)`
  - `pay(MovePaymentRequest $request, string $id)`
  - `resetToDraft(string $id)`
  - `setAsChecked(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `TaxController`

- File: `src/Http/Controllers/API/V1/TaxController.php`
- Public methods:
  - `index()`
  - `store(TaxRequest $request)`
  - `show(string $id)`
  - `update(TaxRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `TaxGroupController`

- File: `src/Http/Controllers/API/V1/TaxGroupController.php`
- Public methods:
  - `index()`
  - `store(TaxGroupRequest $request)`
  - `show(string $id)`
  - `update(TaxGroupRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `VendorController`

- File: `src/Http/Controllers/API/V1/VendorController.php`
- Public methods:
  - `index()`
  - `store(VendorRequest $request)`
  - `show(string $id)`
  - `update(VendorRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

## Form Request writable fields

- `src/Http/Requests/AccountRequest.php`: `name`, `code`, `account_type`, `currency_id`, `note`, `deprecated`, `reconcile`, `non_trade`
- `src/Http/Requests/BillRequest.php`: rules are inherited/dynamic; inspect the class
- `src/Http/Requests/CashRoundingRequest.php`: `name`, `strategy`, `rounding_method`, `rounding`, `profit_account_id`, `loss_account_id`
- `src/Http/Requests/CategoryRequest.php`: `property_account_income_id`, `property_account_expense_id`, `property_account_down_payment_id`
- `src/Http/Requests/CustomerRequest.php`: `autopost_bills`, `ignore_abnormal_invoice_date`, `ignore_abnormal_invoice_amount`, `invoice_sending_method`, `invoice_edi_format_store`, `peppol_endpoint`, `peppol_eas`, `comment`, `property_account_payable_id`, `property_account_receivable_id`, `property_account_position_id`, `property_payment_term_id`, `property_supplier_payment_term_id`, `property_outbound_payment_method_line_id`, `property_inbound_payment_method_line_id`
- `src/Http/Requests/FiscalPositionRequest.php`: `name`, `company_id`, `country_id`, `country_group_id`, `zip_from`, `zip_to`, `notes`, `auto_reply`, `vat_required`, `foreign_vat`, `taxes`, `taxes.*.id`, `taxes.*.tax_source_id`, `taxes.*.tax_destination_id`, `accounts`, `accounts.*.id`, `accounts.*.account_source_id`, `accounts.*.account_destination_id`, `example`
- `src/Http/Requests/IncotermRequest.php`: `code`, `name`
- `src/Http/Requests/InvoiceRequest.php`: `partner_id`, `currency_id`, `journal_id`, `invoice_date`, `invoice_date_due`, `invoice_payment_term_id`, `fiscal_position_id`, `invoice_user_id`, `partner_bank_id`, `invoice_incoterm_id`, `invoice_cash_rounding_id`, `preferred_payment_method_line_id`, `reference`, `payment_reference`, `narration`, `incoterm_location`, `delivery_date`, `invoice_lines`, `invoice_lines.*.product_id`, `invoice_lines.*.quantity`, `invoice_lines.*.uom_id`, `invoice_lines.*.price_unit`, `invoice_lines.*.discount`, `invoice_lines.*.taxes`, `invoice_lines.*.taxes.*`, `invoice_lines.*.id`, `example`, `taxes`
- `src/Http/Requests/JournalRequest.php`: `name`, `code`, `type`, `company_id`, `currency_id`, `default_account_id`, `suspense_account_id`, `profit_account_id`, `loss_account_id`, `bank_account_id`, `color`, `show_on_dashboard`, `refund_order`, `payment_order`, `inbound_payment_method_lines`, `inbound_payment_method_lines.*.id`, `inbound_payment_method_lines.*.payment_method_id`, `inbound_payment_method_lines.*.name`, `inbound_payment_method_lines.*.payment_account_id`, `outbound_payment_method_lines`, `outbound_payment_method_lines.*.id`, `outbound_payment_method_lines.*.payment_method_id`, `outbound_payment_method_lines.*.name`, `outbound_payment_method_lines.*.payment_account_id`, `example`
- `src/Http/Requests/MovePaymentRequest.php`: `journal_id`, `payment_method_line_id`, `partner_bank_id`, `currency_id`, `payment_date`, `communication`, `installments_mode`, `amount`
- `src/Http/Requests/PaymentDueTermRequest.php`: `value`, `value_amount`, `delay_type`, `nb_days`, `days_next_month`
- `src/Http/Requests/PaymentTermRequest.php`: `name`, `company_id`, `note`
- `src/Http/Requests/ProductRequest.php`: `property_account_income_id`, `property_account_expense_id`, `image`, `service_type`, `sale_line_warn`, `expense_policy`, `invoice_policy`, `sale_line_warn_msg`, `sales_ok`, `purchase_ok`
- `src/Http/Requests/TaxGroupRequest.php`: `name`, `company_id`, `country_id`, `preceding_subtotal`
- `src/Http/Requests/TaxRequest.php`: `name`, `type_tax_use`, `amount_type`, `formula`, `tax_group_id`, `company_id`, `country_id`, `tax_scope`, `price_include_override`, `cash_basis_transition_account_id`, `description`, `invoice_label`, `invoice_legal_notes`, `tax_exigibility`, `is_active`, `include_base_amount`, `is_base_affected`, `analytic`, `invoice_repartition_lines`, `invoice_repartition_lines.*.id`, `invoice_repartition_lines.*.repartition_type`, `invoice_repartition_lines.*.factor_percent`, `invoice_repartition_lines.*.account_id`, `invoice_repartition_lines.*.use_in_tax_closing`, `refund_repartition_lines`, `refund_repartition_lines.*.id`, `refund_repartition_lines.*.repartition_type`, `refund_repartition_lines.*.factor_percent`, `refund_repartition_lines.*.account_id`, `refund_repartition_lines.*.use_in_tax_closing`, `amount`, `example`
- `src/Http/Requests/VendorRequest.php`: rules are inherited/dynamic; inspect the class

## JSON Resource fields

- `src/Http/Resources/V1/AccountResource.php`: `id`, `account_type`, `name`, `code`, `note`, `deprecated`, `reconcile`, `non_trade`, `currency_id`, `creator_id`, `created_at`, `updated_at`, `currency`, `creator`, `taxes`, `tags`, `journals`, `moveLines`, `companies`
- `src/Http/Resources/V1/BankStatementLineResource.php`: `id`, `created_at`, `updated_at`
- `src/Http/Resources/V1/BankStatementResource.php`: `id`, `company_id`, `journal_id`, `creator_id`, `name`, `reference`, `first_line_index`, `date`, `balance_start`, `balance_end`, `balance_end_real`, `is_completed`, `created_at`, `updated_at`, `company`, `journal`, `creator`
- `src/Http/Resources/V1/CashRoundingResource.php`: `id`, `name`, `strategy`, `rounding_method`, `rounding`, `profit_account_id`, `loss_account_id`, `creator_id`, `created_at`, `updated_at`, `creator`, `profitAccount`, `lossAccount`
- `src/Http/Resources/V1/CategoryResource.php`: `property_account_income_id`, `property_account_expense_id`, `property_account_down_payment_id`, `propertyAccountIncome`, `propertyAccountExpense`, `propertyAccountDownPayment`, `products`
- `src/Http/Resources/V1/FiscalPositionAccountResource.php`: `id`, `fiscal_position_id`, `company_id`, `account_source_id`, `account_destination_id`, `creator_id`, `created_at`, `updated_at`, `fiscalPosition`, `company`, `accountSource`, `accountDestination`, `creator`
- `src/Http/Resources/V1/FiscalPositionResource.php`: `id`, `company_id`, `country_id`, `country_group_id`, `creator_id`, `name`, `zip_from`, `zip_to`, `foreign_vat`, `notes`, `auto_reply`, `vat_required`, `sort`, `created_at`, `updated_at`, `company`, `country`, `countryGroup`, `creator`, `taxes`, `accounts`
- `src/Http/Resources/V1/FiscalPositionTaxResource.php`: `id`, `fiscal_position_id`, `company_id`, `tax_source_id`, `tax_destination_id`, `creator_id`, `created_at`, `updated_at`, `fiscalPosition`, `company`, `taxSource`, `taxDestination`, `creator`
- `src/Http/Resources/V1/FullReconcileResource.php`: `id`, `exchange_move_id`, `creator_id`, `created_at`, `updated_at`, `exchangeMove`, `creator`
- `src/Http/Resources/V1/IncotermResource.php`: `id`, `code`, `name`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `creator`
- `src/Http/Resources/V1/InvoiceResource.php`: `id`, `name`, `reference`, `state`, `move_type`, `payment_state`, `partner_id`, `currency_id`, `journal_id`, `company_id`, `invoice_date`, `invoice_date_due`, `date`, `invoice_payment_term_id`, `fiscal_position_id`, `invoice_user_id`, `partner_shipping_id`, `partner_bank_id`, `invoice_incoterm_id`, `invoice_cash_rounding_id`, `preferred_payment_method_line_id`, `invoice_origin`, `payment_reference`, `narration`, `incoterm_location`, `invoice_source_email`, `invoice_partner_display_name`, `campaign_id`, `source_id`, `medium_id`, `amount_untaxed`, `amount_tax`, `amount_total`, `amount_residual`, `invoice_currency_rate`, `is_move_sent`, `created_at`, `updated_at`, `partner`, `currency`, `journal`, `company`, `invoicePaymentTerm`, `fiscalPosition`, `invoiceUser`, `partnerShipping`, `partnerBank`, `invoiceIncoterm`, `invoiceCashRounding`, `paymentMethodLine`, `campaign`, `source`, `medium`, `creator`, `invoiceLines`
- `src/Http/Resources/V1/JournalResource.php`: `id`, `name`, `code`, `type`, `color`, `sort`, `show_on_dashboard`, `refund_order`, `payment_order`, `company_id`, `currency_id`, `default_account_id`, `suspense_account_id`, `profit_account_id`, `loss_account_id`, `bank_account_id`, `creator_id`, `created_at`, `updated_at`, `company`, `currency`, `defaultAccount`, `suspenseAccount`, `profitAccount`, `lossAccount`, `bankAccount`, `creator`, `inboundPaymentMethodLines`, `outboundPaymentMethodLines`
- `src/Http/Resources/V1/MoveLineResource.php`: `id`, `sort`, `move_id`, `journal_id`, `company_id`, `company_currency_id`, `reconcile_id`, `payment_id`, `tax_repartition_line_id`, `account_id`, `currency_id`, `partner_id`, `group_tax_id`, `tax_line_id`, `tax_group_id`, `statement_id`, `statement_line_id`, `product_id`, `uom_id`, `creator_id`, `move_name`, `parent_state`, `reference`, `name`, `matching_number`, `display_type`, `date`, `invoice_date`, `date_maturity`, `discount_date`, `analytic_distribution`, `debit`, `credit`, `balance`, `amount_currency`, `tax_base_amount`, `amount_residual`, `amount_residual_currency`, `quantity`, `price_unit`, `price_subtotal`, `price_total`, `discount`, `discount_amount_currency`, `discount_balance`, `is_imported`, `tax_tag_invert`, `reconciled`, `is_downpayment`, `full_reconcile_id`, `created_at`, `updated_at`, `move`, `journal`, `company`, `account`, `currency`, `companyCurrency`, `partner`, `groupTax`, `taxes`, `taxGroup`, `statement`, `statementLine`, `product`, `uom`, `creator`, `moveLines`, `payment`, `taxRepartitionLine`
- `src/Http/Resources/V1/MoveResource.php`: `id`, `sort`, `journal_id`, `company_id`, `campaign_id`, `tax_cash_basis_origin_move_id`, `auto_post_origin_id`, `origin_payment_id`, `secure_sequence_number`, `invoice_payment_term_id`, `partner_id`, `commercial_partner_id`, `partner_shipping_id`, `partner_bank_id`, `fiscal_position_id`, `currency_id`, `reversed_entry_id`, `invoice_user_id`, `invoice_incoterm_id`, `invoice_cash_rounding_id`, `preferred_payment_method_line_id`, `creator_id`, `sequence_prefix`, `access_token`, `name`, `reference`, `state`, `move_type`, `auto_post`, `inalterable_hash`, `payment_reference`, `qr_code_method`, `payment_state`, `invoice_source_email`, `invoice_partner_display_name`, `invoice_origin`, `incoterm_location`, `date`, `auto_post_until`, `invoice_date`, `invoice_date_due`, `delivery_date`, `sending_data`, `narration`, `invoice_currency_rate`, `amount_untaxed`, `amount_tax`, `amount_total`, `amount_residual`, `amount_untaxed_signed`, `amount_untaxed_in_currency_signed`, `amount_tax_signed`, `amount_total_signed`, `amount_total_in_currency_signed`, `amount_residual_signed`, `quick_edit_total_amount`, `is_storno`, `always_tax_exigible`, `checked`, `posted_before`, `made_sequence_gap`, `is_manually_modified`, `is_move_sent`, `source_id`, `medium_id`, `created_at`, `updated_at`, `campaign`, `journal`, `company`, `originPayment`, `taxCashBasisOriginMove`, `autoPostOrigin`, `invoicePaymentTerm`, `partner`, `commercialPartner`, `partnerShipping`, `partnerBank`, `fiscalPosition`, `currency`, `reversedEntry`, `invoiceUser`, `invoiceIncoterm`, `invoiceCashRounding`, `creator`, `source`, `medium`, `paymentMethodLine`
- `src/Http/Resources/V1/PartialReconcileResource.php`: `id`, `debit_move_id`, `credit_move_id`, `full_reconcile_id`, `exchange_move_id`, `debit_currency_id`, `credit_currency_id`, `company_id`, `creator_id`, `max_date`, `amount`, `debit_amount_currency`, `credit_amount_currency`, `created_at`, `updated_at`, `debitMove`, `creditMove`, `fullReconcile`, `exchangeMove`, `debitCurrency`, `creator`
- `src/Http/Resources/V1/PartnerResource.php`: `message_bounce`, `supplier_rank`, `customer_rank`, `invoice_warning`, `autopost_bills`, `credit_limit`, `ignore_abnormal_invoice_date`, `ignore_abnormal_invoice_amount`, `invoice_sending_method`, `invoice_edi_format_store`, `trust`, `invoice_warn_msg`, `debit_limit`, `peppol_endpoint`, `peppol_eas`, `sale_warn`, `comment`, `sale_warn_msg`, `property_account_payable_id`, `property_account_receivable_id`, `property_account_position_id`, `property_payment_term_id`, `property_supplier_payment_term_id`, `property_outbound_payment_method_line_id`, `property_inbound_payment_method_line_id`, `propertyAccountPayable`, `propertyAccountReceivable`, `propertyAccountPosition`, `propertyPaymentTerm`, `propertySupplierPaymentTerm`, `propertyOutboundPaymentMethodLine`, `propertyInboundPaymentMethodLine`
- `src/Http/Resources/V1/PaymentDueTermResource.php`: `id`, `value`, `value_amount`, `delay_type`, `nb_days`, `days_next_month`, `payment_id`, `creator_id`, `created_at`, `updated_at`, `paymentTerm`, `creator`
- `src/Http/Resources/V1/PaymentMethodLineResource.php`: `id`, `sort`, `payment_method_id`, `payment_account_id`, `journal_id`, `name`, `display_name`, `creator_id`, `created_at`, `updated_at`, `creator`, `paymentMethod`, `paymentAccount`, `journal`, `defaultAccount`
- `src/Http/Resources/V1/PaymentMethodResource.php`: `id`, `code`, `payment_type`, `name`, `creator_id`, `created_at`, `updated_at`, `creator`, `accountMovePayment`
- `src/Http/Resources/V1/PaymentResource.php`: `id`, `move_id`, `journal_id`, `company_id`, `partner_bank_id`, `paired_internal_transfer_payment_id`, `payment_method_line_id`, `payment_method_id`, `currency_id`, `partner_id`, `outstanding_account_id`, `destination_account_id`, `creator_id`, `name`, `state`, `payment_type`, `partner_type`, `memo`, `payment_reference`, `date`, `amount`, `amount_company_currency_signed`, `is_reconciled`, `is_matched`, `is_sent`, `payment_transaction_id`, `source_payment_id`, `payment_token_id`, `created_at`, `updated_at`, `move`, `journal`, `company`, `partnerBank`, `pairedInternalTransferPayment`, `paymentMethodLine`, `paymentMethod`, `currency`, `partner`, `outstandingAccount`, `destinationAccount`, `creator`, `invoices`
- `src/Http/Resources/V1/PaymentTermResource.php`: `id`, `name`, `note`, `company_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `company`, `creator`, `due_terms`
- `src/Http/Resources/V1/ProductResource.php`: `property_account_income_id`, `property_account_expense_id`, `image`, `service_type`, `sale_line_warn`, `expense_policy`, `invoice_policy`, `sale_line_warn_msg`, `sales_ok`, `purchase_ok`, `propertyAccountIncome`, `propertyAccountExpense`
- `src/Http/Resources/V1/RefundResource.php`: serialization is inherited/dynamic
- `src/Http/Resources/V1/TagResource.php`: `id`, `color`, `country_id`, `creator_id`, `applicability`, `name`, `tax_negate`, `created_at`, `updated_at`, `country`, `creator`
- `src/Http/Resources/V1/TaxGroupResource.php`: `id`, `name`, `preceding_subtotal`, `sort`, `company_id`, `country_id`, `creator_id`, `created_at`, `updated_at`, `company`, `country`, `creator`
- `src/Http/Resources/V1/TaxPartitionResource.php`: `id`, `account_id`, `tax_id`, `company_id`, `sort`, `repartition_type`, `document_type`, `use_in_tax_closing`, `factor_percent`, `creator_id`, `created_at`, `updated_at`, `creator`, `account`, `tax`, `company`
- `src/Http/Resources/V1/TaxResource.php`: `id`, `type_tax_use`, `tax_scope`, `amount_type`, `formula`, `price_include_override`, `tax_exigibility`, `name`, `description`, `invoice_label`, `invoice_legal_notes`, `amount`, `is_active`, `include_base_amount`, `is_base_affected`, `analytic`, `sort`, `company_id`, `tax_group_id`, `cash_basis_transition_account_id`, `country_id`, `creator_id`, `created_at`, `updated_at`, `company`, `tax_group`, `cash_basis_transition_account`, `country`, `creator`, `children_taxes`, `invoice_repartition_lines`, `refund_repartition_lines`
