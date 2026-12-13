# sales code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/sales`
- Namespace mappings: `Webkul\Sale\ => src/`, `Webkul\Sale\Database\Factories\ => database/factories/`, `Webkul\Sale\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Sale\SaleServiceProvider`
- Declared plugin dependencies: `invoices`, `payments`
- Route files: `routes/api.php`

## Persistence

### Tables created

- `sales_advance_payment_invoice_order_sales`
- `sales_advance_payment_invoices`
- `sales_order_invoices`
- `sales_order_line_invoices`
- `sales_order_line_taxes`
- `sales_order_lines`
- `sales_order_options`
- `sales_order_tags`
- `sales_order_template_products`
- `sales_order_templates`
- `sales_orders`
- `sales_tags`
- `sales_team_members`
- `sales_teams`

### Existing tables altered

- `inventories_moves`
- `inventories_operations`
- `inventories_procurement_groups`
- `products_categories`
- `sales_order_lines`
- `sales_order_template_products`
- `sales_orders`

### Models

- `src/Models/ActivityPlan.php`
- `src/Models/ActivityType.php`
- `src/Models/AdvancedPaymentInvoice.php`
- `src/Models/AdvancedPaymentInvoiceOrderSale.php`
- `src/Models/Attribute.php`
- `src/Models/Category.php`
- `src/Models/Currency.php`
- `src/Models/Invoice.php`
- `src/Models/Order.php`
- `src/Models/OrderLine.php`
- `src/Models/OrderOption.php`
- `src/Models/OrderTemplate.php`
- `src/Models/OrderTemplateProduct.php`
- `src/Models/OrderToInvoice.php`
- `src/Models/OrderToUpsell.php`
- `src/Models/Packaging.php`
- `src/Models/Partner.php`
- `src/Models/Product.php`
- `src/Models/Quotation.php`
- `src/Models/Tag.php`
- `src/Models/Team.php`
- `src/Models/TeamMember.php`
- `src/Models/UOMCategory.php`

### Model relationship methods

- `AdvancedPaymentInvoice::creator() -> BelongsTo`
- `AdvancedPaymentInvoice::orders() -> BelongsTo`
- `Category::products() -> HasMany`
- `Invoice::salesOrders() -> BelongsTo`
- `Order::accountMoves() -> BelongsTo`
- `Order::creator() -> BelongsTo`
- `Order::invoices() -> BelongsTo`
- `Order::operations() -> HasMany`
- `Order::procurementGroup() -> BelongsTo`
- `Order::warehouse() -> BelongsTo`
- `OrderLine::creator() -> BelongsTo`
- `OrderLine::inventoryMoves() -> HasMany`
- `OrderLine::route() -> BelongsTo`
- `OrderLine::taxes() -> BelongsTo`
- `OrderLine::warehouse() -> BelongsTo`
- `OrderOption::creator() -> BelongsTo`
- `OrderTemplate::creator() -> BelongsTo`
- `OrderTemplateProduct::creator() -> BelongsTo`
- `Tag::creator() -> BelongsTo`
- `Team::creator() -> BelongsTo`

## Application entry points

### Actions

- None found

### Services

- `src/Services/Invoicer.php`
- `src/Services/Msg91Service.php`
- `src/Services/OrderCalculator.php`
- `src/Services/OrderMailer.php`
- `src/Services/OrderWorkflow.php`
- `src/Services/ProcurementRequester.php`

### Enums

- `src/Enums/AdvancedPayment.php`
- `src/Enums/InvoiceStatus.php`
- `src/Enums/OrderDeliveryStatus.php`
- `src/Enums/OrderDisplayType.php`
- `src/Enums/OrderState.php`
- `src/Enums/QtyDeliveredMethod.php`

### Jobs

- None found

### Events and listeners

- `src/Events/OrderCanceled.php`
- `src/Events/OrderConfirmed.php`
- `src/Events/OrderDrafted.php`
- `src/Events/OrderLocked.php`
- `src/Events/OrderUnlocked.php`
- `src/Listeners/ComputeSaleOrderFromMoveListener.php`
- `src/Listeners/ComputeSaleOrderListener.php`
- `src/Listeners/SendSMSNotificationListener.php`

### Controllers

- `src/Http/Controllers/API/V1/Controller.php`
- `src/Http/Controllers/API/V1/OrderController.php`
- `src/Http/Controllers/API/V1/OrderDeliveryController.php`
- `src/Http/Controllers/API/V1/OrderInvoiceController.php`
- `src/Http/Controllers/API/V1/OrderLineController.php`
- `src/Http/Controllers/API/V1/TagController.php`

### Form requests

- `src/Http/Requests/OrderRequest.php`
- `src/Http/Requests/TagRequest.php`

### API resources

- `src/Http/Resources/V1/OrderLineResource.php`
- `src/Http/Resources/V1/OrderResource.php`
- `src/Http/Resources/V1/TagResource.php`

### Policies

- `src/Policies/ActivityPlanPolicy.php`
- `src/Policies/ActivityTypePolicy.php`
- `src/Policies/AttributePolicy.php`
- `src/Policies/CategoryPolicy.php`
- `src/Policies/CurrencyPolicy.php`
- `src/Policies/OrderPolicy.php`
- `src/Policies/OrderTemplatePolicy.php`
- `src/Policies/OrderTemplateProductPolicy.php`
- `src/Policies/OrderToInvoicePolicy.php`
- `src/Policies/OrderToUpsellPolicy.php`
- `src/Policies/PackagingPolicy.php`
- `src/Policies/PartnerPolicy.php`
- `src/Policies/ProductPolicy.php`
- `src/Policies/QuotationPolicy.php`
- `src/Policies/TagPolicy.php`
- `src/Policies/TeamPolicy.php`
- `src/Policies/UOMCategoryPolicy.php`

## Filament surface

- `src/Filament/Clusters/Configuration.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/Pages/EditActivityPlan.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/Pages/ListActivityPlans.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/Pages/ViewActivityPlan.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/RelationManagers/ActivityTemplateRelationManager.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/RelationManagers/ActivityTemplateRelationManager/Schemas/ActivityTemplateForm.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/RelationManagers/ActivityTemplateRelationManager/Schemas/ActivityTemplateInfolist.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/RelationManagers/ActivityTemplateRelationManager/Tables/ActivityTemplatesTable.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/Schemas/ActivityPlanForm.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/Schemas/ActivityPlanInfolist.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityPlanResource/Tables/ActivityPlansTable.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityTypeResource.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityTypeResource/Pages/CreateActivityType.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityTypeResource/Pages/EditActivityType.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityTypeResource/Pages/ListActivityTypes.php`
- `src/Filament/Clusters/Configuration/Resources/ActivityTypeResource/Pages/ViewActivityType.php`
- `src/Filament/Clusters/Configuration/Resources/CurrencyResource.php`
- `src/Filament/Clusters/Configuration/Resources/CurrencyResource/Pages/CreateCurrency.php`
- `src/Filament/Clusters/Configuration/Resources/CurrencyResource/Pages/EditCurrency.php`
- `src/Filament/Clusters/Configuration/Resources/CurrencyResource/Pages/ListCurrencies.php`
- `src/Filament/Clusters/Configuration/Resources/CurrencyResource/Pages/ViewCurrency.php`
- `src/Filament/Clusters/Configuration/Resources/PackagingResource.php`
- `src/Filament/Clusters/Configuration/Resources/PackagingResource/Pages/ManagePackagings.php`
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
- `src/Filament/Clusters/Configuration/Resources/QuotationTemplateResource/Pages/CreateQuotationTemplate.php`
- `src/Filament/Clusters/Configuration/Resources/QuotationTemplateResource/Pages/EditQuotationTemplate.php`
- `src/Filament/Clusters/Configuration/Resources/QuotationTemplateResource/Pages/ListQuotationTemplates.php`
- `src/Filament/Clusters/Configuration/Resources/QuotationTemplateResource/Pages/ViewQuotationTemplate.php`
- `src/Filament/Clusters/Configuration/Resources/TagResource.php`
- `src/Filament/Clusters/Configuration/Resources/TagResource/Pages/ListTags.php`
- `src/Filament/Clusters/Configuration/Resources/TagResource/Schemas/TagForm.php`
- `src/Filament/Clusters/Configuration/Resources/TagResource/Schemas/TagInfolist.php`
- `src/Filament/Clusters/Configuration/Resources/TagResource/Tables/TagsTable.php`
- `src/Filament/Clusters/Configuration/Resources/TeamResource.php`
- `src/Filament/Clusters/Configuration/Resources/TeamResource/Pages/CreateTeam.php`
- `src/Filament/Clusters/Configuration/Resources/TeamResource/Pages/EditTeam.php`
- `src/Filament/Clusters/Configuration/Resources/TeamResource/Pages/ListTeams.php`
- `src/Filament/Clusters/Configuration/Resources/TeamResource/Pages/ViewTeam.php`
- `src/Filament/Clusters/Configuration/Resources/TeamResource/Schemas/TeamForm.php`
- `src/Filament/Clusters/Configuration/Resources/TeamResource/Schemas/TeamInfolist.php`
- `src/Filament/Clusters/Configuration/Resources/TeamResource/Tables/TeamsTable.php`
- `src/Filament/Clusters/Configuration/Resources/UOMCategoryResource.php`
- `src/Filament/Clusters/Configuration/Resources/UOMCategoryResource/Pages/CreateUOMCategory.php`
- `src/Filament/Clusters/Configuration/Resources/UOMCategoryResource/Pages/EditUOMCategory.php`
- `src/Filament/Clusters/Configuration/Resources/UOMCategoryResource/Pages/ListUOMCategories.php`
- `src/Filament/Clusters/Configuration/Resources/UOMCategoryResource/Pages/ViewUOMCategory.php`
- `src/Filament/Clusters/Orders.php`
- `src/Filament/Clusters/Orders/Resources/Actions/NextTransferAction.php`
- `src/Filament/Clusters/Orders/Resources/Concerns/ReplacesNextTransferAction.php`
- `src/Filament/Clusters/Orders/Resources/CustomerResource.php`
- `src/Filament/Clusters/Orders/Resources/CustomerResource/Pages/CreateCustomer.php`
- `src/Filament/Clusters/Orders/Resources/CustomerResource/Pages/EditCustomer.php`
- `src/Filament/Clusters/Orders/Resources/CustomerResource/Pages/ListCustomers.php`
- `src/Filament/Clusters/Orders/Resources/CustomerResource/Pages/ManageAddresses.php`
- `src/Filament/Clusters/Orders/Resources/CustomerResource/Pages/ManageBankAccounts.php`
- `src/Filament/Clusters/Orders/Resources/CustomerResource/Pages/ManageContacts.php`
- `src/Filament/Clusters/Orders/Resources/CustomerResource/Pages/ViewCustomer.php`
- `src/Filament/Clusters/Orders/Resources/CustomerResource/Tables/CustomersTable.php`
- `src/Filament/Clusters/Orders/Resources/OrderDeliveryResource.php`
- `src/Filament/Clusters/Orders/Resources/OrderDeliveryResource/Pages/EditDelivery.php`
- `src/Filament/Clusters/Orders/Resources/OrderDeliveryResource/Pages/ManageMoves.php`
- `src/Filament/Clusters/Orders/Resources/OrderDeliveryResource/Pages/ViewDelivery.php`
- `src/Filament/Clusters/Orders/Resources/OrderInvoiceResource.php`
- `src/Filament/Clusters/Orders/Resources/OrderInvoiceResource/Pages/EditInvoice.php`
- `src/Filament/Clusters/Orders/Resources/OrderInvoiceResource/Pages/ManagePayments.php`
- `src/Filament/Clusters/Orders/Resources/OrderInvoiceResource/Pages/ViewInvoice.php`
- `src/Filament/Clusters/Orders/Resources/OrderResource.php`
- `src/Filament/Clusters/Orders/Resources/OrderResource/Pages/CreateOrder.php`
- `src/Filament/Clusters/Orders/Resources/OrderResource/Pages/EditOrder.php`
- `src/Filament/Clusters/Orders/Resources/OrderResource/Pages/ListOrders.php`
- `src/Filament/Clusters/Orders/Resources/OrderResource/Pages/ManageDeliveries.php`
- `src/Filament/Clusters/Orders/Resources/OrderResource/Pages/ManageInvoices.php`
- `src/Filament/Clusters/Orders/Resources/OrderResource/Pages/ViewOrder.php`
- `src/Filament/Clusters/Orders/Resources/QuotationDeliveryResource.php`
- `src/Filament/Clusters/Orders/Resources/QuotationDeliveryResource/Pages/EditDelivery.php`
- `src/Filament/Clusters/Orders/Resources/QuotationDeliveryResource/Pages/ManageMoves.php`
- `src/Filament/Clusters/Orders/Resources/QuotationDeliveryResource/Pages/ViewDelivery.php`
- `src/Filament/Clusters/Orders/Resources/QuotationDeliveryResource/Tables/QuotationDeliveriesTable.php`
- `src/Filament/Clusters/Orders/Resources/QuotationInvoiceResource.php`
- `src/Filament/Clusters/Orders/Resources/QuotationInvoiceResource/Pages/EditInvoice.php`
- `src/Filament/Clusters/Orders/Resources/QuotationInvoiceResource/Pages/ManagePayments.php`
- `src/Filament/Clusters/Orders/Resources/QuotationInvoiceResource/Pages/ViewInvoice.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Actions/BackToQuotationAction.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Actions/CancelQuotationAction.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Actions/ConfirmAction.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Actions/CreateInvoiceAction.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Actions/LockAndUnlockAction.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Actions/PreviewAction.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Actions/SendByEmailAction.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Pages/CreateQuotation.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Pages/EditQuotation.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Pages/ListQuotations.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Pages/ManageDeliveries.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Pages/ManageInvoices.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Pages/ViewQuotation.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Schemas/QuotationForm.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Schemas/QuotationInfolist.php`
- `src/Filament/Clusters/Orders/Resources/QuotationResource/Tables/QuotationsTable.php`
- `src/Filament/Clusters/PluginSettings.php`
- `src/Filament/Clusters/Products.php`
- `src/Filament/Clusters/Products/Resources/ProductResource.php`
- `src/Filament/Clusters/Products/Resources/ProductResource/Pages/CreateProduct.php`
- `src/Filament/Clusters/Products/Resources/ProductResource/Pages/EditProduct.php`
- `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ListProducts.php`
- `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageAttributes.php`
- `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageBillsOfMaterials.php`
- `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageMoves.php`
- `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageQuantities.php`
- `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageVariants.php`
- `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageVendors.php`
- `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ViewProduct.php`
- `src/Filament/Clusters/Products/Resources/ProductResource/Tables/ProductsTable.php`
- `src/Filament/Clusters/Settings/Pages/ManageInvoice.php`
- `src/Filament/Clusters/Settings/Pages/ManagePricing.php`
- `src/Filament/Clusters/Settings/Pages/ManageProducts.php`
- `src/Filament/Clusters/Settings/Pages/ManageQuotationAndOrder.php`
- `src/Filament/Clusters/ToInvoice.php`
- `src/Filament/Clusters/ToInvoice/Resources/OrderToInvoiceResource.php`
- `src/Filament/Clusters/ToInvoice/Resources/OrderToInvoiceResource/Pages/EditOrderToInvoice.php`
- `src/Filament/Clusters/ToInvoice/Resources/OrderToInvoiceResource/Pages/ListOrderToInvoices.php`
- `src/Filament/Clusters/ToInvoice/Resources/OrderToInvoiceResource/Pages/ViewOrderToInvoice.php`
- `src/Filament/Clusters/ToInvoice/Resources/OrderToUpsellResource.php`
- `src/Filament/Clusters/ToInvoice/Resources/OrderToUpsellResource/Pages/ListOrderToUpsells.php`
- `src/Filament/Pages/Settings/ManageInvoice.php`
- `src/Filament/Pages/Settings/ManagePricing.php`
- `src/Filament/Pages/Settings/ManageProducts.php`
- `src/Filament/Pages/Settings/ManageQuotationAndOrder.php`

## Cross-plugin namespaces imported

- `Account`
- `Chatter`
- `Field`
- `Inventory`
- `Invoice`
- `Manufacturing`
- `Partner`
- `PluginManager`
- `Product`
- `Purchase`
- `Security`
- `Support`
- `TableViews`

## Existing tests

- `tests/Feature/API/V1/OrderDeliveryTest.php`
- `tests/Feature/API/V1/OrderInvoiceTest.php`
- `tests/Feature/API/V1/OrderLineTest.php`
- `tests/Feature/API/V1/OrderTest.php`
- `tests/Feature/API/V1/TagTest.php`
- `tests/Feature/Documents/QuotationDocumentTest.php`
- `tests/Feature/Filament/OrderResourceTest.php`
- `tests/Feature/Filament/QuotationResourceTest.php`
- `tests/Feature/Filament/ResourceGlobalSearchSmokeTest.php`
- `tests/Feature/Workflows/ChainedPullRouteSaleOrderTest.php`
- `tests/Feature/Workflows/CompanyIsolationTest.php`
- `tests/Feature/Workflows/CompanyScopingInvariantsTest.php`
- `tests/Feature/Workflows/OneStepSaleOrderTest.php`
- `tests/Feature/Workflows/OrderInvoicingTest.php`
- `tests/Feature/Workflows/SaleOrderTest.php`
- `tests/Feature/Workflows/ThreeStepsSaleOrderTest.php`
- `tests/Feature/Workflows/TwoStepsSaleOrderTest.php`
- `tests/Helpers/SaleHelper.php`
