# sales Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `ActivityPlanResource`

- File: `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource.php`
- Model: `ActivityPlan::class`
- Registered pages/routes:
  - `index` -> `ListActivityPlans` at `/`
  - `view` -> `ViewActivityPlan` at `/{record}`
  - `edit` -> `EditActivityPlan` at `/{record}/edit`
- Form/table/infolist fields discovered: `Select: activity_type_id`, `TextInput: summary`, `RichEditor: note`, `Select: responsible_type`, `Select: responsible_id`, `TextInput: delay_count`, `Select: delay_unit`, `Select: delay_from`, `TextEntry: activityType.name`, `TextEntry: summary`, `TextEntry: delay_count`, `TextEntry: delay_unit`, `TextEntry: delay_from`, `TextEntry: note`, `TextEntry: responsible_type`, `TextEntry: responsible.name`, `TextColumn: activityType.name`, `TextColumn: summary`, `TextColumn: responsible_type`, `TextColumn: responsible.name`, `TextColumn: delay_count`, `TextColumn: delay_unit`, `TextColumn: delay_from`, `TextColumn: creator.name`, `TextColumn: created_at`, `TextColumn: updated_at`, `TextInput: name`, `Select: company_id`, `Toggle: is_active`, `TextEntry: name`, `TextEntry: department.name`, `TextEntry: department.manager.name`, `TextEntry: company.name`, `IconEntry: is_active`, `TextColumn: name`, `TextColumn: department.name`, `TextColumn: department.manager.name`, `TextColumn: company.name`, `IconColumn: is_active`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/Pages/EditActivityPlan.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/Pages/ListActivityPlans.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/Pages/ViewActivityPlan.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/RelationManagers/ActivityTemplateRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/RelationManagers/ActivityTemplateRelationManager/Schemas/ActivityTemplateForm.php`
  - `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/RelationManagers/ActivityTemplateRelationManager/Schemas/ActivityTemplateInfolist.php`
  - `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/RelationManagers/ActivityTemplateRelationManager/Tables/ActivityTemplatesTable.php`
  - `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/Schemas/ActivityPlanForm.php`
  - `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/Schemas/ActivityPlanInfolist.php`
  - `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/Tables/ActivityPlansTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ActivityTypeResource`

- File: `src/Filament/Clusters/Configuration/Resources/ActivityTypeResource.php`
- Model: `ActivityType::class`
- Registered pages/routes:
  - `index` -> `ListActivityTypes` at `/`
  - `create` -> `CreateActivityType` at `/create`
  - `edit` -> `EditActivityType` at `/{record}/edit`
  - `view` -> `ViewActivityType` at `/{record}`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/ActivityTypeResource/Pages/CreateActivityType.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/ActivityTypeResource/Pages/EditActivityType.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/ActivityTypeResource/Pages/ListActivityTypes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/ActivityTypeResource/Pages/ViewActivityType.php` - Inspect the parent class and actions to determine mutation and navigation effects.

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

## `PackagingResource`

- File: `src/Filament/Clusters/Configuration/Resources/PackagingResource.php`
- Model: `Packaging::class`
- Registered pages/routes:
  - `index` -> `ManagePackagings` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/PackagingResource/Pages/ManagePackagings.php` - Inspect the parent class and actions to determine mutation and navigation effects.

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
- Actions discovered: none in local class (possibly inherited)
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

## `TagResource`

- File: `src/Filament/Clusters/Configuration/Resources/TagResource.php`
- Model: `Tag::class`
- Registered pages/routes:
  - `index` -> `ListTags` at `/`
- Form/table/infolist fields discovered: `TextInput: name`, `ColorPicker: color`, `TextEntry: name`, `TextColumn: name`, `ColorColumn: color`, `TextColumn: creator.name`
- Actions discovered: `CreateAction`, `ViewAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/TagResource/Pages/ListTags.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configuration/Resources/TagResource/Schemas/TagForm.php`
  - `src/Filament/Clusters/Configuration/Resources/TagResource/Schemas/TagInfolist.php`
  - `src/Filament/Clusters/Configuration/Resources/TagResource/Tables/TagsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TeamResource`

- File: `src/Filament/Clusters/Configuration/Resources/TeamResource.php`
- Model: `Team::class`
- Registered pages/routes:
  - `index` -> `ListTeams` at `/`
  - `create` -> `CreateTeam` at `/create`
  - `view` -> `ViewTeam` at `/{record}`
  - `edit` -> `EditTeam` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: user_id`, `Select: company_id`, `TextInput: invoiced_target`, `ColorPicker: color`, `Select: sales_team_members`, `Toggle: is_active`, `TextEntry: name`, `TextEntry: user.name`, `TextEntry: company.name`, `TextEntry: invoiced_target`, `TextEntry: members.name`, `IconEntry: is_active`, `TextColumn: id`, `TextColumn: company.name`, `TextColumn: user.name`, `ColorColumn: color`, `TextColumn: creator.name`, `TextColumn: name`, `IconColumn: is_active`, `TextColumn: invoiced_target`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `ChatterAction`, `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/TeamResource/Pages/CreateTeam.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Configuration/Resources/TeamResource/Pages/EditTeam.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configuration/Resources/TeamResource/Pages/ListTeams.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configuration/Resources/TeamResource/Pages/ViewTeam.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configuration/Resources/TeamResource/Schemas/TeamForm.php`
  - `src/Filament/Clusters/Configuration/Resources/TeamResource/Schemas/TeamInfolist.php`
  - `src/Filament/Clusters/Configuration/Resources/TeamResource/Tables/TeamsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `UOMCategoryResource`

- File: `src/Filament/Clusters/Configuration/Resources/UOMCategoryResource.php`
- Model: `UOMCategory::class`
- Registered pages/routes:
  - `index` -> `ListUOMCategories` at `/`
  - `create` -> `CreateUOMCategory` at `/create`
  - `view` -> `ViewUOMCategory` at `/{record}`
  - `edit` -> `EditUOMCategory` at `/{record}/edit`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configuration/Resources/UOMCategoryResource/Pages/CreateUOMCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/UOMCategoryResource/Pages/EditUOMCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/UOMCategoryResource/Pages/ListUOMCategories.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configuration/Resources/UOMCategoryResource/Pages/ViewUOMCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `CustomerResource`

- File: `src/Filament/Clusters/Orders/Resources/CustomerResource.php`
- Model: `Partner::class`
- Registered pages/routes:
  - `index` -> `ListCustomers` at `/`
  - `create` -> `CreateCustomer` at `/create`
  - `view` -> `ViewCustomer` at `/{record}`
  - `edit` -> `EditCustomer` at `/{record}/edit`
  - `contacts` -> `ManageContacts` at `/{record}/contacts`
  - `addresses` -> `ManageAddresses` at `/{record}/addresses`
  - `bank-account` -> `ManageBankAccounts` at `/{record}/bank-accounts`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `CreateAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Clusters/Orders/Resources/CustomerResource/Pages/CreateCustomer.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/CustomerResource/Pages/EditCustomer.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/CustomerResource/Pages/ListCustomers.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/CustomerResource/Pages/ManageAddresses.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/CustomerResource/Pages/ManageBankAccounts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/CustomerResource/Pages/ManageContacts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/CustomerResource/Pages/ViewCustomer.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/CustomerResource/Tables/CustomersTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `OrderDeliveryResource`

- File: `src/Filament/Clusters/Orders/Resources/OrderDeliveryResource.php`
- Model: inherited/dynamic
- Registered pages/routes:
  - `view` -> `ViewDelivery` at `/{record}/view`
  - `edit` -> `EditDelivery` at `/{record}/edit`
  - `moves` -> `ManageMoves` at `/{record}/moves`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Orders/Resources/OrderDeliveryResource/Pages/EditDelivery.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/OrderDeliveryResource/Pages/ManageMoves.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/OrderDeliveryResource/Pages/ViewDelivery.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `OrderInvoiceResource`

- File: `src/Filament/Clusters/Orders/Resources/OrderInvoiceResource.php`
- Model: inherited/dynamic
- Registered pages/routes:
  - `view` -> `ViewInvoice` at `/{record}/view`
  - `edit` -> `EditInvoice` at `/{record}/edit`
  - `payments` -> `ManagePayments` at `/{record}/payments`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Orders/Resources/OrderInvoiceResource/Pages/EditInvoice.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/OrderInvoiceResource/Pages/ManagePayments.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/OrderInvoiceResource/Pages/ViewInvoice.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `OrderResource`

- File: `src/Filament/Clusters/Orders/Resources/OrderResource.php`
- Model: `Order::class`
- Registered pages/routes:
  - `index` -> `ListOrders` at `/`
  - `create` -> `CreateOrder` at `/create`
  - `view` -> `ViewOrder` at `/{record}`
  - `edit` -> `EditOrder` at `/{record}/edit`
  - `invoices` -> `ManageInvoices` at `/{record}/invoices`
  - `operations` -> `ManageDeliveries` at `/{record}/deliveries`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Orders/Resources/OrderResource/Pages/CreateOrder.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/OrderResource/Pages/EditOrder.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/OrderResource/Pages/ListOrders.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/OrderResource/Pages/ManageDeliveries.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/OrderResource/Pages/ManageInvoices.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/OrderResource/Pages/ViewOrder.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `QuotationDeliveryResource`

- File: `src/Filament/Clusters/Orders/Resources/QuotationDeliveryResource.php`
- Model: `Delivery::class`
- Registered pages/routes:
  - `view` -> `ViewDelivery` at `/{record}/view`
  - `edit` -> `EditDelivery` at `/{record}/edit`
  - `moves` -> `ManageMoves` at `/{record}/moves`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ViewAction`, `EditAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
- Supporting classes:
  - `src/Filament/Clusters/Orders/Resources/QuotationDeliveryResource/Pages/EditDelivery.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/QuotationDeliveryResource/Pages/ManageMoves.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/QuotationDeliveryResource/Pages/ViewDelivery.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/QuotationDeliveryResource/Tables/QuotationDeliveriesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `QuotationInvoiceResource`

- File: `src/Filament/Clusters/Orders/Resources/QuotationInvoiceResource.php`
- Model: `Invoice::class`
- Registered pages/routes:
  - `view` -> `ViewInvoice` at `/{record}/view`
  - `edit` -> `EditInvoice` at `/{record}/edit`
  - `payments` -> `ManagePayments` at `/{record}/payments`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Orders/Resources/QuotationInvoiceResource/Pages/EditInvoice.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/QuotationInvoiceResource/Pages/ManagePayments.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/QuotationInvoiceResource/Pages/ViewInvoice.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `QuotationResource`

- File: `src/Filament/Clusters/Orders/Resources/QuotationResource.php`
- Model: `Order::class`
- Registered pages/routes:
  - `index` -> `ListQuotations` at `/`
  - `create` -> `CreateQuotation` at `/create`
  - `view` -> `ViewQuotation` at `/{record}`
  - `edit` -> `EditQuotation` at `/{record}/edit`
  - `invoices` -> `ManageInvoices` at `/{record}/invoices`
  - `operations` -> `ManageDeliveries` at `/{record}/deliveries`
- Form/table/infolist fields discovered: `Select: partners`, `TextInput: subject`, `RichEditor: description`, `Radio: advance_payment_method`, `TextInput: amount`, `FileUpload: file`, `Select: partner_id`, `DatePicker: validity_date`, `DatePicker: date_order`, `Select: payment_term_id`, `Select: user_id`, `TextInput: client_order_ref`, `Select: sales_order_tags`, `Select: warehouse_id`, `DatePicker: commitment_date`, `TextInput: origin`, `Select: campaign_id`, `Select: medium_id`, `Select: utm_source_id`, `Select: company_id`, `Select: currency_id`, `RichEditor: note`, `Repeater: products`, `Select: product_id`, `TextInput: product_qty`, `TextInput: qty_delivered`, `TextInput: qty_invoiced`, `Select: product_uom_id`, `TextInput: customer_lead`, `TextInput: product_packaging_qty`, `Select: product_packaging_id`, `TextInput: price_unit`, `TextInput: margin`, `TextInput: margin_percent`, `Select: taxes`, `TextInput: discount`, `TextInput: price_subtotal`, `Hidden: product_uom_qty`, `Hidden: price_tax`, `Hidden: price_total`, `Hidden: purchase_price`, `Repeater: optionalProducts`, `Hidden: name`, `TextInput: quantity`, `TextEntry: name`, `TextEntry: partner.name`, `TextEntry: validity_date`, `TextEntry: date_order`, `TextEntry: paymentTerm.name`, `TextEntry: product_uom_qty`, `TextEntry: qty_delivered`, `TextEntry: qty_invoiced`, `TextEntry: uom`, `TextEntry: customer_lead`, `TextEntry: product_packaging_qty`, `TextEntry: productPackaging`, `TextEntry: price_unit`, `TextEntry: margin`, `TextEntry: margin_percent`, `TextEntry: taxes`, `TextEntry: discount`, `TextEntry: price_subtotal`, `TextEntry: product`, `TextEntry: uom.name`, `TextEntry: quantity`, `TextEntry: user.name`, `TextEntry: client_order_ref`, `TextEntry: tags.name`, `TextEntry: commitment_date`, `TextEntry: origin`, `TextEntry: campaign.name`, `TextEntry: medium.name`, `TextEntry: utmSource.name`, `TextEntry: company.name`, `TextEntry: currency.name`, `TextEntry: note`, `TextColumn: name`, `TextColumn: created_at`, `TextColumn: partner.name`, `TextColumn: user.name`, `TextColumn: amount_untaxed`, `TextColumn: amount_tax`, `TextColumn: amount_total`, `TextColumn: expected_date`, `TextColumn: team.name`, `TextColumn: state`, `TextColumn: delivery_status`, `TextColumn: invoice_status`, `TextColumn: client_order_ref`
- Actions discovered: `ChatterAction`, `BackToQuotationAction`, `CancelQuotationAction`, `ConfirmAction`, `CreateInvoiceAction`, `PreviewAction`, `SendByEmailAction`, `LockAndUnlockAction`, `DeleteAction`, `CreateAction`, `Action: openProduct`, `Action: add_order_line`, `Action: viewProduct`, `ActivityTableAction`, `ViewAction`, `EditAction`, `ForceDeleteAction`, `RestoreAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`, `RestoreBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `BackToQuotationAction` - inspect the configured callback and target records before changing it.
  - `CancelQuotationAction` - inspect the configured callback and target records before changing it.
  - `ConfirmAction` - inspect the configured callback and target records before changing it.
  - `CreateInvoiceAction` - inspect the configured callback and target records before changing it.
  - `PreviewAction` - inspect the configured callback and target records before changing it.
  - `SendByEmailAction` - inspect the configured callback and target records before changing it.
  - `LockAndUnlockAction` - inspect the configured callback and target records before changing it.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `Action: openProduct` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: add_order_line` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: viewProduct` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Actions/BackToQuotationAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Actions/CancelQuotationAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Actions/ConfirmAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Actions/CreateInvoiceAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Actions/LockAndUnlockAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Actions/PreviewAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Actions/SendByEmailAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Pages/CreateQuotation.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Pages/EditQuotation.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Pages/ListQuotations.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Pages/ManageDeliveries.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Pages/ManageInvoices.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Pages/ViewQuotation.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Schemas/QuotationForm.php`
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Schemas/QuotationInfolist.php`
  - `src/Filament/Clusters/Orders/Resources/QuotationResource/Tables/QuotationsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProductResource`

- File: `src/Filament/Clusters/Products/Resources/ProductResource.php`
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
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/CreateProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/EditProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ListProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageAttributes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageBillsOfMaterials.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageMoves.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageQuantities.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageVariants.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageVendors.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ViewProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Tables/ProductsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `OrderToInvoiceResource`

- File: `src/Filament/Clusters/ToInvoice/Resources/OrderToInvoiceResource.php`
- Model: `Order::class`
- Registered pages/routes:
  - `index` -> `ListOrderToInvoices` at `/`
  - `view` -> `ViewOrderToInvoice` at `/{record}`
  - `edit` -> `EditOrderToInvoice` at `/{record}/edit`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/ToInvoice/Resources/OrderToInvoiceResource/Pages/EditOrderToInvoice.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/ToInvoice/Resources/OrderToInvoiceResource/Pages/ListOrderToInvoices.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/ToInvoice/Resources/OrderToInvoiceResource/Pages/ViewOrderToInvoice.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `OrderToUpsellResource`

- File: `src/Filament/Clusters/ToInvoice/Resources/OrderToUpsellResource.php`
- Model: `Order::class`
- Registered pages/routes:
  - `index` -> `ListOrderToUpsells` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/ToInvoice/Resources/OrderToUpsellResource/Pages/ListOrderToUpsells.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

# Standalone/custom pages

- `src/Filament/Clusters/Settings/Pages/ManageInvoice.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Clusters/Settings/Pages/ManagePricing.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Clusters/Settings/Pages/ManageProducts.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Clusters/Settings/Pages/ManageQuotationAndOrder.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Pages/Settings/ManageInvoice.php` - Inspect the parent class and actions to determine mutation and navigation effects.
- `src/Filament/Pages/Settings/ManagePricing.php` - Inspect the parent class and actions to determine mutation and navigation effects.
- `src/Filament/Pages/Settings/ManageProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
- `src/Filament/Pages/Settings/ManageQuotationAndOrder.php` - Inspect the parent class and actions to determine mutation and navigation effects.
