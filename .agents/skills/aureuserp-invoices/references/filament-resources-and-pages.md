# invoices Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `BankAccountResource`

- File: `src/Filament/Clusters/Configuration/Resources/BankAccountResource.php`
- Model: `BankAccount::class`
- Registered pages/routes:
  - `index` -> `ListBankAccounts` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/BankAccountResource/Pages/ListBankAccounts.php` - Inspect the parent class and actions to determine mutation and navigation effects.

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

## `PaymentTermResource`

- File: `src/Filament/Clusters/Configuration/Resources/PaymentTermResource.php`
- Model: `PaymentTerm::class`
- Registered pages/routes:
  - `index` -> `ListPaymentTerms` at `/`
  - `create` -> `CreatePaymentTerm` at `/create`
  - `view` -> `ViewPaymentTerm` at `/{record}`
  - `edit` -> `EditPaymentTerm` at `/{record}/edit`
  - `payment-due-terms` -> `ManagePaymentDueTerm` at `/{record}/payment-due-terms`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/PaymentTermResource/Pages/CreatePaymentTerm.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/PaymentTermResource/Pages/EditPaymentTerm.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/PaymentTermResource/Pages/ListPaymentTerms.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/PaymentTermResource/Pages/ManagePaymentDueTerm.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/PaymentTermResource/Pages/ViewPaymentTerm.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/PaymentTermResource/RelationManagers/PaymentDueTermRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.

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
  - `view` -> `ViewTax` at `/{record}`
  - `edit` -> `EditTax` at `/{record}/edit`
  - `manage-distribution-for-invoice` -> `ManageDistributionForInvoice` at `/{record}/manage-distribution-for-invoice`
  - `manage-distribution-for-refunds` -> `ManageDistributionForRefund` at `/{record}/manage-distribution-for-refunds`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/TaxResource/Pages/CreateTax.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/TaxResource/Pages/EditTax.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/TaxResource/Pages/ListTaxes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/TaxResource/Pages/ManageDistributionForInvoice.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/TaxResource/Pages/ManageDistributionForRefund.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/TaxResource/Pages/ViewTax.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/TaxResource/RelationManagers/DistributionForInvoiceRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/TaxResource/RelationManagers/DistributionForRefundRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.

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
- Actions discovered: `Action: openProduct`, `ViewAction`, `EditAction`
- Action effects:
  - `Action: openProduct` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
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
  - `bank-account` -> `ManageBankAccounts` at `/{record}/bank-accounts`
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
  - `index` -> `ListPayments` at `/`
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
  - `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/ManageMoves.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/ManageQuantities.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/ManageVariants.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/ManageVendors.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/ProductResource/Pages/ViewProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Customers/Resources/ProductResource/Tables/ProductsTable.php`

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
- Actions discovered: `Action: openProduct`, `ViewAction`, `EditAction`
- Action effects:
  - `Action: openProduct` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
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
  - `index` -> `ListPayments` at `/`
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
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/CreateProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/EditProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ListProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ManageAttributes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ManageBillsOfMaterials.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ManageMoves.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ManageQuantities.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ManageVariants.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ManageVendors.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Pages/ViewProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Vendors/Resources/ProductResource/Tables/ProductsTable.php`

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
- Actions discovered: none in local class (possibly inherited)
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

- `src/Filament/Clusters/Settings/Pages/Products.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Pages/Settings/Products.php` - Inspect the parent class and actions to determine mutation and navigation effects.
