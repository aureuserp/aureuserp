# purchases code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/purchases`
- Namespace mappings: `Webkul\Purchase\ => src/`, `Webkul\Purchase\Database\Factories\ => database/factories/`, `Webkul\Purchase\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Purchase\PurchaseServiceProvider`
- Declared plugin dependencies: `invoices`
- Route files: `routes/api.php`, `routes/web.php`

## Persistence

### Tables created

- `purchases_order_account_moves`
- `purchases_order_groups`
- `purchases_order_line_moves`
- `purchases_order_line_taxes`
- `purchases_order_lines`
- `purchases_order_operations`
- `purchases_orders`
- `purchases_requisition_lines`
- `purchases_requisitions`

### Existing tables altered

- `accounts_account_move_lines`
- `inventories_moves`
- `purchases_order_lines`
- `purchases_orders`

### Models

- `src/Models/AccountMove.php`
- `src/Models/AccountMoveLine.php`
- `src/Models/Attribute.php`
- `src/Models/Bill.php`
- `src/Models/Category.php`
- `src/Models/Currency.php`
- `src/Models/CustomerPurchaseOrder.php`
- `src/Models/Order.php`
- `src/Models/OrderGroup.php`
- `src/Models/OrderLine.php`
- `src/Models/Packaging.php`
- `src/Models/Partner.php`
- `src/Models/Product.php`
- `src/Models/ProductSupplier.php`
- `src/Models/PurchaseOrder.php`
- `src/Models/Quotation.php`
- `src/Models/Requisition.php`
- `src/Models/RequisitionLine.php`
- `src/Models/UOMCategory.php`

### Model relationship methods

- `AccountMove::purchaseOrders() -> BelongsTo`
- `AccountMoveLine::purchaseOrderLine() -> BelongsTo`
- `Bill::purchaseOrders() -> BelongsTo`
- `Order::accountMoves() -> BelongsTo`
- `Order::bills() -> BelongsTo`
- `Order::company() -> BelongsTo`
- `Order::creator() -> BelongsTo`
- `Order::currency() -> BelongsTo`
- `Order::destinationAddress() -> BelongsTo`
- `Order::fiscalPosition() -> BelongsTo`
- `Order::group() -> BelongsTo`
- `Order::incoterm() -> BelongsTo`
- `Order::lines() -> HasMany`
- `Order::operationType() -> BelongsTo`
- `Order::operations() -> BelongsTo`
- `Order::partner() -> BelongsTo`
- `Order::paymentTerm() -> BelongsTo`
- `Order::procurementGroup() -> BelongsTo`
- `Order::requisition() -> BelongsTo`
- `Order::user() -> BelongsTo`
- `OrderGroup::creator() -> BelongsTo`
- `OrderLine::accountMoveLines() -> HasMany`
- `OrderLine::company() -> BelongsTo`
- `OrderLine::creator() -> BelongsTo`
- `OrderLine::currency() -> BelongsTo`
- `OrderLine::finalLocation() -> BelongsTo`
- `OrderLine::inventoryMoves() -> HasMany`
- `OrderLine::moveDestinations() -> BelongsTo`
- `OrderLine::order() -> BelongsTo`
- `OrderLine::orderPoint() -> BelongsTo`
- `OrderLine::partner() -> BelongsTo`
- `OrderLine::procurementGroup() -> BelongsTo`
- `OrderLine::product() -> BelongsTo`
- `OrderLine::productPackaging() -> BelongsTo`
- `OrderLine::taxes() -> BelongsTo`
- `OrderLine::uom() -> BelongsTo`
- `OrderLine::user() -> BelongsTo`
- `Partner::accountMoves() -> HasMany`
- `Partner::orders() -> HasMany`
- `Product::sellers() -> HasMany`
- `Requisition::company() -> BelongsTo`
- `Requisition::creator() -> BelongsTo`
- `Requisition::currency() -> BelongsTo`
- `Requisition::lines() -> HasMany`
- `Requisition::orders() -> HasMany`
- `Requisition::partner() -> BelongsTo`
- `Requisition::user() -> BelongsTo`
- `RequisitionLine::company() -> BelongsTo`
- `RequisitionLine::creator() -> BelongsTo`
- `RequisitionLine::product() -> BelongsTo`
- `RequisitionLine::requisition() -> BelongsTo`
- `RequisitionLine::uom() -> BelongsTo`

## Application entry points

### Actions

- None found

### Services

- `src/Services/Biller.php`
- `src/Services/DocumentGenerator.php`
- `src/Services/OrderCalculator.php`
- `src/Services/OrderWorkflow.php`
- `src/Services/ReceiptPlanner.php`

### Enums

- `src/Enums/OrderInvoiceStatus.php`
- `src/Enums/OrderReceiptStatus.php`
- `src/Enums/OrderState.php`
- `src/Enums/QtyReceivedMethod.php`
- `src/Enums/RequisitionState.php`
- `src/Enums/RequisitionType.php`

### Jobs

- None found

### Events and listeners

- `src/Events/OrderCanceled.php`
- `src/Events/OrderConfirmed.php`
- `src/Events/OrderDrafted.php`
- `src/Events/OrderLocked.php`
- `src/Events/OrderUnlocked.php`
- `src/Listeners/ComputePurchaseOrderFromMoveListener.php`
- `src/Listeners/ComputePurchaseOrderListener.php`

### Controllers

- `src/Http/Controllers/API/V1/Controller.php`
- `src/Http/Controllers/API/V1/PurchaseAgreementController.php`
- `src/Http/Controllers/API/V1/PurchaseAgreementLineController.php`
- `src/Http/Controllers/API/V1/PurchaseOrderBillController.php`
- `src/Http/Controllers/API/V1/PurchaseOrderController.php`
- `src/Http/Controllers/API/V1/PurchaseOrderLineController.php`
- `src/Http/Controllers/API/V1/PurchaseOrderReceiptController.php`
- `src/Http/Controllers/API/V1/VendorPriceListController.php`

### Form requests

- `src/Http/Requests/PurchaseAgreementRequest.php`
- `src/Http/Requests/PurchaseOrderRequest.php`
- `src/Http/Requests/VendorPriceListRequest.php`

### API resources

- `src/Http/Resources/V1/OrderLineResource.php`
- `src/Http/Resources/V1/OrderResource.php`
- `src/Http/Resources/V1/RequisitionLineResource.php`
- `src/Http/Resources/V1/RequisitionResource.php`
- `src/Http/Resources/V1/VendorPriceListResource.php`

### Policies

- `src/Policies/AttributePolicy.php`
- `src/Policies/CategoryPolicy.php`
- `src/Policies/CurrencyPolicy.php`
- `src/Policies/CustomerPurchaseOrderPolicy.php`
- `src/Policies/PackagingPolicy.php`
- `src/Policies/PartnerPolicy.php`
- `src/Policies/ProductPolicy.php`
- `src/Policies/ProductSupplierPolicy.php`
- `src/Policies/PurchaseOrderPolicy.php`
- `src/Policies/QuotationPolicy.php`
- `src/Policies/RequisitionPolicy.php`
- `src/Policies/UOMCategoryPolicy.php`

## Filament surface

- `src/Filament/Admin/Clusters/Configurations.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/CurrencyResource.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/CurrencyResource/Pages/CreateCurrency.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/CurrencyResource/Pages/EditCurrency.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/CurrencyResource/Pages/ListCurrencies.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/CurrencyResource/Pages/ViewCurrency.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/PackagingResource.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/PackagingResource/Pages/ManagePackagings.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/ProductAttributeResource.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/ProductAttributeResource/Pages/CreateProductAttribute.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/ProductAttributeResource/Pages/EditProductAttribute.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/ProductAttributeResource/Pages/ListProductAttributes.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/ProductAttributeResource/Pages/ViewProductAttribute.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/ProductCategoryResource.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/ProductCategoryResource/Pages/CreateProductCategory.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/ProductCategoryResource/Pages/EditProductCategory.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/ProductCategoryResource/Pages/ListProductCategories.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/ProductCategoryResource/Pages/ManageProducts.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/ProductCategoryResource/Pages/ViewProductCategory.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/UOMCategoryResource.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/UOMCategoryResource/Pages/CreateUOMCategory.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/UOMCategoryResource/Pages/EditUOMCategory.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/UOMCategoryResource/Pages/ListUOMCategories.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/UOMCategoryResource/Pages/ViewUOMCategory.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource/Pages/CreateVendorPrice.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource/Pages/EditVendorPrice.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource/Pages/ListVendorPrices.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource/Pages/ViewVendorPrice.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource/Schemas/VendorPriceForm.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource/Schemas/VendorPriceInfolist.php`
- `src/Filament/Admin/Clusters/Configurations/Resources/VendorPriceResource/Tables/VendorPricesTable.php`
- `src/Filament/Admin/Clusters/Orders.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/CancelAction.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/ConfirmAction.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/ConfirmReceiptDateAction.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/CreateBillAction.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/DraftAction.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/LockAction.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/PrintPOAction.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/PrintRFQAction.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/SendEmailAction.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/SendPOEmailAction.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Actions/UnlockAction.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Pages/CreateOrder.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Pages/EditOrder.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Pages/ListOrders.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Pages/ManageBills.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Pages/ManageReceipts.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Pages/ViewOrder.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Schemas/OrderForm.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Schemas/OrderInfolist.php`
- `src/Filament/Admin/Clusters/Orders/Resources/OrderResource/Tables/OrdersTable.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Pages/CreatePurchaseAgreement.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Pages/EditPurchaseAgreement.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Pages/ListPurchaseAgreements.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Pages/ManageRfqs.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Pages/ViewPurchaseAgreement.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Schemas/PurchaseAgreementForm.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Schemas/PurchaseAgreementInfolist.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseAgreementResource/Tables/PurchaseAgreementsTable.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderBillResource.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderBillResource/Pages/EditBill.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderBillResource/Pages/ManagePayments.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderBillResource/Pages/ViewBill.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderReceiptResource.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderReceiptResource/Pages/EditReceipt.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderReceiptResource/Pages/ManageMoves.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderReceiptResource/Pages/ViewReceipt.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource/Pages/CreatePurchaseOrder.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource/Pages/EditPurchaseOrder.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource/Pages/ListPurchaseOrders.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource/Pages/ManageBills.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource/Pages/ManageReceipts.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource/Pages/ViewPurchaseOrder.php`
- `src/Filament/Admin/Clusters/Orders/Resources/PurchaseOrderResource/Tables/PurchaseOrdersTable.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationBillResource.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationBillResource/Pages/EditBill.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationBillResource/Pages/ManagePayments.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationBillResource/Pages/ViewBill.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationReceiptResource.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationReceiptResource/Pages/EditReceipt.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationReceiptResource/Pages/ManageMoves.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationReceiptResource/Pages/ViewReceipt.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationReceiptResource/Tables/QuotationReceiptsTable.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationResource.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationResource/Pages/CreateQuotation.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationResource/Pages/EditQuotation.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationResource/Pages/ListQuotations.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationResource/Pages/ManageBills.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationResource/Pages/ManageReceipts.php`
- `src/Filament/Admin/Clusters/Orders/Resources/QuotationResource/Pages/ViewQuotation.php`
- `src/Filament/Admin/Clusters/Orders/Resources/VendorResource.php`
- `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/CreateVendor.php`
- `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/EditVendor.php`
- `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/ListVendors.php`
- `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/ManageAddresses.php`
- `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/ManageBills.php`
- `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/ManageContacts.php`
- `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/ManagePurchases.php`
- `src/Filament/Admin/Clusters/Orders/Resources/VendorResource/Pages/ViewVendor.php`
- `src/Filament/Admin/Clusters/PluginSettings.php`
- `src/Filament/Admin/Clusters/Products.php`
- `src/Filament/Admin/Clusters/Products/Resources/ProductResource.php`
- `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/CreateProduct.php`
- `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/EditProduct.php`
- `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ListProducts.php`
- `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ManageAttributes.php`
- `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ManageBillsOfMaterials.php`
- `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ManageMoves.php`
- `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ManageQuantities.php`
- `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ManageVariants.php`
- `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ManageVendors.php`
- `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Pages/ViewProduct.php`
- `src/Filament/Admin/Clusters/Products/Resources/ProductResource/Tables/ProductsTable.php`
- `src/Filament/Admin/Clusters/Settings/Pages/ManageOrders.php`
- `src/Filament/Admin/Clusters/Settings/Pages/ManageProducts.php`
- `src/Filament/Admin/Pages/Settings/ManageOrders.php`
- `src/Filament/Admin/Pages/Settings/ManageProducts.php`
- `src/Filament/Customer/Clusters/Account/Resources/OrderResource.php`
- `src/Filament/Customer/Clusters/Account/Resources/OrderResource/Schemas/OrderInfolist.php`
- `src/Filament/Customer/Clusters/Account/Resources/OrderResource/Tables/OrdersTable.php`
- `src/Filament/Customer/Clusters/Account/Resources/PurchaseOrderResource.php`
- `src/Filament/Customer/Clusters/Account/Resources/PurchaseOrderResource/Pages/ListPurchaseOrders.php`
- `src/Filament/Customer/Clusters/Account/Resources/PurchaseOrderResource/Pages/ViewPurchaseOrder.php`
- `src/Filament/Customer/Clusters/Account/Resources/QuotationResource.php`
- `src/Filament/Customer/Clusters/Account/Resources/QuotationResource/Pages/ListQuotations.php`
- `src/Filament/Customer/Clusters/Account/Resources/QuotationResource/Pages/ViewQuotation.php`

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
- `Security`
- `Support`
- `TableViews`
- `Website`

## Existing tests

- `tests/Feature/API/V1/PurchaseAgreementLineTest.php`
- `tests/Feature/API/V1/PurchaseAgreementTest.php`
- `tests/Feature/API/V1/PurchaseOrderBillTest.php`
- `tests/Feature/API/V1/PurchaseOrderLineTest.php`
- `tests/Feature/API/V1/PurchaseOrderReceiptTest.php`
- `tests/Feature/API/V1/PurchaseOrderTest.php`
- `tests/Feature/API/V1/VendorPriceListTest.php`
- `tests/Feature/Filament/PurchaseOrderResourceTest.php`
- `tests/Feature/Filament/ResourceGlobalSearchSmokeTest.php`
- `tests/Feature/Workflows/CompanyIsolationTest.php`
- `tests/Feature/Workflows/CompanyScopingInvariantsTest.php`
- `tests/Feature/Workflows/OrderBillingTest.php`
- `tests/Feature/Workflows/OrderCurrencyConversionTest.php`
- `tests/Feature/Workflows/PurchaseOrderTest.php`
- `tests/Feature/Workflows/TwoStepPurchaseOrderTest.php`
- `tests/Helpers/PurchaseHelper.php`
