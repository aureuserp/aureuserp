# purchases Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `CurrencyResource`

- File: `src/Filament/Admin/Clusters/Configurations/Resources/CurrencyResource.php`
- Model: `Currency::class`
- Registered pages/routes:
  - `index` -> `ListCurrencies` at `/`
  - `create` -> `CreateCurrency` at `/create`
  - `edit` -> `EditCurrency` at `/{record}/edit`
  - `view` -> `ViewCurrency` at `/{record}`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Admin/Clusters/Configurations/Resources/CurrencyResource/Pages/CreateCurrency.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Configurations/Resources/CurrencyResource/Pages/EditCurrency.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Configurations/Resources/CurrencyResource/Pages/ListCurrencies.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Configurations/Resources/CurrencyResource/Pages/ViewCurrency.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PackagingResource`

- File: `src/Filament/Admin/Clusters/Configurations/Resources/PackagingResource.php`
- Model: `Packaging::class`
- Registered pages/routes:
  - `index` -> `ManagePackagings` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Admin/Clusters/Configurations/Resources/PackagingResource/Pages/ManagePackagings.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProductAttributeResource`

- File: `src/Filament/Admin/Clusters/Configurations/Resources/ProductAttributeResource.php`
- Model: `Attribute::class`
- Registered pages/routes:
  - `index` -> `ListProductAttributes` at `/`
  - `create` -> `CreateProductAttribute` at `/create`
  - `view` -> `ViewProductAttribute` at `/{record}`
  - `edit` -> `EditProductAttribute` at `/{record}/edit`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Admin/Clusters/Configurations/Resources/ProductAttributeResource/Pages/CreateProductAttribute.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Configurations/Resources/ProductAttributeResource/Pages/EditProductAttribute.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Configurations/Resources/ProductAttributeResource/Pages/ListProductAttributes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Configurations/Resources/ProductAttributeResource/Pages/ViewProductAttribute.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProductCategoryResource`

- File: `src/Filament/Admin/Clusters/Configurations/Resources/ProductCategoryResource.php`
- Model: `Category::class`
- Registered pages/routes:
  - `index` -> `ListProductCategories` at `/`
  - `create` -> `CreateProductCategory` at `/create`
  - `view` -> `ViewProductCategory` at `/{record}`
  - `edit` -> `EditProductCategory` at `/{record}/edit`
  - `products` -> `ManageProducts` at `/{record}/products`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Admin/Clusters/Configurations/Resources/ProductCategoryResource/Pages/CreateProductCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Configurations/Resources/ProductCategoryResource/Pages/EditProductCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Configurations/Resources/ProductCategoryResource/Pages/ListProductCategories.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Configurations/Resources/ProductCategoryResource/Pages/ManageProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Configurations/Resources/ProductCategoryResource/Pages/ViewProductCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `UOMCategoryResource`

- File: `src/Filament/Admin/Clusters/Configurations/Resources/UOMCategoryResource.php`
- Model: `UOMCategory::class`
- Registered pages/routes:
  - `index` -> `ListUOMCategories` at `/`
  - `create` -> `CreateUOMCategory` at `/create`
  - `view` -> `ViewUOMCategory` at `/{record}`
  - `edit` -> `EditUOMCategory` at `/{record}/edit`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Admin/Clusters/Configurations/Resources/UOMCategoryResource/Pages/CreateUOMCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Configurations/Resources/UOMCategoryResource/Pages/EditUOMCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Configurations/Resources/UOMCategoryResource/Pages/ListUOMCategories.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Configurations/Resources/UOMCategoryResource/Pages/ViewUOMCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `VendorPriceResource`

- File: `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource.php`
- Model: `ProductSupplier::class`
- Registered pages/routes:
  - `index` -> `ListVendorPrices` at `/`
  - `create` -> `CreateVendorPrice` at `/create`
  - `view` -> `ViewVendorPrice` at `/{record}`
  - `edit` -> `EditVendorPrice` at `/{record}/edit`
- Form/table/infolist fields discovered: `Select: partner_id`, `TextInput: product_name`, `TextInput: product_code`, `TextInput: delay`, `Select: product_id`, `TextInput: min_qty`, `TextInput: price`, `Select: currency_id`, `DatePicker: starts_at`, `DatePicker: ends_at`, `TextInput: discount`, `Select: company_id`, `TextEntry: partner.name`, `TextEntry: product_name`, `TextEntry: product_code`, `TextEntry: delay`, `TextEntry: product.name`, `TextEntry: min_qty`, `TextEntry: price`, `TextEntry: currency.name`, `TextEntry: starts_at`, `TextEntry: ends_at`, `TextEntry: discount`, `TextEntry: company.name`, `TextEntry: created_at`, `TextEntry: updated_at`, `TextEntry: creator.name`, `TextColumn: partner.name`, `TextColumn: product.name`, `TextColumn: product_name`, `TextColumn: product_code`, `TextColumn: starts_at`, `TextColumn: ends_at`, `TextColumn: company.name`, `TextColumn: min_qty`, `TextColumn: price`, `TextColumn: discount`, `TextColumn: currency.name`, `TextColumn: created_at`, `TextColumn: updated_at`, `TextInput: price_from`, `TextInput: price_to`, `TextInput: min_qty_from`, `TextInput: min_qty_to`, `DatePicker: starts_from`, `DatePicker: ends_before`, `DatePicker: created_from`, `DatePicker: created_until`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource/Pages/CreateVendorPrice.php` - Creates a new model record through the resource form.
  - `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource/Pages/EditVendorPrice.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource/Pages/ListVendorPrices.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource/Pages/ViewVendorPrice.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource/Schemas/VendorPriceForm.php`
  - `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource/Schemas/VendorPriceInfolist.php`
  - `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource/Tables/VendorPricesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `OrderResource`

- File: `src/Filament/Admin/Clusters/Orders/Resources/OrderResource.php`
- Model: `Order::class`
- Form/table/infolist fields discovered: `Select: vendors`, `TextInput: subject`, `FileUpload: attachment`, `Select: partner_id`, `TextInput: partner_reference`, `Select: requisition_id`, `Select: currency_id`, `DateTimePicker: approved_at`, `DateTimePicker: ordered_at`, `DateTimePicker: planned_at`, `Select: operation_type_id`, `Select: user_id`, `Select: company_id`, `TextInput: origin`, `Select: incoterm_id`, `TextInput: incoterm_location`, `Select: payment_term_id`, `RichEditor: description`, `Repeater: products`, `Select: product_id`, `TextInput: product_qty`, `TextInput: qty_received`, `TextInput: qty_received_manual`, `TextInput: qty_invoiced`, `Select: uom_id`, `TextInput: product_packaging_qty`, `Select: product_packaging_id`, `TextInput: price_unit`, `Select: taxes`, `TextInput: discount`, `TextInput: price_subtotal`, `Hidden: product_uom_qty`, `Hidden: price_tax`, `Hidden: price_total`, `Hidden: from_requisition`, `TextEntry: name`, `TextEntry: partner.name`, `TextEntry: partner_reference`, `TextEntry: requisition.name`, `TextEntry: currency.name`, `TextEntry: approved_at`, `TextEntry: ordered_at`, `TextEntry: planned_at`, `TextEntry: product_qty`, `TextEntry: qty_received`, `TextEntry: qty_invoiced`, `TextEntry: uom`, `TextEntry: product_packaging_qty`, `TextEntry: productPackaging`, `TextEntry: price_unit`, `TextEntry: taxes`, `TextEntry: discount`, `TextEntry: price_subtotal`, `TextEntry: user.name`, `TextEntry: company.name`, `TextEntry: reference`, `TextEntry: incoterm.name`, `TextEntry: paymentTerm.name`, `TextEntry: description`, `IconColumn: priority`, `TextColumn: partner_reference`, `TextColumn: name`, `TextColumn: partner.name`, `TextColumn: company.name`, `TextColumn: user.name`, `TextColumn: ordered_at`, `TextColumn: origin`, `TextColumn: untaxed_amount`, `TextColumn: total_amount`, `TextColumn: state`, `TextColumn: invoice_status`, `TextColumn: receipt_status`
- Actions discovered: `ChatterAction`, `SendEmailAction`, `SendPOEmailAction`, `PrintRFQAction`, `PrintPOAction`, `DraftAction`, `ConfirmAction`, `ConfirmReceiptDateAction`, `CreateBillAction`, `LockAction`, `UnlockAction`, `CancelAction`, `DeleteAction`, `CreateAction`, `Action: openProduct`, `ActivityTableAction`, `ViewAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `SendEmailAction` - inspect the configured callback and target records before changing it.
  - `SendPOEmailAction` - inspect the configured callback and target records before changing it.
  - `PrintRFQAction` - inspect the configured callback and target records before changing it.
  - `PrintPOAction` - inspect the configured callback and target records before changing it.
  - `DraftAction` - inspect the configured callback and target records before changing it.
  - `ConfirmAction` - inspect the configured callback and target records before changing it.
  - `ConfirmReceiptDateAction` - inspect the configured callback and target records before changing it.
  - `CreateBillAction` - inspect the configured callback and target records before changing it.
  - `LockAction` - inspect the configured callback and target records before changing it.
  - `UnlockAction` - inspect the configured callback and target records before changing it.
  - `CancelAction` - inspect the configured callback and target records before changing it.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `Action: openProduct` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/CancelAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/ConfirmAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/ConfirmReceiptDateAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/CreateBillAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/DraftAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/LockAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/PrintPOAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/PrintRFQAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/SendEmailAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/SendPOEmailAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/UnlockAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Pages/CreateOrder.php` - Creates a new model record through the resource form.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Pages/EditOrder.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Pages/ListOrders.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Pages/ManageBills.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Pages/ManageReceipts.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Pages/ViewOrder.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Schemas/OrderForm.php`
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Schemas/OrderInfolist.php`
  - `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Tables/OrdersTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PurchaseAgreementResource`

- File: `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource.php`
- Model: `Requisition::class`
- Registered pages/routes:
  - `index` -> `ListPurchaseAgreements` at `/`
  - `create` -> `CreatePurchaseAgreement` at `/create`
  - `edit` -> `EditPurchaseAgreement` at `/{record}/edit`
  - `view` -> `ViewPurchaseAgreement` at `/{record}/view`
  - `rfqs` -> `ManageRfqs` at `/{record}/rfqs`
- Form/table/infolist fields discovered: `Select: partner_id`, `Select: user_id`, `Select: type`, `Select: currency_id`, `DatePicker: starts_at`, `DatePicker: ends_at`, `TextInput: reference`, `Select: company_id`, `RichEditor: description`, `Repeater: lines`, `Select: product_id`, `TextInput: qty`, `TextInput: ordered_qty`, `Select: uom_id`, `TextInput: price_unit`, `TextEntry: partner.name`, `TextEntry: user.name`, `TextEntry: type`, `TextEntry: currency.name`, `TextEntry: starts_at`, `TextEntry: ends_at`, `TextEntry: reference`, `TextEntry: company.name`, `TextEntry: product.name`, `TextEntry: qty`, `TextEntry: ordered_qty`, `TextEntry: uom.name`, `TextEntry: price_unit`, `TextEntry: description`, `TextEntry: created_at`, `TextEntry: creator.name`, `TextEntry: updated_at`, `TextColumn: name`, `TextColumn: partner.name`, `TextColumn: type`, `TextColumn: user.name`, `TextColumn: company.name`, `TextColumn: starts_at`, `TextColumn: ends_at`, `TextColumn: reference`, `TextColumn: state`
- Actions discovered: `Action: create`, `ChatterAction`, `Action: confirm`, `Action: close`, `Action: cancelRecord`, `Action: print`, `DeleteAction`, `CreateAction`, `ViewAction`, `ActivityTableAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `Action: create` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `Action: confirm` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: close` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: cancelRecord` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: print` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Pages/CreatePurchaseAgreement.php` - Creates a new model record through the resource form.
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Pages/EditPurchaseAgreement.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Pages/ListPurchaseAgreements.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Pages/ManageRfqs.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Pages/ViewPurchaseAgreement.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Schemas/PurchaseAgreementForm.php`
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Schemas/PurchaseAgreementInfolist.php`
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Tables/PurchaseAgreementsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PurchaseOrderBillResource`

- File: `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderBillResource.php`
- Model: inherited/dynamic
- Registered pages/routes:
  - `view` -> `ViewBill` at `/{record}/view`
  - `edit` -> `EditBill` at `/{record}/edit`
  - `payments` -> `ManagePayments` at `/{record}/payments`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderBillResource/Pages/EditBill.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderBillResource/Pages/ManagePayments.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderBillResource/Pages/ViewBill.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PurchaseOrderReceiptResource`

- File: `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderReceiptResource.php`
- Model: inherited/dynamic
- Registered pages/routes:
  - `view` -> `ViewReceipt` at `/{record}/view`
  - `edit` -> `EditReceipt` at `/{record}/edit`
  - `moves` -> `ManageMoves` at `/{record}/moves`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderReceiptResource/Pages/EditReceipt.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderReceiptResource/Pages/ManageMoves.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderReceiptResource/Pages/ViewReceipt.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PurchaseOrderResource`

- File: `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource.php`
- Model: `PurchaseOrder::class`
- Registered pages/routes:
  - `index` -> `ListPurchaseOrders` at `/`
  - `create` -> `CreatePurchaseOrder` at `/create`
  - `view` -> `ViewPurchaseOrder` at `/{record}`
  - `edit` -> `EditPurchaseOrder` at `/{record}/edit`
  - `bills` -> `ManageBills` at `/{record}/bills`
  - `operations` -> `ManageReceipts` at `/{record}/receipts`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource/Pages/CreatePurchaseOrder.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource/Pages/EditPurchaseOrder.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource/Pages/ListPurchaseOrders.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource/Pages/ManageBills.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource/Pages/ManageReceipts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource/Pages/ViewPurchaseOrder.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource/Tables/PurchaseOrdersTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `QuotationBillResource`

- File: `src/Filament/Admin/Clusters/Orders/Resources/QuotationBillResource.php`
- Model: `Bill::class`
- Registered pages/routes:
  - `view` -> `ViewBill` at `/{record}/view`
  - `edit` -> `EditBill` at `/{record}/edit`
  - `payments` -> `ManagePayments` at `/{record}/payments`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Admin/Clusters/Orders/Resources/QuotationBillResource/Pages/EditBill.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/QuotationBillResource/Pages/ManagePayments.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/QuotationBillResource/Pages/ViewBill.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `QuotationReceiptResource`

- File: `src/Filament/Admin/Clusters/Orders/Resources/QuotationReceiptResource.php`
- Model: `Receipt::class`
- Registered pages/routes:
  - `view` -> `ViewReceipt` at `/{record}/view`
  - `edit` -> `EditReceipt` at `/{record}/edit`
  - `moves` -> `ManageMoves` at `/{record}/moves`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ViewAction`, `EditAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
- Supporting classes:
  - `src/Filament/Admin/Clusters/Orders/Resources/QuotationReceiptResource/Pages/EditReceipt.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/QuotationReceiptResource/Pages/ManageMoves.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/QuotationReceiptResource/Pages/ViewReceipt.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/QuotationReceiptResource/Tables/QuotationReceiptsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `QuotationResource`

- File: `src/Filament/Admin/Clusters/Orders/Resources/QuotationResource.php`
- Model: `Quotation::class`
- Registered pages/routes:
  - `index` -> `ListQuotations` at `/`
  - `create` -> `CreateQuotation` at `/create`
  - `view` -> `ViewQuotation` at `/{record}`
  - `edit` -> `EditQuotation` at `/{record}/edit`
  - `bills` -> `ManageBills` at `/{record}/bills`
  - `operations` -> `ManageReceipts` at `/{record}/receipts`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `CreateAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Admin/Clusters/Orders/Resources/QuotationResource/Pages/CreateQuotation.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/QuotationResource/Pages/EditQuotation.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/QuotationResource/Pages/ListQuotations.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/QuotationResource/Pages/ManageBills.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/QuotationResource/Pages/ManageReceipts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/QuotationResource/Pages/ViewQuotation.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `VendorResource`

- File: `src/Filament/Admin/Clusters/Orders/Resources/VendorResource.php`
- Model: `Partner::class`
- Registered pages/routes:
  - `index` -> `ListVendors` at `/`
  - `create` -> `CreateVendor` at `/create`
  - `view` -> `ViewVendor` at `/{record}`
  - `edit` -> `EditVendor` at `/{record}/edit`
  - `contacts` -> `ManageContacts` at `/{record}/contacts`
  - `addresses` -> `ManageAddresses` at `/{record}/addresses`
  - `bills` -> `ManageBills` at `/{record}/bills`
  - `purchases` -> `ManagePurchases` at `/{record}/purchases`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ViewAction`, `EditAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
- Supporting classes:
  - `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/CreateVendor.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/EditVendor.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/ListVendors.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/ManageAddresses.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/ManageBills.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/ManageContacts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/ManagePurchases.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/ViewVendor.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProductResource`

- File: `src/Filament/Admin/Clusters/Products/Resources/ProductResource.php`
- Model: `Product::class`
- Registered pages/routes:
  - `index` -> `ListProducts` at `/`
  - `create` -> `CreateProduct` at `/create`
  - `view` -> `ViewProduct` at `/{record}`
  - `edit` -> `EditProduct` at `/{record}/edit`
  - `attributes` -> `ManageAttributes` at `/{record}/attributes`
  - `variants` -> `ManageVariants` at `/{record}/variants`
  - `vendors` -> `ManageVendors` at `/{record}/vendors`
- Form/table/infolist fields discovered: `Select: product_id`
- Actions discovered: `CreateAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/CreateProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/EditProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ListProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ManageAttributes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ManageBillsOfMaterials.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ManageMoves.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ManageQuantities.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ManageVariants.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ManageVendors.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ViewProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Tables/ProductsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `OrderResource`

- File: `src/Filament/Customer/Clusters/Account/Resources/OrderResource.php`
- Model: `Order::class`
- Form/table/infolist fields discovered: `TextEntry: total_amount`, `TextEntry: name`, `TextEntry: ordered_at`, `TextEntry: approved_at`, `TextEntry: untaxed_amount`, `TextEntry: tax_amount`, `TextColumn: name`, `TextColumn: approved_at`, `TextColumn: invoice_status`, `TextColumn: total_amount`
- Actions discovered: `Action: accept`, `Action: decline`, `Action: print`, `ViewAction`
- Action effects:
  - `Action: accept` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: decline` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: print` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ViewAction` - opens a read-only record view.
- Supporting classes:
  - `src/Filament/Customer/Clusters/Account/Resources/OrderResource/Schemas/OrderInfolist.php`
  - `src/Filament/Customer/Clusters/Account/Resources/OrderResource/Tables/OrdersTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PurchaseOrderResource`

- File: `src/Filament/Customer/Clusters/Account/Resources/PurchaseOrderResource.php`
- Model: `PurchaseOrder::class`
- Registered pages/routes:
  - `index` -> `ListPurchaseOrders` at `/`
  - `view` -> `ViewPurchaseOrder` at `/{record}`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Customer/Clusters/Account/Resources/PurchaseOrderResource/Pages/ListPurchaseOrders.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Customer/Clusters/Account/Resources/PurchaseOrderResource/Pages/ViewPurchaseOrder.php` - Displays a read-only record/infolist and record actions.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `QuotationResource`

- File: `src/Filament/Customer/Clusters/Account/Resources/QuotationResource.php`
- Model: `PurchaseOrder::class`
- Registered pages/routes:
  - `index` -> `ListQuotations` at `/`
  - `view` -> `ViewQuotation` at `/{record}`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Customer/Clusters/Account/Resources/QuotationResource/Pages/ListQuotations.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Customer/Clusters/Account/Resources/QuotationResource/Pages/ViewQuotation.php` - Displays a read-only record/infolist and record actions.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

# Standalone/custom pages

- `src/Filament/Admin/Clusters/Settings/Pages/ManageOrders.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Admin/Clusters/Settings/Pages/ManageProducts.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Admin/Pages/Settings/ManageOrders.php` - Inspect the parent class and actions to determine mutation and navigation effects.
- `src/Filament/Admin/Pages/Settings/ManageProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
