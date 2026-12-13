# accounting code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/accounting`
- Namespace mappings: `Webkul\Accounting\ => src/`, `Webkul\Accounting\Database\Factories\ => database/factories/`, `Webkul\Accounting\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Accounting\AccountingServiceProvider`
- Declared plugin dependencies: `accounts`
- Route files: none

## Persistence

### Tables created

- None found

### Existing tables altered

- None found

### Models

- `src/Models/Account.php`
- `src/Models/Attribute.php`
- `src/Models/BankAccount.php`
- `src/Models/Bill.php`
- `src/Models/CashRounding.php`
- `src/Models/Category.php`
- `src/Models/CreditNote.php`
- `src/Models/Currency.php`
- `src/Models/Customer.php`
- `src/Models/FiscalPosition.php`
- `src/Models/Incoterm.php`
- `src/Models/Invoice.php`
- `src/Models/Journal.php`
- `src/Models/JournalEntry.php`
- `src/Models/JournalItem.php`
- `src/Models/MoveLine.php`
- `src/Models/Partner.php`
- `src/Models/Payment.php`
- `src/Models/PaymentTerm.php`
- `src/Models/Product.php`
- `src/Models/Refund.php`
- `src/Models/Tax.php`
- `src/Models/TaxGroup.php`
- `src/Models/Vendor.php`

### Model relationship methods

- `Category::products() -> HasMany`

## Application entry points

### Actions

- None found

### Services

- None found

### Enums

- None found

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- None found

### Form requests

- None found

### API resources

- None found

### Policies

- `src/Policies/AccountPolicy.php`
- `src/Policies/AttributePolicy.php`
- `src/Policies/BankAccountPolicy.php`
- `src/Policies/BillPolicy.php`
- `src/Policies/CashRoundingPolicy.php`
- `src/Policies/CategoryPolicy.php`
- `src/Policies/CreditNotePolicy.php`
- `src/Policies/CurrencyPolicy.php`
- `src/Policies/CustomerPolicy.php`
- `src/Policies/FiscalPositionPolicy.php`
- `src/Policies/IncotermPolicy.php`
- `src/Policies/InvoicePolicy.php`
- `src/Policies/JournalEntryPolicy.php`
- `src/Policies/JournalItemPolicy.php`
- `src/Policies/JournalPolicy.php`
- `src/Policies/PaymentPolicy.php`
- `src/Policies/PaymentTermPolicy.php`
- `src/Policies/ProductPolicy.php`
- `src/Policies/RefundPolicy.php`
- `src/Policies/TaxGroupPolicy.php`
- `src/Policies/TaxPolicy.php`
- `src/Policies/VendorPolicy.php`

## Filament surface

- `src/Filament/Clusters/Accounting.php`
- `src/Filament/Clusters/Accounting/Resources/JournalEntryResource.php`
- `src/Filament/Clusters/Accounting/Resources/JournalEntryResource/Pages/CreateJournalEntry.php`
- `src/Filament/Clusters/Accounting/Resources/JournalEntryResource/Pages/EditJournalEntry.php`
- `src/Filament/Clusters/Accounting/Resources/JournalEntryResource/Pages/ListJournalEntries.php`
- `src/Filament/Clusters/Accounting/Resources/JournalEntryResource/Pages/ViewJournalEntry.php`
- `src/Filament/Clusters/Accounting/Resources/JournalEntryResource/Schemas/JournalEntryForm.php`
- `src/Filament/Clusters/Accounting/Resources/JournalEntryResource/Schemas/JournalEntryInfolist.php`
- `src/Filament/Clusters/Accounting/Resources/JournalEntryResource/Tables/JournalEntriesTable.php`
- `src/Filament/Clusters/Accounting/Resources/JournalItemResource.php`
- `src/Filament/Clusters/Accounting/Resources/JournalItemResource/Pages/ListJournalItems.php`
- `src/Filament/Clusters/Accounting/Resources/JournalItemResource/Tables/JournalItemsTable.php`
- `src/Filament/Clusters/Configuration.php`
- `src/Filament/Clusters/Configuration/Resources/AccountResource.php`
- `src/Filament/Clusters/Configuration/Resources/AccountResource/Pages/ManageAccounts.php`
- `src/Filament/Clusters/Configuration/Resources/CashRoundingResource.php`
- `src/Filament/Clusters/Configuration/Resources/CashRoundingResource/Pages/CreateCashRounding.php`
- `src/Filament/Clusters/Configuration/Resources/CashRoundingResource/Pages/EditCashRounding.php`
- `src/Filament/Clusters/Configuration/Resources/CashRoundingResource/Pages/ListCashRoundings.php`
- `src/Filament/Clusters/Configuration/Resources/CashRoundingResource/Pages/ViewCashRounding.php`
- `src/Filament/Clusters/Configuration/Resources/CurrencyResource.php`
- `src/Filament/Clusters/Configuration/Resources/CurrencyResource/Pages/CreateCurrency.php`
- `src/Filament/Clusters/Configuration/Resources/CurrencyResource/Pages/EditCurrency.php`
- `src/Filament/Clusters/Configuration/Resources/CurrencyResource/Pages/ListCurrencies.php`
- `src/Filament/Clusters/Configuration/Resources/CurrencyResource/Pages/ViewCurrency.php`
- `src/Filament/Clusters/Configuration/Resources/FiscalPositionResource.php`
- `src/Filament/Clusters/Configuration/Resources/FiscalPositionResource/Pages/CreateFiscalPosition.php`
- `src/Filament/Clusters/Configuration/Resources/FiscalPositionResource/Pages/EditFiscalPosition.php`
- `src/Filament/Clusters/Configuration/Resources/FiscalPositionResource/Pages/ListFiscalPositions.php`
- `src/Filament/Clusters/Configuration/Resources/FiscalPositionResource/Pages/ViewFiscalPosition.php`
- `src/Filament/Clusters/Configuration/Resources/IncotermResource.php`
- `src/Filament/Clusters/Configuration/Resources/IncotermResource/Pages/ManageIncoterms.php`
- `src/Filament/Clusters/Configuration/Resources/JournalResource.php`
- `src/Filament/Clusters/Configuration/Resources/JournalResource/Pages/CreateJournal.php`
- `src/Filament/Clusters/Configuration/Resources/JournalResource/Pages/EditJournal.php`
- `src/Filament/Clusters/Configuration/Resources/JournalResource/Pages/ListJournals.php`
- `src/Filament/Clusters/Configuration/Resources/JournalResource/Pages/ManageJournalEntries.php`
- `src/Filament/Clusters/Configuration/Resources/JournalResource/Pages/ViewJournal.php`
- `src/Filament/Clusters/Configuration/Resources/PaymentTermResource.php`
- `src/Filament/Clusters/Configuration/Resources/PaymentTermResource/Pages/CreatePaymentTerm.php`
- `src/Filament/Clusters/Configuration/Resources/PaymentTermResource/Pages/EditPaymentTerm.php`
- `src/Filament/Clusters/Configuration/Resources/PaymentTermResource/Pages/ListPaymentTerms.php`
- `src/Filament/Clusters/Configuration/Resources/PaymentTermResource/Pages/ViewPaymentTerm.php`
- `src/Filament/Clusters/Configuration/Resources/ProductAttributeResource.php`
- `src/Filament/Clusters/Configuration/Resources/ProductAttributeResource/Pages/CreateProductAttribute.php`
- `src/Filament/Clusters/Configuration/Resources/ProductAttributeResource/Pages/EditProductAttribute.php`
- `src/Filament/Clusters/Configuration/Resources/ProductAttributeResource/Pages/ListProductAttributes.php`
- `src/Filament/Clusters/Configuration/Resources/ProductAttributeResource/Pages/ViewProductAttribute.php`
- `src/Filament/Clusters/Configuration/Resources/ProductCategoryResource.php`
- `src/Filament/Clusters/Configuration/Resources/ProductCategoryResource/Pages/CreateProductCategory.php`
- `src/Filament/Clusters/Configuration/Resources/ProductCategoryResource/Pages/EditProductCategory.php`
- `src/Filament/Clusters/Configuration/Resources/ProductCategoryResource/Pages/ListProductCategories.php`
- `src/Filament/Clusters/Configuration/Resources/ProductCategoryResource/Pages/ManageProducts.php`
- `src/Filament/Clusters/Configuration/Resources/ProductCategoryResource/Pages/ViewProductCategory.php`
- `src/Filament/Clusters/Configuration/Resources/TaxGroupResource.php`
- `src/Filament/Clusters/Configuration/Resources/TaxGroupResource/Pages/CreateTaxGroup.php`
- `src/Filament/Clusters/Configuration/Resources/TaxGroupResource/Pages/EditTaxGroup.php`
- `src/Filament/Clusters/Configuration/Resources/TaxGroupResource/Pages/ListTaxGroups.php`
- `src/Filament/Clusters/Configuration/Resources/TaxGroupResource/Pages/ViewTaxGroup.php`
- `src/Filament/Clusters/Configuration/Resources/TaxResource.php`
- `src/Filament/Clusters/Configuration/Resources/TaxResource/Pages/CreateTax.php`
- `src/Filament/Clusters/Configuration/Resources/TaxResource/Pages/EditTax.php`
- `src/Filament/Clusters/Configuration/Resources/TaxResource/Pages/ListTaxes.php`
- `src/Filament/Clusters/Configuration/Resources/TaxResource/Pages/ViewTax.php`
- `src/Filament/Clusters/Customers.php`
- `src/Filament/Clusters/Customers/Resources/CreditNoteResource.php`
- `src/Filament/Clusters/Customers/Resources/CreditNoteResource/Pages/CreateCreditNote.php`
- `src/Filament/Clusters/Customers/Resources/CreditNoteResource/Pages/EditCreditNote.php`
- `src/Filament/Clusters/Customers/Resources/CreditNoteResource/Pages/ListCreditNotes.php`
- `src/Filament/Clusters/Customers/Resources/CreditNoteResource/Pages/ManagePayments.php`
- `src/Filament/Clusters/Customers/Resources/CreditNoteResource/Pages/ViewCreditNote.php`
- `src/Filament/Clusters/Customers/Resources/CustomerResource.php`
- `src/Filament/Clusters/Customers/Resources/CustomerResource/Pages/CreateCustomer.php`
- `src/Filament/Clusters/Customers/Resources/CustomerResource/Pages/EditCustomer.php`
- `src/Filament/Clusters/Customers/Resources/CustomerResource/Pages/ListCustomers.php`
- `src/Filament/Clusters/Customers/Resources/CustomerResource/Pages/ManageAddresses.php`
- `src/Filament/Clusters/Customers/Resources/CustomerResource/Pages/ManageBankAccounts.php`
- `src/Filament/Clusters/Customers/Resources/CustomerResource/Pages/ManageContacts.php`
- `src/Filament/Clusters/Customers/Resources/CustomerResource/Pages/ViewCustomer.php`
- `src/Filament/Clusters/Customers/Resources/InvoiceResource.php`
- `src/Filament/Clusters/Customers/Resources/InvoiceResource/Pages/CreateInvoice.php`
- `src/Filament/Clusters/Customers/Resources/InvoiceResource/Pages/EditInvoice.php`
- `src/Filament/Clusters/Customers/Resources/InvoiceResource/Pages/ListInvoices.php`
- `src/Filament/Clusters/Customers/Resources/InvoiceResource/Pages/ManagePayments.php`
- `src/Filament/Clusters/Customers/Resources/InvoiceResource/Pages/ViewInvoice.php`
- `src/Filament/Clusters/Customers/Resources/PaymentResource.php`
- `src/Filament/Clusters/Customers/Resources/PaymentResource/Pages/CreatePayment.php`
- `src/Filament/Clusters/Customers/Resources/PaymentResource/Pages/EditPayment.php`
- `src/Filament/Clusters/Customers/Resources/PaymentResource/Pages/ListPayments.php`
- `src/Filament/Clusters/Customers/Resources/PaymentResource/Pages/ManageInvoices.php`
- `src/Filament/Clusters/Customers/Resources/PaymentResource/Pages/ViewPayment.php`
- `src/Filament/Clusters/Customers/Resources/ProductResource.php`
- `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/CreateProduct.php`
- `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/EditProduct.php`
- `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/ListProducts.php`
- `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/ManageAttributes.php`
- `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/ManageBillsOfMaterials.php`
- `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/ManageVariants.php`
- `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/ViewProduct.php`
- `src/Filament/Clusters/PluginSettings.php`
- `src/Filament/Clusters/Reporting.php`
- `src/Filament/Clusters/Reporting/Pages/AgedPayable.php`
- `src/Filament/Clusters/Reporting/Pages/AgedReceivable.php`
- `src/Filament/Clusters/Reporting/Pages/BalanceSheet.php`
- `src/Filament/Clusters/Reporting/Pages/Concerns/NormalizeDateFilter.php`
- `src/Filament/Clusters/Reporting/Pages/Concerns/ShowsCurrencyNotice.php`
- `src/Filament/Clusters/Reporting/Pages/Exports/AgedPayableExport.php`
- `src/Filament/Clusters/Reporting/Pages/Exports/AgedReceivableExport.php`
- `src/Filament/Clusters/Reporting/Pages/Exports/BalanceSheetExport.php`
- `src/Filament/Clusters/Reporting/Pages/Exports/GeneralLedgerExport.php`
- `src/Filament/Clusters/Reporting/Pages/Exports/PartnerLedgerExport.php`
- `src/Filament/Clusters/Reporting/Pages/Exports/ProfitAndLossExport.php`
- `src/Filament/Clusters/Reporting/Pages/Exports/TrialBalanceExport.php`
- `src/Filament/Clusters/Reporting/Pages/GeneralLedger.php`
- `src/Filament/Clusters/Reporting/Pages/PartnerLedger.php`
- `src/Filament/Clusters/Reporting/Pages/ProfitLoss.php`
- `src/Filament/Clusters/Reporting/Pages/TrialBalance.php`
- `src/Filament/Clusters/Settings/Pages/ManageCustomerInvoice.php`
- `src/Filament/Clusters/Settings/Pages/ManageDefaultAccounts.php`
- `src/Filament/Clusters/Settings/Pages/ManageProducts.php`
- `src/Filament/Clusters/Settings/Pages/ManageTaxes.php`
- `src/Filament/Clusters/Vendors.php`
- `src/Filament/Clusters/Vendors/Resources/BillResource.php`
- `src/Filament/Clusters/Vendors/Resources/BillResource/Pages/CreateBill.php`
- `src/Filament/Clusters/Vendors/Resources/BillResource/Pages/EditBill.php`
- `src/Filament/Clusters/Vendors/Resources/BillResource/Pages/ListBills.php`
- `src/Filament/Clusters/Vendors/Resources/BillResource/Pages/ManagePayments.php`
- `src/Filament/Clusters/Vendors/Resources/BillResource/Pages/ViewBill.php`
- `src/Filament/Clusters/Vendors/Resources/PaymentResource.php`
- `src/Filament/Clusters/Vendors/Resources/PaymentResource/Pages/CreatePayment.php`
- `src/Filament/Clusters/Vendors/Resources/PaymentResource/Pages/EditPayment.php`
- `src/Filament/Clusters/Vendors/Resources/PaymentResource/Pages/ListPayments.php`
- `src/Filament/Clusters/Vendors/Resources/PaymentResource/Pages/ManageBills.php`
- `src/Filament/Clusters/Vendors/Resources/PaymentResource/Pages/ViewPayment.php`
- `src/Filament/Clusters/Vendors/Resources/ProductResource.php`
- `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/CreateProduct.php`
- `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/EditProduct.php`
- `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ListProducts.php`
- `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ManageAttributes.php`
- `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ManageBillsOfMaterials.php`
- `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ManageMoves.php`
- `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ManageVariants.php`
- `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ViewProduct.php`
- `src/Filament/Clusters/Vendors/Resources/RefundResource.php`
- `src/Filament/Clusters/Vendors/Resources/RefundResource/Pages/CreateRefund.php`
- `src/Filament/Clusters/Vendors/Resources/RefundResource/Pages/EditRefund.php`
- `src/Filament/Clusters/Vendors/Resources/RefundResource/Pages/ListRefunds.php`
- `src/Filament/Clusters/Vendors/Resources/RefundResource/Pages/ManagePayments.php`
- `src/Filament/Clusters/Vendors/Resources/RefundResource/Pages/ViewRefund.php`
- `src/Filament/Clusters/Vendors/Resources/VendorResource.php`
- `src/Filament/Clusters/Vendors/Resources/VendorResource/Pages/CreateVendor.php`
- `src/Filament/Clusters/Vendors/Resources/VendorResource/Pages/EditVendor.php`
- `src/Filament/Clusters/Vendors/Resources/VendorResource/Pages/ListVendors.php`
- `src/Filament/Clusters/Vendors/Resources/VendorResource/Pages/ManageAddresses.php`
- `src/Filament/Clusters/Vendors/Resources/VendorResource/Pages/ManageBankAccounts.php`
- `src/Filament/Clusters/Vendors/Resources/VendorResource/Pages/ManageContacts.php`
- `src/Filament/Clusters/Vendors/Resources/VendorResource/Pages/ViewVendor.php`
- `src/Filament/Clusters/Vendors/Resources/VendorResource/RelationManagers/BankAccountsRelationManager.php`
- `src/Filament/Concerns/GatesAccountingSetup.php`
- `src/Filament/Exports/JournalEntryExporter.php`
- `src/Filament/Exports/JournalItemExporter.php`
- `src/Filament/Pages/Overview.php`
- `src/Filament/Pages/Settings/ManageCustomerInvoice.php`
- `src/Filament/Pages/Settings/ManageDefaultAccounts.php`
- `src/Filament/Pages/Settings/ManageProducts.php`
- `src/Filament/Pages/Settings/ManageTaxes.php`
- `src/Filament/Widgets/JournalChartWidget.php`
- `src/Filament/Widgets/JournalChartsWidget.php`

## Cross-plugin namespaces imported

- `Account`
- `Chatter`
- `Field`
- `Inventory`
- `Manufacturing`
- `Partner`
- `PluginManager`
- `Product`
- `Security`
- `Support`
- `TableViews`

## Existing tests

- `tests/Feature/Filament/AgedPayableTest.php`
- `tests/Feature/Filament/AgedReceivableTest.php`
- `tests/Feature/Filament/BalanceSheetTest.php`
- `tests/Feature/Filament/GeneralLedgerTest.php`
- `tests/Feature/Filament/PartnerLedgerTest.php`
- `tests/Feature/Filament/ProfitLossTest.php`
- `tests/Feature/Filament/ResourceGlobalSearchSmokeTest.php`
- `tests/Feature/Filament/TrialBalanceTest.php`
- `tests/Helpers/ReportHelper.php`
