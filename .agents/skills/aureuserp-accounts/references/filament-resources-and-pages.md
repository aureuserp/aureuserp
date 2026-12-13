# accounts Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `AccountResource`

- File: `src/Filament/Resources/AccountResource.php`
- Model: `Account::class`
- Registered pages/routes:
  - `index` -> `ManageAccounts` at `/`
- Form/table/infolist fields discovered: `TextInput: code`, `TextInput: name`, `Select: account_type`, `Select: parent_id`, `Select: invoices_account_tax`, `Select: invoices_account_account_tags`, `Select: invoices_account_journals`, `Select: currency_id`, `Select: companies`, `Toggle: deprecated`, `Toggle: reconcile`, `Toggle: non_trade`, `TextEntry: code`, `TextEntry: name`, `TextEntry: account_type`, `TextEntry: parent.name`, `TextEntry: children.name`, `TextEntry: taxes.name`, `TextEntry: tags.name`, `TextEntry: journals.name`, `TextEntry: currency.name`, `IconEntry: deprecated`, `IconEntry: reconcile`, `IconEntry: non_trade`, `TextColumn: code`, `TextColumn: name`, `TextColumn: account_type`, `TextColumn: parent.name`, `IconColumn: reconcile`, `TextColumn: currency.name`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/AccountResource/Pages/ManageAccounts.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/AccountResource/Schemas/AccountForm.php`
  - `src/Filament/Resources/AccountResource/Schemas/AccountInfolist.php`
  - `src/Filament/Resources/AccountResource/Tables/AccountsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `AccountTagResource`

- File: `src/Filament/Resources/AccountTagResource.php`
- Model: `Tag::class`
- Registered pages/routes:
  - `index` -> `ListAccountTags` at `/`
- Form/table/infolist fields discovered: `ColorPicker: color`, `Select: country_id`, `Select: applicability`, `TextInput: name`, `Toggle: tax_negate`, `TextEntry: name`, `TextEntry: color`, `TextEntry: applicability`, `TextEntry: country.name`, `IconEntry: tax_negate`, `ColorColumn: color`, `TextColumn: country.name`, `TextColumn: creator.name`, `TextColumn: applicability`, `TextColumn: name`, `IconColumn: tax_negate`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/AccountTagResource/Pages/ListAccountTags.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/AccountTagResource/Schemas/AccountTagForm.php`
  - `src/Filament/Resources/AccountTagResource/Schemas/AccountTagInfolist.php`
  - `src/Filament/Resources/AccountTagResource/Tables/AccountTagsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `BankAccountResource`

- File: `src/Filament/Resources/BankAccountResource.php`
- Model: inherited/dynamic
- Registered pages/routes:
  - `index` -> `ListBankAccounts` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Resources/BankAccountResource/Pages/ListBankAccounts.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `BillResource`

- File: `src/Filament/Resources/BillResource.php`
- Model: `Bill::class`
- Registered pages/routes:
  - `index` -> `ListBills` at `/`
  - `create` -> `CreateBill` at `/create`
  - `edit` -> `EditBill` at `/{record}/edit`
  - `view` -> `ViewBill` at `/{record}`
- Form/table/infolist fields discovered: `Hidden: move_type`, `Select: partner_id`, `TextInput: reference`, `DatePicker: invoice_date`, `DatePicker: date`, `TextInput: payment_reference`, `Select: partner_bank_id`, `DatePicker: invoice_date_due`, `Select: invoice_payment_term_id`, `Select: journal_id`, `Select: currency_id`, `Select: company_id`, `Select: invoice_incoterm_id`, `TextInput: incoterm_location`, `Select: preferred_payment_method_line_id`, `Select: fiscal_position_id`, `Select: invoice_cash_rounding_id`, `Toggle: checked`, `RichEditor: narration`, `Repeater: products`, `Select: product_id`, `TextInput: quantity`, `Select: uom_id`, `TextInput: price_unit`, `TextInput: discount`, `Select: taxes`, `TextInput: price_subtotal`, `Hidden: product_uom_qty`, `Hidden: price_tax`, `Hidden: price_total`, `TextEntry: payment_state`, `TextEntry: name`, `TextEntry: partner.name`, `TextEntry: reference`, `TextEntry: invoice_partner_display_name`, `TextEntry: invoice_date`, `TextEntry: date`, `TextEntry: payment_reference`, `TextEntry: partnerBank.account_number`, `TextEntry: invoice_date_due`, `TextEntry: invoicePaymentTerm.name`, `TextEntry: journal.name`, `TextEntry: currency.name`, `TextEntry: quantity`, `TextEntry: uom`, `TextEntry: price_unit`, `TextEntry: discount`, `TextEntry: taxes`, `TextEntry: price_subtotal`, `TextEntry: account`, `TextEntry: partner`, `TextEntry: currency`, `TextEntry: date_maturity`, `TextEntry: debit`, `TextEntry: credit`, `TextEntry: company.name`, `TextEntry: invoiceIncoterm.name`, `TextEntry: incoterm_location`, `TextEntry: fiscalPosition.name`, `TextEntry: cashRounding.name`, `TextEntry: paymentMethodLine.display_name`, `IconEntry: checked`, `TextEntry: narration`, `TextColumn: name`, `TextColumn: state`, `TextColumn: invoice_partner_display_name`, `TextColumn: invoice_date`, `TextColumn: invoice_date_due`, `TextColumn: amount_untaxed_in_currency_signed`, `TextColumn: amount_tax_signed`, `TextColumn: amount_total_in_currency_signed`, `TextColumn: amount_residual_signed`, `TextColumn: payment_state`, `IconColumn: checked`, `TextColumn: date`, `TextColumn: invoice_origin`, `TextColumn: reference`, `TextColumn: invoiceUser.name`, `TextColumn: currency.name`
- Actions discovered: `ChatterAction`, `PreviewAction`, `PayAction`, `ConfirmAction`, `CancelAction`, `SetAsCheckedAction`, `ReverseAction`, `ResetToDraftAction`, `DeleteAction`, `CreateAction`, `ViewAction`, `EditAction`, `Action: payment_state`, `ActivityTableAction`, `DeleteBulkAction`, `ExportAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `PreviewAction` - inspect the configured callback and target records before changing it.
  - `PayAction` - inspect the configured callback and target records before changing it.
  - `ConfirmAction` - inspect the configured callback and target records before changing it.
  - `CancelAction` - inspect the configured callback and target records before changing it.
  - `SetAsCheckedAction` - inspect the configured callback and target records before changing it.
  - `ReverseAction` - inspect the configured callback and target records before changing it.
  - `ResetToDraftAction` - inspect the configured callback and target records before changing it.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `Action: payment_state` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ExportAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/BillResource/Pages/CreateBill.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/BillResource/Pages/EditBill.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/BillResource/Pages/ListBills.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/BillResource/Pages/ManagePayments.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/BillResource/Pages/ViewBill.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/BillResource/Schemas/BillForm.php`
  - `src/Filament/Resources/BillResource/Schemas/BillInfolist.php`
  - `src/Filament/Resources/BillResource/Tables/BillsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `CashRoundingResource`

- File: `src/Filament/Resources/CashRoundingResource.php`
- Model: `CashRounding::class`
- Registered pages/routes:
  - `index` -> `ListCashRoundings` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: rounding`, `Select: strategy`, `Select: rounding_method`, `Select: profit_account_id`, `Select: loss_account_id`, `TextEntry: name`, `TextEntry: rounding`, `TextEntry: strategy`, `TextEntry: rounding_method`, `TextEntry: profit_account_id`, `TextEntry: loss_account_id`, `TextColumn: name`, `TextColumn: strategy`, `TextColumn: rounding_method`, `TextColumn: creator.name`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/CashRoundingResource/Pages/CreateCashRounding.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/CashRoundingResource/Pages/EditCashRounding.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/CashRoundingResource/Pages/ListCashRoundings.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/CashRoundingResource/Pages/ViewCashRounding.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/CashRoundingResource/Schemas/CashRoundingForm.php`
  - `src/Filament/Resources/CashRoundingResource/Schemas/CashRoundingInfolist.php`
  - `src/Filament/Resources/CashRoundingResource/Tables/CashRoundingsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `CreditNoteResource`

- File: `src/Filament/Resources/CreditNoteResource.php`
- Model: `CreditNote::class`
- Registered pages/routes:
  - `index` -> `ListCreditNotes` at `/`
  - `create` -> `CreateCreditNote` at `/create`
  - `edit` -> `EditCreditNote` at `/{record}/edit`
  - `view` -> `ViewCreditNote` at `/{record}`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `PreviewAction`, `ViewAction`, `EditAction`
- Action effects:
  - `PreviewAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
- Supporting classes:
  - `src/Filament/Resources/CreditNoteResource/Pages/CreateCreditNote.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/CreditNoteResource/Pages/EditCreditNote.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/CreditNoteResource/Pages/ListCreditNotes.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/CreditNoteResource/Pages/ManagePayments.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/CreditNoteResource/Pages/ViewCreditNote.php` - Displays a read-only record/infolist and record actions.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `CustomerResource`

- File: `src/Filament/Resources/CustomerResource.php`
- Model: `Customer::class`
- Registered pages/routes:
  - `index` -> `ListCustomers` at `/`
  - `create` -> `CreateCustomer` at `/create`
  - `edit` -> `EditCustomer` at `/{record}/edit`
  - `view` -> `ViewCustomer` at `/{record}`
  - `contacts` -> `ManageContacts` at `/{record}/contacts`
  - `addresses` -> `ManageAddresses` at `/{record}/addresses`
  - `bank-accounts` -> `ManageBankAccounts` at `/{record}/bank-accounts`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `CreateAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Resources/CustomerResource/Pages/CreateCustomer.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/CustomerResource/Pages/EditCustomer.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/CustomerResource/Pages/ListCustomers.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/CustomerResource/Pages/ManageAddresses.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/CustomerResource/Pages/ManageBankAccounts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/CustomerResource/Pages/ManageContacts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/CustomerResource/Pages/ViewCustomer.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/CustomerResource/RelationManagers/BankAccountsRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `FiscalPositionResource`

- File: `src/Filament/Resources/FiscalPositionResource.php`
- Model: `FiscalPosition::class`
- Registered pages/routes:
  - `index` -> `ListFiscalPositions` at `/`
  - `create` -> `CreateFiscalPosition` at `/create`
  - `view` -> `ViewFiscalPosition` at `/{record}`
  - `edit` -> `EditFiscalPosition` at `/{record}/edit`
  - `fiscal-position-tax` -> `ManageFiscalPositionTax` at `/{record}/fiscal-position-tax`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: foreign_vat`, `Select: country_id`, `Select: country_group_id`, `TextInput: zip_from`, `TextInput: zip_to`, `Select: company_id`, `Toggle: auto_reply`, `RichEditor: notes`, `Repeater: taxes`, `Select: tax_source_id`, `Select: tax_destination_id`, `Repeater: accounts`, `Select: account_source_id`, `Select: account_destination_id`, `TextEntry: name`, `TextEntry: foreign_vat`, `TextEntry: country.name`, `TextEntry: countryGroup.name`, `TextEntry: zip_from`, `TextEntry: zip_to`, `IconEntry: auto_reply`, `TextEntry: notes`, `TextEntry: taxSource.name`, `TextEntry: taxDestination.name`, `TextEntry: accountSource.name`, `TextEntry: accountDestination.name`, `TextColumn: name`, `TextColumn: company.name`, `TextColumn: country.name`, `TextColumn: countryGroup.name`, `TextColumn: creator.name`, `TextColumn: zip_from`, `TextColumn: zip_to`, `IconColumn: auto_reply`
- Actions discovered: `DeleteAction`, `CreateAction`, `ViewAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/FiscalPositionResource/Pages/CreateFiscalPosition.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/FiscalPositionResource/Pages/EditFiscalPosition.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/FiscalPositionResource/Pages/ListFiscalPositions.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/FiscalPositionResource/Pages/ManageFiscalPositionTax.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/FiscalPositionResource/Pages/ViewFiscalPosition.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/FiscalPositionResource/Schemas/FiscalPositionForm.php`
  - `src/Filament/Resources/FiscalPositionResource/Schemas/FiscalPositionInfolist.php`
  - `src/Filament/Resources/FiscalPositionResource/Tables/FiscalPositionsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `IncotermResource`

- File: `src/Filament/Resources/IncotermResource.php`
- Model: `Incoterm::class`
- Registered pages/routes:
  - `index` -> `ManageIncoterms` at `/`
- Form/table/infolist fields discovered: `Hidden: creator_id`, `TextInput: code`, `TextInput: name`, `TextEntry: code`, `TextEntry: name`, `TextColumn: code`, `TextColumn: name`, `TextColumn: creator.name`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `RestoreAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`, `RestoreBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/IncotermResource/Pages/ManageIncoterms.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/IncotermResource/Schemas/IncotermForm.php`
  - `src/Filament/Resources/IncotermResource/Schemas/IncotermInfolist.php`
  - `src/Filament/Resources/IncotermResource/Tables/IncotermsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `InvoiceResource`

- File: `src/Filament/Resources/InvoiceResource.php`
- Model: `Invoice::class`
- Registered pages/routes:
  - `index` -> `ListInvoices` at `/`
  - `create` -> `CreateInvoice` at `/create`
  - `view` -> `ViewInvoice` at `/{record}`
  - `edit` -> `EditInvoice` at `/{record}/edit`
- Form/table/infolist fields discovered: `Select: journal_id`, `Select: payment_method_line_id`, `Select: partner_bank_id`, `Hidden: installments_mode`, `TextInput: amount`, `Select: currency_id`, `DatePicker: payment_date`, `TextInput: communication`, `Select: partners`, `TextInput: subject`, `RichEditor: description`, `FileUpload: files`, `Textarea: reason`, `DatePicker: date`, `Hidden: move_type`, `Select: partner_id`, `DatePicker: invoice_date`, `DatePicker: invoice_date_due`, `Select: invoice_payment_term_id`, `TextInput: reference`, `Select: invoice_user_id`, `TextInput: payment_reference`, `DatePicker: delivery_date`, `Select: company_id`, `Select: invoice_incoterm_id`, `TextInput: incoterm_location`, `Select: preferred_payment_method_line_id`, `Select: fiscal_position_id`, `Select: invoice_cash_rounding_id`, `Toggle: checked`, `RichEditor: narration`, `Repeater: products`, `Select: product_id`, `TextInput: quantity`, `Select: uom_id`, `TextInput: price_unit`, `TextInput: discount`, `Select: taxes`, `TextInput: price_subtotal`, `Hidden: product_uom_qty`, `Hidden: price_tax`, `Hidden: price_total`, `TextEntry: payment_state`, `TextEntry: name`, `TextEntry: partner.name`, `TextEntry: invoice_partner_display_name`, `TextEntry: invoice_date`, `TextEntry: invoice_date_due`, `TextEntry: invoicePaymentTerm.name`, `TextEntry: journal.name`, `TextEntry: currency.name`, `TextEntry: quantity`, `TextEntry: uom`, `TextEntry: price_unit`, `TextEntry: discount`, `TextEntry: taxes`, `TextEntry: price_subtotal`, `TextEntry: account`, `TextEntry: partner`, `TextEntry: currency`, `TextEntry: date_maturity`, `TextEntry: debit`, `TextEntry: credit`, `TextEntry: reference`, `TextEntry: invoiceUser.name`, `TextEntry: partnerBank.account_number`, `TextEntry: payment_reference`, `TextEntry: delivery_date`, `TextEntry: company.name`, `TextEntry: invoiceIncoterm.name`, `TextEntry: incoterm_location`, `TextEntry: fiscalPosition.name`, `TextEntry: cashRounding.name`, `TextEntry: paymentMethodLine.display_name`, `IconEntry: auto_post`, `IconEntry: checked`, `TextEntry: narration`, `TextColumn: name`, `TextColumn: state`, `TextColumn: creator.name`, `TextColumn: invoice_partner_display_name`, `TextColumn: invoice_date`, `TextColumn: invoice_date_due`, `TextColumn: amount_untaxed_in_currency_signed`, `TextColumn: amount_tax_signed`, `TextColumn: amount_total_in_currency_signed`, `TextColumn: amount_residual_signed`, `TextColumn: payment_state`, `IconColumn: checked`, `TextColumn: date`, `TextColumn: invoice_origin`, `TextColumn: reference`, `TextColumn: invoiceUser.name`, `TextColumn: currency.name`
- Actions discovered: `Action: toggleInstallments`, `Action: print`, `ChatterAction`, `PrintAndSendAction`, `PreviewAction`, `PayAction`, `ConfirmAction`, `CancelAction`, `SetAsCheckedAction`, `ReverseAction`, `ResetToDraftAction`, `DeleteAction`, `CreateAction`, `ViewAction`, `EditAction`, `Action: payment_state`, `ActivityTableAction`, `DeleteBulkAction`, `ExportAction`
- Action effects:
  - `Action: toggleInstallments` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: print` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `PrintAndSendAction` - inspect the configured callback and target records before changing it.
  - `PreviewAction` - inspect the configured callback and target records before changing it.
  - `PayAction` - inspect the configured callback and target records before changing it.
  - `ConfirmAction` - inspect the configured callback and target records before changing it.
  - `CancelAction` - inspect the configured callback and target records before changing it.
  - `SetAsCheckedAction` - inspect the configured callback and target records before changing it.
  - `ReverseAction` - inspect the configured callback and target records before changing it.
  - `ResetToDraftAction` - inspect the configured callback and target records before changing it.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `Action: payment_state` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ExportAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/InvoiceResource/Actions/CancelAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/InvoiceResource/Actions/ConfirmAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/InvoiceResource/Actions/PayAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/InvoiceResource/Actions/PreviewAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/InvoiceResource/Actions/PrintAndSendAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/InvoiceResource/Actions/ResetToDraftAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/InvoiceResource/Actions/ReverseAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/InvoiceResource/Actions/SetAsCheckedAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/InvoiceResource/Pages/CreateInvoice.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/InvoiceResource/Pages/EditInvoice.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/InvoiceResource/Pages/ListInvoices.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/InvoiceResource/Pages/ManagePayments.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/InvoiceResource/Pages/ViewInvoice.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/InvoiceResource/Schemas/InvoiceForm.php`
  - `src/Filament/Resources/InvoiceResource/Schemas/InvoiceInfolist.php`
  - `src/Filament/Resources/InvoiceResource/Tables/InvoicesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `JournalResource`

- File: `src/Filament/Resources/JournalResource.php`
- Model: `Journal::class`
- Registered pages/routes:
  - `index` -> `ListJournals` at `/`
  - `create` -> `CreateJournal` at `/create`
  - `view` -> `ViewJournal` at `/{record}`
  - `edit` -> `EditJournal` at `/{record}/edit`
- Form/table/infolist fields discovered: `Toggle: refund_order`, `Toggle: payment_order`, `TextInput: code`, `Select: currency_id`, `ColorPicker: color`, `Select: default_account_id`, `Select: profit_account_id`, `Select: loss_account_id`, `Select: suspense_account_id`, `Select: bank_account_id`, `Repeater: inboundPaymentMethodLines`, `Select: payment_method_id`, `TextInput: name`, `Select: payment_account_id`, `Repeater: outboundPaymentMethodLines`, `Select: invoices_journal_accounts`, `Toggle: auto_check_on_post`, `Select: invoice_reference_type`, `Select: invoice_reference_model`, `Select: type`, `Select: company_id`, `IconEntry: refund_order`, `IconEntry: payment_order`, `TextEntry: code`, `TextEntry: currency.name`, `TextEntry: defaultAccount.name`, `TextEntry: profitAccount.name`, `TextEntry: lossAccount.name`, `TextEntry: suspenseAccount.name`, `TextEntry: bankAccount.account_number`, `TextEntry: paymentMethod.name`, `TextEntry: name`, `TextEntry: paymentAccount.name`, `TextEntry: allowedAccounts.name`, `IconEntry: auto_check_on_post`, `TextEntry: invoice_reference_type`, `TextEntry: invoice_reference_model`, `TextEntry: type`, `TextEntry: company.name`, `TextColumn: name`, `TextColumn: type`, `TextColumn: code`, `TextColumn: currency.name`, `TextColumn: creator.name`
- Actions discovered: `DeleteAction`, `CreateAction`, `ViewAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/JournalResource/Pages/CreateJournal.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/JournalResource/Pages/EditJournal.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/JournalResource/Pages/ListJournals.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/JournalResource/Pages/ViewJournal.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/JournalResource/Schemas/JournalForm.php`
  - `src/Filament/Resources/JournalResource/Schemas/JournalInfolist.php`
  - `src/Filament/Resources/JournalResource/Tables/JournalsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PartnerResource`

- File: `src/Filament/Resources/PartnerResource.php`
- Model: `Partner::class`
- Registered pages/routes:
  - `index` -> `ListPartners` at `/`
  - `create` -> `CreatePartner` at `/create`
  - `edit` -> `EditPartner` at `/{record}/edit`
  - `view` -> `ViewPartner` at `/{record}`
  - `contacts` -> `ManageContacts` at `/{record}/contacts`
  - `addresses` -> `ManageAddresses` at `/{record}/addresses`
  - `bank-accounts` -> `ManageBankAccounts` at `/{record}/bank-accounts`
- Form/table/infolist fields discovered: `Select: property_payment_term_id`, `Select: property_inbound_payment_method_line_id`, `Select: property_supplier_payment_term_id`, `Select: property_outbound_payment_method_line_id`, `Select: property_account_position_id`, `Select: invoice_sending_method`, `Select: invoice_edi_format_store`, `Select: peppol_eas`, `TextInput: peppol_endpoint`, `Select: property_account_receivable_id`, `Select: property_account_payable_id`, `Select: autopost_bills`, `Toggle: ignore_abnormal_invoice_amount`, `Toggle: ignore_abnormal_invoice_date`, `RichEditor: comment`, `TextEntry: propertyPaymentTerm.name`, `TextEntry: propertyInboundPaymentMethodLine.name`, `TextEntry: propertySupplierPaymentTerm.name`, `TextEntry: propertyOutboundPaymentMethodLine.name`, `TextEntry: propertyAccountPosition.name`, `TextEntry: invoice_sending_method`, `TextEntry: invoice_edi_format_store`, `TextEntry: peppol_eas`, `TextEntry: peppol_endpoint`, `TextEntry: propertyAccountReceivable.name`, `TextEntry: propertyAccountPayable.name`, `TextEntry: autopost_bills`, `IconEntry: ignore_abnormal_invoice_amount`, `IconEntry: ignore_abnormal_invoice_date`, `TextEntry: comment`
- Actions discovered: `CreateAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Resources/PartnerResource/Pages/CreatePartner.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/Pages/EditPartner.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/Pages/ListPartners.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/Pages/ManageAddresses.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/Pages/ManageBankAccounts.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/PartnerResource/Pages/ManageContacts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/Pages/ViewPartner.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/RelationManagers/BankAccountsRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PartnerResource/Schemas/AccountPartnerSchema.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PaymentResource`

- File: `src/Filament/Resources/PaymentResource.php`
- Model: `Payment::class`
- Registered pages/routes:
  - `index` -> `ListPayments` at `/`
  - `create` -> `CreatePayment` at `/create`
  - `view` -> `ViewPayment` at `/{record}`
  - `edit` -> `EditPayment` at `/{record}/edit`
- Form/table/infolist fields discovered: `Select: partner_id`, `TextInput: amount`, `Select: currency_id`, `DatePicker: date`, `TextInput: memo`, `Select: journal_id`, `Select: payment_method_line_id`, `Select: partner_bank_id`, `TextEntry: payment_type`, `TextEntry: partner.name`, `TextEntry: amount`, `TextEntry: date`, `TextEntry: memo`, `TextEntry: journal.name`, `TextEntry: paymentMethodLine.display_name`, `TextEntry: partnerBank.account_number`, `TextColumn: date`, `TextColumn: name`, `TextColumn: journal.name`, `TextColumn: paymentMethod.name`, `TextColumn: partner.name`, `TextColumn: amount_company_currency_signed`, `TextColumn: amount`, `TextColumn: state`, `TextColumn: company.name`
- Actions discovered: `ChatterAction`, `ConfirmAction`, `ResetToDraftAction`, `MarkAsSendAdnUnsentAction`, `CancelAction`, `RejectAction`, `DeleteAction`, `CreateAction`, `ActivityTableAction`, `ViewAction`, `EditAction`, `DeleteBulkAction`, `ExportAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `ConfirmAction` - inspect the configured callback and target records before changing it.
  - `ResetToDraftAction` - inspect the configured callback and target records before changing it.
  - `MarkAsSendAdnUnsentAction` - inspect the configured callback and target records before changing it.
  - `CancelAction` - inspect the configured callback and target records before changing it.
  - `RejectAction` - inspect the configured callback and target records before changing it.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ExportAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/PaymentResource/Actions/CancelAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PaymentResource/Actions/ConfirmAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PaymentResource/Actions/MarkAsSendAdnUnsentAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PaymentResource/Actions/RejectAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PaymentResource/Actions/ResetToDraftAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PaymentResource/Pages/CreatePayment.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/PaymentResource/Pages/EditPayment.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/PaymentResource/Pages/ListPayments.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/PaymentResource/Pages/ViewPayment.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/PaymentResource/Schemas/PaymentForm.php`
  - `src/Filament/Resources/PaymentResource/Schemas/PaymentInfolist.php`
  - `src/Filament/Resources/PaymentResource/Tables/PaymentsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PaymentTermResource`

- File: `src/Filament/Resources/PaymentTermResource.php`
- Model: `PaymentTerm::class`
- Registered pages/routes:
  - `index` -> `ListPaymentTerms` at `/`
  - `create` -> `CreatePaymentTerm` at `/create`
  - `view` -> `ViewPaymentTerm` at `/{record}`
  - `edit` -> `EditPaymentTerm` at `/{record}/edit`
  - `payment-due-terms` -> `ManagePaymentDueTerm` at `/{record}/payment-due-terms`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: company_id`, `Toggle: early_discount`, `TextInput: discount_percentage`, `TextInput: discount_days`, `Select: early_pay_discount`, `RichEditor: note`, `Repeater: dueTerms`, `Select: value`, `TextInput: value_amount`, `Select: delay_type`, `TextInput: days_next_month`, `TextInput: nb_days`, `TextEntry: payment_term_preview`, `TextEntry: name`, `IconEntry: early_discount`, `TextEntry: discount_percentage`, `TextEntry: discount_days`, `TextEntry: early_pay_discount`, `TextEntry: note`, `TextEntry: value`, `TextEntry: value_amount`, `TextEntry: delay_type`, `TextEntry: days_next_month`, `TextEntry: nb_days`, `TextColumn: name`, `TextColumn: company.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `DeleteAction`, `CreateAction`, `ViewAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`, `RestoreBulkAction`
- Action effects:
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/PaymentTermResource/Pages/CreatePaymentTerm.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/PaymentTermResource/Pages/EditPaymentTerm.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/PaymentTermResource/Pages/ListPaymentTerms.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/PaymentTermResource/Pages/ManagePaymentDueTerm.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/PaymentTermResource/Pages/ViewPaymentTerm.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/PaymentTermResource/RelationManagers/PaymentDueTermRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/PaymentTermResource/Schemas/PaymentTermForm.php`
  - `src/Filament/Resources/PaymentTermResource/Schemas/PaymentTermInfolist.php`
  - `src/Filament/Resources/PaymentTermResource/Tables/PaymentTermsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProductCategoryResource`

- File: `src/Filament/Resources/ProductCategoryResource.php`
- Model: `Category::class`
- Registered pages/routes:
  - `index` -> `ListProductCategories` at `/`
  - `create` -> `CreateProductCategory` at `/create`
  - `view` -> `ViewProductCategory` at `/{record}`
  - `edit` -> `EditProductCategory` at `/{record}/edit`
  - `products` -> `ManageProducts` at `/{record}/products`
- Form/table/infolist fields discovered: `Select: property_account_income_id`, `Select: property_account_expense_id`
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Resources/ProductCategoryResource/Pages/CreateProductCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/ProductCategoryResource/Pages/EditProductCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/ProductCategoryResource/Pages/ListProductCategories.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/ProductCategoryResource/Pages/ManageProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/ProductCategoryResource/Pages/ViewProductCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/ProductCategoryResource/Schemas/ProductCategoryForm.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProductResource`

- File: `src/Filament/Resources/ProductResource.php`
- Model: `Product::class`
- Registered pages/routes:
  - `index` -> `ListProducts` at `/`
  - `create` -> `CreateProduct` at `/create`
  - `view` -> `ViewProduct` at `/{record}`
  - `edit` -> `EditProduct` at `/{record}/edit`
  - `attributes` -> `ManageAttributes` at `/{record}/attributes`
  - `variants` -> `ManageVariants` at `/{record}/variants`
- Form/table/infolist fields discovered: `Select: accounts_product_taxes`, `Select: accounts_product_supplier_taxes`, `Select: property_account_income_id`, `Select: property_account_expense_id`, `Select: invoice_policy`, `Hidden: sale_line_warn`
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Resources/ProductResource/Pages/CreateProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/ProductResource/Pages/EditProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/ProductResource/Pages/ListProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/ProductResource/Pages/ManageAttributes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/ProductResource/Pages/ManageVariants.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/ProductResource/Pages/ViewProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/ProductResource/Schemas/AccountProductSchema.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `RefundResource`

- File: `src/Filament/Resources/RefundResource.php`
- Model: `Refund::class`
- Registered pages/routes:
  - `index` -> `ListRefunds` at `/`
  - `create` -> `CreateRefund` at `/create`
  - `edit` -> `EditRefund` at `/{record}/edit`
  - `view` -> `ViewRefund` at `/{record}`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ChatterAction`, `PreviewAction`, `PayAction`, `ConfirmAction`, `CancelAction`, `SetAsCheckedAction`, `ResetToDraftAction`, `DeleteAction`, `ViewAction`, `EditAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `PreviewAction` - inspect the configured callback and target records before changing it.
  - `PayAction` - inspect the configured callback and target records before changing it.
  - `ConfirmAction` - inspect the configured callback and target records before changing it.
  - `CancelAction` - inspect the configured callback and target records before changing it.
  - `SetAsCheckedAction` - inspect the configured callback and target records before changing it.
  - `ResetToDraftAction` - inspect the configured callback and target records before changing it.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
- Supporting classes:
  - `src/Filament/Resources/RefundResource/Pages/CreateRefund.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/RefundResource/Pages/EditRefund.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/RefundResource/Pages/ListRefunds.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/RefundResource/Pages/ManagePayments.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/RefundResource/Pages/ViewRefund.php` - Displays a read-only record/infolist and record actions.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TaxGroupResource`

- File: `src/Filament/Resources/TaxGroupResource.php`
- Model: `TaxGroup::class`
- Registered pages/routes:
  - `index` -> `ListTaxGroups` at `/`
  - `create` -> `CreateTaxGroup` at `/create`
  - `view` -> `ViewTaxGroup` at `/{record}`
  - `edit` -> `EditTaxGroup` at `/{record}/edit`
- Form/table/infolist fields discovered: `Select: company_id`, `Select: country_id`, `TextInput: name`, `TextInput: preceding_subtotal`, `TextEntry: company.name`, `TextEntry: country.name`, `TextEntry: name`, `TextEntry: preceding_subtotal`, `TextColumn: company.name`, `TextColumn: country.name`, `TextColumn: creator.name`, `TextColumn: name`, `TextColumn: preceding_subtotal`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/TaxGroupResource/Pages/CreateTaxGroup.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/TaxGroupResource/Pages/EditTaxGroup.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/TaxGroupResource/Pages/ListTaxGroups.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/TaxGroupResource/Pages/ViewTaxGroup.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/TaxGroupResource/Schemas/TaxGroupForm.php`
  - `src/Filament/Resources/TaxGroupResource/Schemas/TaxGroupInfolist.php`
  - `src/Filament/Resources/TaxGroupResource/Tables/TaxGroupsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TaxResource`

- File: `src/Filament/Resources/TaxResource.php`
- Model: `Tax::class`
- Registered pages/routes:
  - `index` -> `ListTaxes` at `/`
  - `create` -> `CreateTax` at `/create`
  - `view` -> `ViewTax` at `/{record}`
  - `edit` -> `EditTax` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: type_tax_use`, `Select: amount_type`, `Select: tax_scope`, `Toggle: is_active`, `TextInput: amount`, `TextInput: formula`, `Select: childrenTaxes`, `TextInput: invoice_label`, `Select: tax_group_id`, `Select: country_id`, `Select: price_include_override`, `Toggle: include_base_amount`, `Toggle: is_base_affected`, `Repeater: invoiceRepartitionLines`, `Hidden: document_type`, `Select: repartition_type`, `TextInput: factor_percent`, `Select: account_id`, `Repeater: refundRepartitionLines`, `RichEditor: description`, `RichEditor: invoice_legal_notes`, `TextEntry: name`, `TextEntry: type_tax_use`, `TextEntry: amount_type`, `TextEntry: tax_scope`, `TextEntry: amount`, `TextEntry: formula`, `TextEntry: childrenTaxes.name`, `IconEntry: is_active`, `TextEntry: description`, `TextEntry: invoice_legal_notes`, `TextEntry: invoice_label`, `TextEntry: taxGroup.name`, `TextEntry: country.name`, `TextEntry: price_include_override`, `IconEntry: include_base_amount`, `IconEntry: is_base_affected`, `TextColumn: name`, `TextColumn: company.name`, `TextColumn: taxGroup.name`, `TextColumn: country.name`, `TextColumn: type_tax_use`, `TextColumn: tax_scope`, `TextColumn: amount_type`, `TextColumn: invoice_label`, `TextColumn: tax_exigibility`, `TextColumn: price_include_override`, `TextColumn: amount`, `IconColumn: is_active`, `IconColumn: include_base_amount`, `IconColumn: is_base_affected`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Resources/TaxResource/Pages/CreateTax.php` - Creates a new model record through the resource form.
  - `src/Filament/Resources/TaxResource/Pages/EditTax.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Resources/TaxResource/Pages/ListTaxes.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/TaxResource/Pages/ManageDistributionForInvoice.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/TaxResource/Pages/ManageDistributionForRefund.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Resources/TaxResource/Pages/ViewTax.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Resources/TaxResource/RelationManagers/DistributionForInvoiceRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/TaxResource/RelationManagers/DistributionForRefundRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/TaxResource/Schemas/TaxForm.php`
  - `src/Filament/Resources/TaxResource/Schemas/TaxInfolist.php`
  - `src/Filament/Resources/TaxResource/Tables/TaxesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `VendorResource`

- File: `src/Filament/Resources/VendorResource.php`
- Model: `Vendor::class`
- Registered pages/routes:
  - `index` -> `ListVendors` at `/`
  - `create` -> `CreateVendor` at `/create`
  - `edit` -> `EditVendor` at `/{record}/edit`
  - `view` -> `ViewVendor` at `/{record}`
  - `contacts` -> `ManageContacts` at `/{record}/contacts`
  - `addresses` -> `ManageAddresses` at `/{record}/addresses`
  - `bank-accounts` -> `ManageBankAccounts` at `/{record}/bank-accounts`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `CreateAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Resources/VendorResource/Pages/CreateVendor.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/VendorResource/Pages/EditVendor.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/VendorResource/Pages/ListVendors.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/VendorResource/Pages/ManageAddresses.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/VendorResource/Pages/ManageBankAccounts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/VendorResource/Pages/ManageContacts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/VendorResource/Pages/ViewVendor.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Resources/VendorResource/RelationManagers/BankAccountsRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

