# accounting Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `JournalEntryResource`

- File: `src/Filament/Clusters/Accounting/Resources/JournalEntryResource.php`
- Model: `JournalEntry::class`
- Registered pages/routes:
  - `record` -> `$payment->id]);
                    } else {
                        return VendorViewPayment::getUrl(['record' => $payment->id]);
                    }
                });
        }

        return $navigationItems;
    }

    public static function getPages(): array
    {
        return [
            'index'    => ListJournalEntries` at `/`
  - `create` -> `CreateJournalEntry` at `/create`
  - `view` -> `ViewJournalEntry` at `/{record}`
  - `edit` -> `EditJournalEntry` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: reference`, `DatePicker: date`, `Select: journal_id`, `Select: company_id`, `Toggle: checked`, `Select: fiscal_position_id`, `RichEditor: narration`, `Repeater: lines`, `Hidden: display_type`, `Select: account_id`, `Select: partner_id`, `TextInput: name`, `TextInput: amount_currency`, `Select: currency_id`, `Select: taxes`, `TextInput: debit`, `TextInput: credit`, `TextInput: discount_amount_currency`, `TextEntry: payment_state`, `TextEntry: name`, `TextEntry: reference`, `TextEntry: date`, `TextEntry: journal.name`, `TextEntry: account`, `TextEntry: partner`, `TextEntry: currency`, `TextEntry: taxes`, `TextEntry: debit`, `TextEntry: credit`, `TextEntry: company.name`, `TextEntry: fiscalPosition.name`, `IconEntry: checked`, `TextEntry: narration`, `TextColumn: invoice_date`, `TextColumn: date`, `TextColumn: name`, `TextColumn: invoice_partner_display_name`, `TextColumn: reference`, `TextColumn: journal.name`, `TextColumn: company.name`, `TextColumn: amount_total_in_currency_signed`, `TextColumn: state`, `IconColumn: checked`
- Actions discovered: `ChatterAction`, `ConfirmAction`, `CancelAction`, `ReverseAction`, `ResetToDraftAction`, `DeleteAction`, `CreateAction`, `Action: payment_state`, `ViewAction`, `EditAction`, `DeleteBulkAction`, `ExportAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `ConfirmAction` - inspect the configured callback and target records before changing it.
  - `CancelAction` - inspect the configured callback and target records before changing it.
  - `ReverseAction` - inspect the configured callback and target records before changing it.
  - `ResetToDraftAction` - inspect the configured callback and target records before changing it.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `Action: payment_state` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ExportAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Accounting/Resources/JournalEntryResource/Pages/CreateJournalEntry.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Accounting/Resources/JournalEntryResource/Pages/EditJournalEntry.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Accounting/Resources/JournalEntryResource/Pages/ListJournalEntries.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Accounting/Resources/JournalEntryResource/Pages/ViewJournalEntry.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Accounting/Resources/JournalEntryResource/Schemas/JournalEntryForm.php`
  - `src/Filament/Clusters/Accounting/Resources/JournalEntryResource/Schemas/JournalEntryInfolist.php`
  - `src/Filament/Clusters/Accounting/Resources/JournalEntryResource/Tables/JournalEntriesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `JournalItemResource`

- File: `src/Filament/Clusters/Accounting/Resources/JournalItemResource.php`
- Model: `JournalItem::class`
- Registered pages/routes:
  - `index` -> `ListJournalItems` at `/`
- Form/table/infolist fields discovered: `TextColumn: move_name`, `TextColumn: date`, `TextColumn: account.name`, `TextColumn: partner.name`, `TextColumn: name`, `TextColumn: reference`, `TextColumn: journal.name`, `TextColumn: debit`, `TextColumn: credit`, `TextColumn: balance`, `TextColumn: currency.name`, `TextColumn: company.name`, `TextColumn: parent_state`, `TextColumn: amount_currency`, `TextColumn: amount_residual`, `IconColumn: reconciled`, `TextColumn: date_maturity`
- Actions discovered: `ExportAction`
- Action effects:
  - `ExportAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Accounting/Resources/JournalItemResource/Pages/ListJournalItems.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Accounting/Resources/JournalItemResource/Tables/JournalItemsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `AccountResource`

- File: `src/Filament/Clusters/Configuration/Resources/AccountResource.php`
- Model: `Account::class`
- Registered pages/routes:
  - `index` -> `ManageAccounts` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/AccountResource/Pages/ManageAccounts.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `CashRoundingResource`

- File: `src/Filament/Clusters/Configuration/Resources/CashRoundingResource.php`
- Model: `CashRounding::class`
- Registered pages/routes:
  - `index` -> `ListCashRoundings` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/CashRoundingResource/Pages/CreateCashRounding.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/CashRoundingResource/Pages/EditCashRounding.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/CashRoundingResource/Pages/ListCashRoundings.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/CashRoundingResource/Pages/ViewCashRounding.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `CurrencyResource`

- File: `src/Filament/Clusters/Configuration/Resources/CurrencyResource.php`
- Model: `Currency::class`
- Registered pages/routes:
  - `index` -> `ListCurrencies` at `/`
  - `create` -> `CreateCurrency` at `/create`
  - `edit` -> `EditCurrency` at `/{record}/edit`
  - `view` -> `ViewCurrency` at `/{record}`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/CurrencyResource/Pages/CreateCurrency.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/CurrencyResource/Pages/EditCurrency.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/CurrencyResource/Pages/ListCurrencies.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/CurrencyResource/Pages/ViewCurrency.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `FiscalPositionResource`

- File: `src/Filament/Clusters/Configuration/Resources/FiscalPositionResource.php`
- Model: `FiscalPosition::class`
- Registered pages/routes:
  - `index` -> `ListFiscalPositions` at `/`
  - `create` -> `CreateFiscalPosition` at `/create`
  - `edit` -> `EditFiscalPosition` at `/{record}/edit`
  - `view` -> `ViewFiscalPosition` at `/{record}`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/FiscalPositionResource/Pages/CreateFiscalPosition.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/FiscalPositionResource/Pages/EditFiscalPosition.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/FiscalPositionResource/Pages/ListFiscalPositions.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/FiscalPositionResource/Pages/ViewFiscalPosition.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `IncotermResource`

- File: `src/Filament/Clusters/Configuration/Resources/IncotermResource.php`
- Model: `Incoterm::class`
- Registered pages/routes:
  - `index` -> `ManageIncoterms` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/IncotermResource/Pages/ManageIncoterms.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `JournalResource`

- File: `src/Filament/Clusters/Configuration/Resources/JournalResource.php`
- Model: `Journal::class`
- Registered pages/routes:
  - `index` -> `ListJournals` at `/`
  - `create` -> `CreateJournal` at `/create`
  - `edit` -> `EditJournal` at `/{record}/edit`
  - `view` -> `ViewJournal` at `/{record}`
  - `journal-entries` -> `ManageJournalEntries` at `/{record}/journal-entries`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/JournalResource/Pages/CreateJournal.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/JournalResource/Pages/EditJournal.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/JournalResource/Pages/ListJournals.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/JournalResource/Pages/ManageJournalEntries.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Configuration/Resources/JournalResource/Pages/ViewJournal.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PaymentTermResource`

- File: `src/Filament/Clusters/Configuration/Resources/PaymentTermResource.php`
- Model: `PaymentTerm::class`
- Registered pages/routes:
  - `index` -> `ListPaymentTerms` at `/`
  - `create` -> `CreatePaymentTerm` at `/create`
  - `edit` -> `EditPaymentTerm` at `/{record}/edit`
  - `view` -> `ViewPaymentTerm` at `/{record}`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/PaymentTermResource/Pages/CreatePaymentTerm.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/PaymentTermResource/Pages/EditPaymentTerm.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/PaymentTermResource/Pages/ListPaymentTerms.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/PaymentTermResource/Pages/ViewPaymentTerm.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProductAttributeResource`

- File: `src/Filament/Clusters/Configuration/Resources/ProductAttributeResource.php`
- Model: `Attribute::class`
- Registered pages/routes:
  - `index` -> `ListProductAttributes` at `/`
  - `create` -> `CreateProductAttribute` at `/create`
  - `view` -> `ViewProductAttribute` at `/{record}`
  - `edit` -> `EditProductAttribute` at `/{record}/edit`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/ProductAttributeResource/Pages/CreateProductAttribute.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/ProductAttributeResource/Pages/EditProductAttribute.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/ProductAttributeResource/Pages/ListProductAttributes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/ProductAttributeResource/Pages/ViewProductAttribute.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProductCategoryResource`

- File: `src/Filament/Clusters/Configuration/Resources/ProductCategoryResource.php`
- Model: `Category::class`
- Registered pages/routes:
  - `index` -> `ListProductCategories` at `/`
  - `create` -> `CreateProductCategory` at `/create`
  - `view` -> `ViewProductCategory` at `/{record}`
  - `edit` -> `EditProductCategory` at `/{record}/edit`
  - `products` -> `ManageProducts` at `/{record}/products`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ChatterAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/ProductCategoryResource/Pages/CreateProductCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/ProductCategoryResource/Pages/EditProductCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/ProductCategoryResource/Pages/ListProductCategories.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/ProductCategoryResource/Pages/ManageProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/ProductCategoryResource/Pages/ViewProductCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TaxGroupResource`

- File: `src/Filament/Clusters/Configuration/Resources/TaxGroupResource.php`
- Model: `TaxGroup::class`
- Registered pages/routes:
  - `index` -> `ListTaxGroups` at `/`
  - `create` -> `CreateTaxGroup` at `/create`
  - `view` -> `ViewTaxGroup` at `/{record}`
  - `edit` -> `EditTaxGroup` at `/{record}/edit`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/TaxGroupResource/Pages/CreateTaxGroup.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/TaxGroupResource/Pages/EditTaxGroup.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/TaxGroupResource/Pages/ListTaxGroups.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/TaxGroupResource/Pages/ViewTaxGroup.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TaxResource`

- File: `src/Filament/Clusters/Configuration/Resources/TaxResource.php`
- Model: `Tax::class`
- Registered pages/routes:
  - `index` -> `ListTaxes` at `/`
  - `create` -> `CreateTax` at `/create`
  - `edit` -> `EditTax` at `/{record}/edit`
  - `view` -> `ViewTax` at `/{record}`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/TaxResource/Pages/CreateTax.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/TaxResource/Pages/EditTax.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/TaxResource/Pages/ListTaxes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/TaxResource/Pages/ViewTax.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `CreditNoteResource`

- File: `src/Filament/Clusters/Customers/Resources/CreditNoteResource.php`
- Model: `CreditNote::class`
- Registered pages/routes:
  - `index` -> `ListCreditNotes` at `/`
  - `create` -> `CreateCreditNote` at `/create`
  - `edit` -> `EditCreditNote` at `/{record}/edit`
  - `view` -> `ViewCreditNote` at `/{record}`
  - `payments` -> `ManagePayments` at `/{record}/payments`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ViewAction`, `EditAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
- Supporting classes:
  - `src/Filament/Clusters/Customers/Resources/CreditNoteResource/Pages/CreateCreditNote.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/CreditNoteResource/Pages/EditCreditNote.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/CreditNoteResource/Pages/ListCreditNotes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/CreditNoteResource/Pages/ManagePayments.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/CreditNoteResource/Pages/ViewCreditNote.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `CustomerResource`

- File: `src/Filament/Clusters/Customers/Resources/CustomerResource.php`
- Model: `Customer::class`
- Registered pages/routes:
  - `index` -> `ListCustomers` at `/`
  - `create` -> `CreateCustomer` at `/create`
  - `view` -> `ViewCustomer` at `/{record}`
  - `edit` -> `EditCustomer` at `/{record}/edit`
  - `contacts` -> `ManageContacts` at `/{record}/contacts`
  - `addresses` -> `ManageAddresses` at `/{record}/addresses`
  - `bank-accounts` -> `ManageBankAccounts` at `/{record}/bank-accounts`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Customers/Resources/CustomerResource/Pages/CreateCustomer.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/CustomerResource/Pages/EditCustomer.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/CustomerResource/Pages/ListCustomers.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/CustomerResource/Pages/ManageAddresses.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/CustomerResource/Pages/ManageBankAccounts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/CustomerResource/Pages/ManageContacts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/CustomerResource/Pages/ViewCustomer.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `InvoiceResource`

- File: `src/Filament/Clusters/Customers/Resources/InvoiceResource.php`
- Model: `Invoice::class`
- Registered pages/routes:
  - `index` -> `ListInvoices` at `/`
  - `create` -> `CreateInvoice` at `/create`
  - `view` -> `ViewInvoice` at `/{record}`
  - `edit` -> `EditInvoice` at `/{record}/edit`
  - `payments` -> `ManagePayments` at `/{record}/payments`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `Action: openProduct`, `ViewAction`, `EditAction`
- Action effects:
  - `Action: openProduct` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
- Supporting classes:
  - `src/Filament/Clusters/Customers/Resources/InvoiceResource/Pages/CreateInvoice.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/InvoiceResource/Pages/EditInvoice.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/InvoiceResource/Pages/ListInvoices.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/InvoiceResource/Pages/ManagePayments.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/InvoiceResource/Pages/ViewInvoice.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PaymentResource`

- File: `src/Filament/Clusters/Customers/Resources/PaymentResource.php`
- Model: `Payment::class`
- Registered pages/routes:
  - `record` -> `$record->move_id]));
        }

        return $navigationItems;
    }

    public static function getPages(): array
    {
        return [
            'index'    => ListPayments` at `/`
  - `create` -> `CreatePayment` at `/create`
  - `view` -> `ViewPayment` at `/{record}`
  - `edit` -> `EditPayment` at `/{record}/edit`
  - `invoices` -> `ManageInvoices` at `/{record}/invoices`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ViewAction`, `EditAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
- Supporting classes:
  - `src/Filament/Clusters/Customers/Resources/PaymentResource/Pages/CreatePayment.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/PaymentResource/Pages/EditPayment.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/PaymentResource/Pages/ListPayments.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/PaymentResource/Pages/ManageInvoices.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Customers/Resources/PaymentResource/Pages/ViewPayment.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProductResource`

- File: `src/Filament/Clusters/Customers/Resources/ProductResource.php`
- Model: `Product::class`
- Registered pages/routes:
  - `index` -> `ListProducts` at `/`
  - `create` -> `CreateProduct` at `/create`
  - `view` -> `ViewProduct` at `/{record}`
  - `edit` -> `EditProduct` at `/{record}/edit`
  - `attributes` -> `ManageAttributes` at `/{record}/attributes`
  - `variants` -> `ManageVariants` at `/{record}/variants`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/CreateProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/EditProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/ListProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/ManageAttributes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/ManageBillsOfMaterials.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/ManageVariants.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/ViewProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `BillResource`

- File: `src/Filament/Clusters/Vendors/Resources/BillResource.php`
- Model: `Bill::class`
- Registered pages/routes:
  - `index` -> `ListBills` at `/`
  - `create` -> `CreateBill` at `/create`
  - `edit` -> `EditBill` at `/{record}/edit`
  - `view` -> `ViewBill` at `/{record}`
  - `payments` -> `ManagePayments` at `/{record}/payments`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ViewAction`, `EditAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
- Supporting classes:
  - `src/Filament/Clusters/Vendors/Resources/BillResource/Pages/CreateBill.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/BillResource/Pages/EditBill.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/BillResource/Pages/ListBills.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/BillResource/Pages/ManagePayments.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/BillResource/Pages/ViewBill.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PaymentResource`

- File: `src/Filament/Clusters/Vendors/Resources/PaymentResource.php`
- Model: `Payment::class`
- Registered pages/routes:
  - `record` -> `$record->move_id]));
        }

        return $navigationItems;
    }

    public static function getPages(): array
    {
        return [
            'index'  => ListPayments` at `/`
  - `create` -> `CreatePayment` at `/create`
  - `view` -> `ViewPayment` at `/{record}`
  - `edit` -> `EditPayment` at `/{record}/edit`
  - `bills` -> `ManageBills` at `/{record}/bills`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ViewAction`, `EditAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
- Supporting classes:
  - `src/Filament/Clusters/Vendors/Resources/PaymentResource/Pages/CreatePayment.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/PaymentResource/Pages/EditPayment.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/PaymentResource/Pages/ListPayments.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/PaymentResource/Pages/ManageBills.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Vendors/Resources/PaymentResource/Pages/ViewPayment.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProductResource`

- File: `src/Filament/Clusters/Vendors/Resources/ProductResource.php`
- Model: `Product::class`
- Registered pages/routes:
  - `index` -> `ListProducts` at `/`
  - `create` -> `CreateProduct` at `/create`
  - `view` -> `ViewProduct` at `/{record}`
  - `edit` -> `EditProduct` at `/{record}/edit`
  - `attributes` -> `ManageAttributes` at `/{record}/attributes`
  - `variants` -> `ManageVariants` at `/{record}/variants`
- Form/table/infolist fields discovered: `TextColumn: scheduled_at`, `TextColumn: reference`, `TextColumn: lot.name`, `TextColumn: resultPackage.name`, `TextColumn: sourceLocation.full_name`, `TextColumn: destinationLocation.full_name`, `TextColumn: qty`, `TextColumn: state`, `TextColumn: creator.name`
- Actions discovered: `DeleteAction`
- Action effects:
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
- Supporting classes:
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/CreateProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/EditProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ListProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ManageAttributes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ManageBillsOfMaterials.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ManageMoves.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ManageVariants.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ViewProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `RefundResource`

- File: `src/Filament/Clusters/Vendors/Resources/RefundResource.php`
- Model: `Refund::class`
- Registered pages/routes:
  - `index` -> `ListRefunds` at `/`
  - `create` -> `CreateRefund` at `/create`
  - `edit` -> `EditRefund` at `/{record}/edit`
  - `view` -> `ViewRefund` at `/{record}`
  - `payments` -> `ManagePayments` at `/{record}/payments`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ViewAction`, `EditAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
- Supporting classes:
  - `src/Filament/Clusters/Vendors/Resources/RefundResource/Pages/CreateRefund.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/RefundResource/Pages/EditRefund.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/RefundResource/Pages/ListRefunds.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/RefundResource/Pages/ManagePayments.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/RefundResource/Pages/ViewRefund.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `VendorResource`

- File: `src/Filament/Clusters/Vendors/Resources/VendorResource.php`
- Model: `Vendor::class`
- Registered pages/routes:
  - `index` -> `ListVendors` at `/`
  - `create` -> `CreateVendor` at `/create`
  - `edit` -> `EditVendor` at `/{record}/edit`
  - `view` -> `ViewVendor` at `/{record}`
  - `contacts` -> `ManageContacts` at `/{record}/contacts`
  - `addresses` -> `ManageAddresses` at `/{record}/addresses`
  - `bank-account` -> `ManageBankAccounts` at `/{record}/bank-accounts`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `CreateAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Clusters/Vendors/Resources/VendorResource/Pages/CreateVendor.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/VendorResource/Pages/EditVendor.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/VendorResource/Pages/ListVendors.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/VendorResource/Pages/ManageAddresses.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/VendorResource/Pages/ManageBankAccounts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/VendorResource/Pages/ManageContacts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/VendorResource/Pages/ViewVendor.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/VendorResource/RelationManagers/BankAccountsRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

# Standalone/custom pages

- `src/Filament/Clusters/Reporting/Pages/AgedPayable.php` - Custom workflow page; inspect its actions and service calls before changing behavior. Actions: `Action: excel`, `Action: pdf`.
- `src/Filament/Clusters/Reporting/Pages/AgedReceivable.php` - Custom workflow page; inspect its actions and service calls before changing behavior. Actions: `Action: excel`, `Action: pdf`.
- `src/Filament/Clusters/Reporting/Pages/BalanceSheet.php` - Custom workflow page; inspect its actions and service calls before changing behavior. Actions: `Action: excel`, `Action: pdf`.
- `src/Filament/Clusters/Reporting/Pages/Concerns/NormalizeDateFilter.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
- `src/Filament/Clusters/Reporting/Pages/Concerns/ShowsCurrencyNotice.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
- `src/Filament/Clusters/Reporting/Pages/Exports/AgedPayableExport.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
- `src/Filament/Clusters/Reporting/Pages/Exports/AgedReceivableExport.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
- `src/Filament/Clusters/Reporting/Pages/Exports/BalanceSheetExport.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
- `src/Filament/Clusters/Reporting/Pages/Exports/GeneralLedgerExport.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
- `src/Filament/Clusters/Reporting/Pages/Exports/PartnerLedgerExport.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
- `src/Filament/Clusters/Reporting/Pages/Exports/ProfitAndLossExport.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
- `src/Filament/Clusters/Reporting/Pages/Exports/TrialBalanceExport.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
- `src/Filament/Clusters/Reporting/Pages/GeneralLedger.php` - Custom workflow page; inspect its actions and service calls before changing behavior. Actions: `Action: excel`, `Action: pdf`.
- `src/Filament/Clusters/Reporting/Pages/PartnerLedger.php` - Custom workflow page; inspect its actions and service calls before changing behavior. Actions: `Action: excel`, `Action: pdf`.
- `src/Filament/Clusters/Reporting/Pages/ProfitLoss.php` - Custom workflow page; inspect its actions and service calls before changing behavior. Actions: `Action: excel`, `Action: pdf`.
- `src/Filament/Clusters/Reporting/Pages/TrialBalance.php` - Custom workflow page; inspect its actions and service calls before changing behavior. Actions: `Action: excel`, `Action: pdf`.
- `src/Filament/Clusters/Settings/Pages/ManageCustomerInvoice.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Clusters/Settings/Pages/ManageDefaultAccounts.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Clusters/Settings/Pages/ManageProducts.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Clusters/Settings/Pages/ManageTaxes.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Pages/Overview.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
- `src/Filament/Pages/Settings/ManageCustomerInvoice.php` - Inspect the parent class and actions to determine mutation and navigation effects.
- `src/Filament/Pages/Settings/ManageDefaultAccounts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
- `src/Filament/Pages/Settings/ManageProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
- `src/Filament/Pages/Settings/ManageTaxes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
