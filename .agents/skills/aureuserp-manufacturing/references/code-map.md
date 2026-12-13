# manufacturing code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/manufacturing`
- Namespace mappings: `Webkul\Manufacturing\ => src/`, `Webkul\Manufacturing\Database\Factories\ => database/factories/`, `Webkul\Manufacturing\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Manufacturing\ManufacturingServiceProvider`
- Declared plugin dependencies: `products`, `inventories`
- Route files: none

## Persistence

### Tables created

- `manufacturing_batch_productions`
- `manufacturing_bill_of_material_byproduct_attribute_values`
- `manufacturing_bill_of_material_byproducts`
- `manufacturing_bill_of_material_line_attribute_values`
- `manufacturing_bill_of_material_lines`
- `manufacturing_bills_of_materials`
- `manufacturing_consumption_warning_lines`
- `manufacturing_consumption_warning_order`
- `manufacturing_consumption_warnings`
- `manufacturing_operation_attribute_values`
- `manufacturing_operation_dependencies`
- `manufacturing_operations`
- `manufacturing_order_backorder_lines`
- `manufacturing_order_backorder_order`
- `manufacturing_order_backorders`
- `manufacturing_order_label_types`
- `manufacturing_order_split_batches`
- `manufacturing_order_split_lines`
- `manufacturing_order_splits`
- `manufacturing_orders`
- `manufacturing_unbuild_orders`
- `manufacturing_work_center_alternatives`
- `manufacturing_work_center_capacities`
- `manufacturing_work_center_loss_types`
- `manufacturing_work_center_productivity_logs`
- `manufacturing_work_center_productivity_losses`
- `manufacturing_work_center_tag`
- `manufacturing_work_center_tags`
- `manufacturing_work_centers`
- `manufacturing_work_order_dependencies`
- `manufacturing_work_orders`

### Existing tables altered

- `inventories_move_lines`
- `inventories_moves`
- `inventories_warehouses`
- `manufacturing_bills_of_materials`
- `manufacturing_operations`

### Models

- `src/Models/BillOfMaterial.php`
- `src/Models/BillOfMaterialByproduct.php`
- `src/Models/BillOfMaterialLine.php`
- `src/Models/Lot.php`
- `src/Models/Move.php`
- `src/Models/MoveLine.php`
- `src/Models/Operation.php`
- `src/Models/Order.php`
- `src/Models/ProcurementGroup.php`
- `src/Models/Product.php`
- `src/Models/UnbuildOrder.php`
- `src/Models/Warehouse.php`
- `src/Models/WorkCenter.php`
- `src/Models/WorkCenterCapacity.php`
- `src/Models/WorkCenterLossType.php`
- `src/Models/WorkCenterProductivityLog.php`
- `src/Models/WorkCenterProductivityLoss.php`
- `src/Models/WorkCenterTag.php`
- `src/Models/WorkOrder.php`

### Model relationship methods

- `BillOfMaterial::byproducts() -> HasMany`
- `BillOfMaterial::company() -> BelongsTo`
- `BillOfMaterial::creator() -> BelongsTo`
- `BillOfMaterial::lines() -> HasMany`
- `BillOfMaterial::operationType() -> BelongsTo`
- `BillOfMaterial::operations() -> HasMany`
- `BillOfMaterial::orders() -> HasMany`
- `BillOfMaterial::product() -> BelongsTo`
- `BillOfMaterial::unbuildOrders() -> HasMany`
- `BillOfMaterial::uom() -> BelongsTo`
- `BillOfMaterialByproduct::attributeValues() -> BelongsTo`
- `BillOfMaterialByproduct::billOfMaterial() -> BelongsTo`
- `BillOfMaterialByproduct::company() -> BelongsTo`
- `BillOfMaterialByproduct::creator() -> BelongsTo`
- `BillOfMaterialByproduct::operation() -> BelongsTo`
- `BillOfMaterialByproduct::product() -> BelongsTo`
- `BillOfMaterialByproduct::uom() -> BelongsTo`
- `BillOfMaterialLine::attributeValues() -> BelongsTo`
- `BillOfMaterialLine::billOfMaterial() -> BelongsTo`
- `BillOfMaterialLine::company() -> BelongsTo`
- `BillOfMaterialLine::creator() -> BelongsTo`
- `BillOfMaterialLine::operation() -> BelongsTo`
- `BillOfMaterialLine::product() -> BelongsTo`
- `BillOfMaterialLine::uom() -> BelongsTo`
- `Lot::moveLines() -> HasMany`
- `Lot::product() -> BelongsTo`
- `Move::bomLine() -> BelongsTo`
- `Move::byproduct() -> BelongsTo`
- `Move::consumeUnbuildOrder() -> BelongsTo`
- `Move::createdOrder() -> BelongsTo`
- `Move::lines() -> HasMany`
- `Move::moOperation() -> BelongsTo`
- `Move::moveDestinations() -> BelongsTo`
- `Move::order() -> BelongsTo`
- `Move::orderFinishedLot() -> BelongsTo`
- `Move::originReturnedMove() -> BelongsTo`
- `Move::product() -> BelongsTo`
- `Move::rawMaterialOrder() -> BelongsTo`
- `Move::unbuildOrder() -> BelongsTo`
- `Move::warehouse() -> BelongsTo`
- `Move::workOrder() -> BelongsTo`
- `MoveLine::lot() -> BelongsTo`
- `MoveLine::move() -> BelongsTo`
- `MoveLine::order() -> BelongsTo`
- `MoveLine::product() -> BelongsTo`
- `MoveLine::workOrder() -> BelongsTo`
- `Operation::attributeValues() -> BelongsTo`
- `Operation::billOfMaterial() -> BelongsTo`
- `Operation::blockedByOperations() -> BelongsTo`
- `Operation::byproducts() -> HasMany`
- `Operation::creator() -> BelongsTo`
- `Operation::dependentOperations() -> BelongsTo`
- `Operation::lines() -> HasMany`
- `Operation::workCenter() -> BelongsTo`
- `Operation::workOrders() -> HasMany`
- `Order::assignedUser() -> BelongsTo`
- `Order::billOfMaterial() -> BelongsTo`
- `Order::company() -> BelongsTo`
- `Order::creator() -> BelongsTo`
- `Order::destinationLocation() -> BelongsTo`
- `Order::finalLocation() -> BelongsTo`
- `Order::finishedMoves() -> HasMany`
- `Order::inventoryOperations() -> HasMany`
- `Order::moveDestinations() -> HasMany`
- `Order::operationType() -> BelongsTo`
- `Order::orderPoint() -> BelongsTo`
- `Order::procurementGroup() -> BelongsTo`
- `Order::producingLot() -> BelongsTo`
- `Order::product() -> BelongsTo`
- `Order::productionLocation() -> BelongsTo`
- `Order::rawMaterialMoves() -> HasMany`
- `Order::sourceLocation() -> BelongsTo`
- `Order::unbuildOrders() -> HasMany`
- `Order::uom() -> BelongsTo`
- `Order::workOrders() -> HasMany`
- `ProcurementGroup::orders() -> HasMany`
- `Product::billOfMaterialLines() -> HasMany`
- `Product::billsOfMaterials() -> HasMany`
- `Product::moveLines() -> HasMany`
- `Product::moves() -> HasMany`
- `Product::variants() -> HasMany`
- `UnbuildOrder::billOfMaterial() -> BelongsTo`
- `UnbuildOrder::company() -> BelongsTo`
- `UnbuildOrder::creator() -> BelongsTo`
- `UnbuildOrder::destinationLocation() -> BelongsTo`
- `UnbuildOrder::location() -> BelongsTo`
- `UnbuildOrder::lot() -> BelongsTo`
- `UnbuildOrder::manufacturingOrder() -> BelongsTo`
- `UnbuildOrder::product() -> BelongsTo`
- `UnbuildOrder::uom() -> BelongsTo`
- `Warehouse::manuType() -> BelongsTo`
- `Warehouse::manufactureMtoPull() -> BelongsTo`
- `Warehouse::manufacturePull() -> BelongsTo`
- `Warehouse::manufactureRoute() -> BelongsTo`
- `Warehouse::pbmLocation() -> BelongsTo`
- `Warehouse::pbmMtoPull() -> BelongsTo`
- `Warehouse::pbmType() -> BelongsTo`
- `Warehouse::samLocation() -> BelongsTo`
- `Warehouse::samRule() -> BelongsTo`
- `Warehouse::samType() -> BelongsTo`
- `Warehouse::suppliedWarehouses() -> BelongsTo`
- `Warehouse::supplierWarehouses() -> BelongsTo`
- `WorkCenter::alternativeWorkCenters() -> BelongsTo`
- `WorkCenter::calendar() -> BelongsTo`
- `WorkCenter::capacities() -> HasMany`
- `WorkCenter::company() -> BelongsTo`
- `WorkCenter::creator() -> BelongsTo`
- `WorkCenter::operations() -> HasMany`
- `WorkCenter::productivityLogs() -> HasMany`
- `WorkCenter::tags() -> BelongsTo`
- `WorkCenter::workOrders() -> HasMany`
- `WorkCenterCapacity::creator() -> BelongsTo`
- `WorkCenterCapacity::product() -> BelongsTo`
- `WorkCenterCapacity::workCenter() -> BelongsTo`
- `WorkCenterLossType::creator() -> BelongsTo`
- `WorkCenterLossType::productivityLosses() -> HasMany`
- `WorkCenterProductivityLog::assignedUser() -> BelongsTo`
- `WorkCenterProductivityLog::company() -> BelongsTo`
- `WorkCenterProductivityLog::creator() -> BelongsTo`
- `WorkCenterProductivityLog::loss() -> BelongsTo`
- `WorkCenterProductivityLog::workCenter() -> BelongsTo`
- `WorkCenterProductivityLog::workOrder() -> BelongsTo`
- `WorkCenterProductivityLoss::creator() -> BelongsTo`
- `WorkCenterProductivityLoss::lossType() -> BelongsTo`
- `WorkCenterProductivityLoss::productivityLogs() -> HasMany`
- `WorkCenterTag::creator() -> BelongsTo`
- `WorkCenterTag::workCenters() -> BelongsTo`
- `WorkOrder::blockedByWorkOrders() -> BelongsTo`
- `WorkOrder::calendarLeave() -> BelongsTo`
- `WorkOrder::creator() -> BelongsTo`
- `WorkOrder::dependentWorkOrders() -> BelongsTo`
- `WorkOrder::finishedMoves() -> HasMany`
- `WorkOrder::manufacturingOrder() -> BelongsTo`
- `WorkOrder::operation() -> BelongsTo`
- `WorkOrder::product() -> BelongsTo`
- `WorkOrder::productivityLogs() -> HasMany`
- `WorkOrder::rawMaterialMoves() -> HasMany`
- `WorkOrder::uom() -> BelongsTo`
- `WorkOrder::workCenter() -> BelongsTo`

## Application entry points

### Actions

- None found

### Services

- `src/Services/KitExpander.php`
- `src/Services/OrderWorkflow.php`
- `src/Services/ProductionRecorder.php`

### Enums

- `src/Enums/BillOfMaterialConsumption.php`
- `src/Enums/BillOfMaterialReadyToProduce.php`
- `src/Enums/BillOfMaterialType.php`
- `src/Enums/ManufacturingOrderPriority.php`
- `src/Enums/ManufacturingOrderReservationState.php`
- `src/Enums/ManufacturingOrderState.php`
- `src/Enums/OperationTimeMode.php`
- `src/Enums/OperationWorksheetType.php`
- `src/Enums/UnbuildOrderState.php`
- `src/Enums/WorkCenterWorkingState.php`
- `src/Enums/WorkOrderProductionAvailability.php`
- `src/Enums/WorkOrderState.php`

### Jobs

- None found

### Events and listeners

- `src/Events/OrderCanceled.php`
- `src/Events/OrderConfirmed.php`
- `src/Events/OrderDone.php`
- `src/Events/OrderPlanned.php`
- `src/Events/OrderStarted.php`

### Controllers

- None found

### Form requests

- None found

### API resources

- None found

### Policies

- `src/Policies/BillOfMaterialPolicy.php`
- `src/Policies/LotPolicy.php`
- `src/Policies/OperationPolicy.php`
- `src/Policies/OrderPolicy.php`
- `src/Policies/ProductPolicy.php`
- `src/Policies/UnbuildOrderPolicy.php`
- `src/Policies/WorkCenterLossTypePolicy.php`
- `src/Policies/WorkCenterPolicy.php`
- `src/Policies/WorkCenterProductivityLogPolicy.php`
- `src/Policies/WorkCenterProductivityLossPolicy.php`
- `src/Policies/WorkOrderPolicy.php`

## Filament surface

- `src/Filament/Clusters/Configurations.php`
- `src/Filament/Clusters/Configurations/Resources/OperationResource.php`
- `src/Filament/Clusters/Configurations/Resources/OperationResource/Pages/CreateOperation.php`
- `src/Filament/Clusters/Configurations/Resources/OperationResource/Pages/EditOperation.php`
- `src/Filament/Clusters/Configurations/Resources/OperationResource/Pages/ListOperations.php`
- `src/Filament/Clusters/Configurations/Resources/OperationResource/Pages/ViewOperation.php`
- `src/Filament/Clusters/Configurations/Resources/OperationResource/Schemas/OperationForm.php`
- `src/Filament/Clusters/Configurations/Resources/OperationResource/Schemas/OperationInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/OperationResource/Tables/OperationsTable.php`
- `src/Filament/Clusters/Configurations/Resources/WorkCenterResource.php`
- `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Pages/CreateWorkCenter.php`
- `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Pages/EditWorkCenter.php`
- `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Pages/ListWorkCenters.php`
- `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Pages/ManageOperations.php`
- `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Pages/ViewWorkCenter.php`
- `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Schemas/WorkCenterForm.php`
- `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Schemas/WorkCenterInfolist.php`
- `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Tables/WorkCentersTable.php`
- `src/Filament/Clusters/Operations.php`
- `src/Filament/Clusters/Operations/Actions/CancelAction.php`
- `src/Filament/Clusters/Operations/Actions/ConfirmAction.php`
- `src/Filament/Clusters/Operations/Actions/DoneAction.php`
- `src/Filament/Clusters/Operations/Actions/PlanAction.php`
- `src/Filament/Clusters/Operations/Actions/Print/PrintLabelsAction.php`
- `src/Filament/Clusters/Operations/Actions/Print/PrintMOAction.php`
- `src/Filament/Clusters/Operations/Actions/StartAction.php`
- `src/Filament/Clusters/Operations/Actions/UnplanAction.php`
- `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource.php`
- `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Pages/CreateManufacturingOrder.php`
- `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Pages/EditManufacturingOrder.php`
- `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Pages/ListManufacturingOrders.php`
- `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Pages/ManageTransfers.php`
- `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Pages/OverviewManufacturingOrder.php`
- `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Pages/ViewManufacturingOrder.php`
- `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Schemas/ManufacturingOrderForm.php`
- `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Schemas/ManufacturingOrderInfolist.php`
- `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Tables/ManufacturingOrdersTable.php`
- `src/Filament/Clusters/Operations/Resources/TransferResource.php`
- `src/Filament/Clusters/Operations/Resources/TransferResource/Pages/EditTransfer.php`
- `src/Filament/Clusters/Operations/Resources/TransferResource/Pages/ManageMoves.php`
- `src/Filament/Clusters/Operations/Resources/TransferResource/Pages/ViewTransfer.php`
- `src/Filament/Clusters/Operations/Resources/TransferResource/Tables/TransfersTable.php`
- `src/Filament/Clusters/Operations/Resources/WorkOrderResource.php`
- `src/Filament/Clusters/Operations/Resources/WorkOrderResource/Pages/EditWorkOrder.php`
- `src/Filament/Clusters/Operations/Resources/WorkOrderResource/Pages/ListWorkOrders.php`
- `src/Filament/Clusters/Operations/Resources/WorkOrderResource/Pages/ViewWorkOrder.php`
- `src/Filament/Clusters/Operations/Resources/WorkOrderResource/Schemas/WorkOrderForm.php`
- `src/Filament/Clusters/Operations/Resources/WorkOrderResource/Schemas/WorkOrderInfolist.php`
- `src/Filament/Clusters/Operations/Resources/WorkOrderResource/Tables/WorkOrdersTable.php`
- `src/Filament/Clusters/PluginSettings.php`
- `src/Filament/Clusters/Products.php`
- `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource.php`
- `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Pages/BillOfMaterialOverview.php`
- `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Pages/CreateBillOfMaterial.php`
- `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Pages/EditBillOfMaterial.php`
- `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Pages/ListBillsOfMaterial.php`
- `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Pages/ViewBillOfMaterial.php`
- `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Schemas/BillOfMaterialForm.php`
- `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Schemas/BillOfMaterialInfolist.php`
- `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Tables/BillsOfMaterialTable.php`
- `src/Filament/Clusters/Products/Resources/LotResource.php`
- `src/Filament/Clusters/Products/Resources/LotResource/Pages/CreateLot.php`
- `src/Filament/Clusters/Products/Resources/LotResource/Pages/EditLot.php`
- `src/Filament/Clusters/Products/Resources/LotResource/Pages/ListLots.php`
- `src/Filament/Clusters/Products/Resources/LotResource/Pages/ManageQuantities.php`
- `src/Filament/Clusters/Products/Resources/LotResource/Pages/ViewLot.php`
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
- `src/Filament/Clusters/Settings/Pages/ManageOperations.php`
- `src/Filament/Clusters/Settings/Pages/ManagePlanning.php`
- `src/Filament/Pages/Settings/ManageOperations.php`

## Cross-plugin namespaces imported

- `Chatter`
- `Field`
- `Inventory`
- `PluginManager`
- `Product`
- `Purchase`
- `Security`
- `Support`
- `TableViews`

## Existing tests

- `tests/Feature/Workflows/CompanyIsolationTest.php`
- `tests/Feature/Workflows/CompanyScopingInvariantsTest.php`
- `tests/Feature/Workflows/ManufacturingOrderTest.php`
- `tests/Feature/Workflows/OneStepManufacturingOrderTest.php`
- `tests/Feature/Workflows/ThreeStepsManufacturingOrderTest.php`
- `tests/Feature/Workflows/TwoStepsManufacturingOrderTest.php`
- `tests/Feature/Workflows/WorkOrderTest.php`
- `tests/Helpers/ManufacturingHelper.php`
