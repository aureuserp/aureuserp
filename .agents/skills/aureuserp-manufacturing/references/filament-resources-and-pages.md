# manufacturing Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `OperationResource`

- File: `src/Filament/Clusters/Configurations/Resources/OperationResource.php`
- Model: `Operation::class`
- Registered pages/routes:
  - `index` -> `ListOperations` at `/`
  - `create` -> `CreateOperation` at `/create`
  - `view` -> `ViewOperation` at `/{record}`
  - `edit` -> `EditOperation` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: bill_of_material_id`, `Select: work_center_id`, `Select: attributeValues`, `Select: blockedByOperations`, `TextEntry: company`, `Radio: worksheet_type`, `FileUpload: worksheet`, `TextInput: worksheet_google_slide_url`, `Textarea: note`, `Radio: time_mode`, `TextInput: time_mode_batch`, `TextInput: manual_cycle_time`, `TextEntry: name`, `TextEntry: billOfMaterial.code`, `TextEntry: workCenter.name`, `TextEntry: attributeValues.attributeOption.name`, `TextEntry: billOfMaterial.company.name`, `TextEntry: worksheet_type`, `TextEntry: worksheet`, `TextEntry: worksheet_google_slide_url`, `TextEntry: note`, `TextEntry: time_mode`, `TextEntry: time_mode_batch`, `TextEntry: manual_cycle_time`, `TextEntry: creator.name`, `TextEntry: created_at`, `TextEntry: updated_at`, `TextColumn: name`, `TextColumn: bill_of_material_id`, `TextColumn: workCenter.name`, `TextColumn: time_mode`, `TextColumn: manual_cycle_time`, `TextColumn: worksheet_type`, `TextColumn: deleted_at`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `DeleteAction`, `CreateAction`, `ViewAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/OperationResource/Pages/CreateOperation.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Configurations/Resources/OperationResource/Pages/EditOperation.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/OperationResource/Pages/ListOperations.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/OperationResource/Pages/ViewOperation.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/OperationResource/Schemas/OperationForm.php`
  - `src/Filament/Clusters/Configurations/Resources/OperationResource/Schemas/OperationInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/OperationResource/Tables/OperationsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `WorkCenterResource`

- File: `src/Filament/Clusters/Configurations/Resources/WorkCenterResource.php`
- Model: `WorkCenter::class`
- Registered pages/routes:
  - `index` -> `ListWorkCenters` at `/`
  - `create` -> `CreateWorkCenter` at `/create`
  - `view` -> `ViewWorkCenter` at `/{record}`
  - `edit` -> `EditWorkCenter` at `/{record}/edit`
  - `operations` -> `ManageOperations` at `/{record}/operations`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: code`, `Select: tags`, `ColorPicker: color`, `Select: alternativeWorkCenters`, `Select: calendar_id`, `Select: company_id`, `Textarea: note`, `Repeater: capacities`, `Select: product_id`, `TextEntry: product_uom`, `TextInput: capacity`, `TextInput: time_start`, `TextInput: time_stop`, `TextInput: time_efficiency`, `TextInput: default_capacity`, `TextInput: oee_target`, `TextInput: setup_time`, `TextInput: cleanup_time`, `TextInput: costs_per_hour`, `TextEntry: name`, `TextEntry: code`, `TextEntry: working_state`, `TextEntry: tags.name`, `TextEntry: alternativeWorkCenters.name`, `TextEntry: calendar.name`, `TextEntry: company.name`, `TextEntry: note`, `TextEntry: product.name`, `TextEntry: product.uom.name`, `TextEntry: capacity`, `TextEntry: time_start`, `TextEntry: time_stop`, `TextEntry: time_efficiency`, `TextEntry: default_capacity`, `TextEntry: oee_target`, `TextEntry: setup_time`, `TextEntry: cleanup_time`, `TextEntry: costs_per_hour`, `TextEntry: creator.name`, `TextEntry: created_at`, `TextEntry: updated_at`, `TextColumn: name`, `TextColumn: code`, `TextColumn: company.name`, `TextColumn: calendar.name`, `TextColumn: working_state`, `TextColumn: default_capacity`, `TextColumn: time_efficiency`, `TextColumn: costs_per_hour`, `TextColumn: deleted_at`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `DeleteAction`, `CreateAction`, `ViewAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Pages/CreateWorkCenter.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Pages/EditWorkCenter.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Pages/ListWorkCenters.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Pages/ManageOperations.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Pages/ViewWorkCenter.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Schemas/WorkCenterForm.php`
  - `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Schemas/WorkCenterInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/WorkCenterResource/Tables/WorkCentersTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ManufacturingOrderResource`

- File: `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource.php`
- Model: `Order::class`
- Registered pages/routes:
  - `index` -> `ListManufacturingOrders` at `/`
  - `create` -> `CreateManufacturingOrder` at `/create`
  - `view` -> `ViewManufacturingOrder` at `/{record}`
  - `edit` -> `EditManufacturingOrder` at `/{record}/edit`
  - `overview` -> `OverviewManufacturingOrder` at `/{record}/overview`
  - `transfers` -> `ManageTransfers` at `/{record}/transfers`
- Form/table/infolist fields discovered: `Select: product_id`, `Select: bill_of_material_id`, `DateTimePicker: started_at`, `DateTimePicker: finished_at`, `Select: assigned_user_id`, `TextEntry: by_products_process_note`, `Select: operation_type_id`, `Select: source_location_id`, `Select: destination_location_id`, `Select: company_id`, `Hidden: destination_location_id`, `TextInput: quantity_producing`, `TextInput: quantity`, `Select: uom_id`, `Repeater: rawMaterialMoves`, `Hidden: name`, `Hidden: operation_type_id`, `Hidden: bom_line_id`, `Hidden: source_location_id`, `Hidden: display_from`, `Hidden: display_forecast`, `TextEntry: rendered_display_from`, `TextInput: product_uom_qty`, `TextEntry: rendered_display_forecast`, `Repeater: workOrders`, `Hidden: operation_id`, `TextInput: name`, `Hidden: product_id`, `Hidden: duration`, `Hidden: quantity_remaining`, `Hidden: display_product`, `Select: work_center_id`, `TextEntry: rendered_display_product`, `TextEntry: rendered_display_quantity_remaining`, `TextEntry: rendered_display_quantity_produced`, `TextInput: expected_duration`, `TextEntry: rendered_display_real_duration`, `TextEntry: state`, `TextEntry: product.name`, `TextEntry: quantity`, `TextEntry: bill_of_material_id`, `TextEntry: consumption_efficiency`, `TextEntry: started_at`, `TextEntry: finished_at`, `TextEntry: assignedUser.name`, `TextEntry: sourceLocation.full_name`, `TextEntry: product_uom_qty`, `TextEntry: uom.name`, `TextEntry: operation.name`, `TextEntry: workCenter.name`, `TextEntry: quantity_remaining`, `TextEntry: expected_duration`, `TextEntry: duration`, `TextEntry: destinationLocation.full_name`, `TextEntry: operationType.name`, `TextEntry: finalLocation.full_name`, `TextEntry: company.name`, `TextColumn: name`, `TextColumn: started_at`, `TextColumn: finished_at`, `TextColumn: deadline_at`, `TextColumn: product.name`, `TextColumn: producingLot.name`, `TextColumn: bill_of_material_id`, `TextColumn: origin`, `TextColumn: assignedUser.name`, `TextColumn: reservation_state`, `TextColumn: components_availability`, `TextColumn: quantity`, `TextColumn: uom.name`, `TextColumn: consumption_efficiency`, `TextColumn: work_orders_expected_duration`, `TextColumn: work_orders_real_duration`, `TextColumn: company.name`, `TextColumn: state`
- Actions discovered: `ChatterAction`, `DoneAction: done`, `ConfirmAction: confirm`, `PlanAction: plan`, `UnplanAction: unplan`, `StartAction: start`, `CancelAction: cancel`, `PrintMOAction`, `PrintLabelsAction`, `CreateAction`, `Action: openWorkOrder`, `Action: button_start`, `Action: button_pending`, `Action: button_done`, `ViewAction`, `EditAction`, `DeleteAction`, `DeleteBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `DoneAction: done` - inspect the configured callback and target records before changing it.
  - `ConfirmAction: confirm` - inspect the configured callback and target records before changing it.
  - `PlanAction: plan` - inspect the configured callback and target records before changing it.
  - `UnplanAction: unplan` - inspect the configured callback and target records before changing it.
  - `StartAction: start` - inspect the configured callback and target records before changing it.
  - `CancelAction: cancel` - inspect the configured callback and target records before changing it.
  - `PrintMOAction` - inspect the configured callback and target records before changing it.
  - `PrintLabelsAction` - inspect the configured callback and target records before changing it.
  - `CreateAction` - creates a model record through the resource form.
  - `Action: openWorkOrder` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: button_start` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: button_pending` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: button_done` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Pages/CreateManufacturingOrder.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Pages/EditManufacturingOrder.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Pages/ListManufacturingOrders.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Pages/ManageTransfers.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Pages/OverviewManufacturingOrder.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Pages/ViewManufacturingOrder.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Schemas/ManufacturingOrderForm.php`
  - `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Schemas/ManufacturingOrderInfolist.php`
  - `src/Filament/Clusters/Operations/Resources/ManufacturingOrderResource/Tables/ManufacturingOrdersTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `TransferResource`

- File: `src/Filament/Clusters/Operations/Resources/TransferResource.php`
- Model: `Operation::class`
- Registered pages/routes:
  - `view` -> `ViewTransfer` at `/{record}/view`
  - `edit` -> `EditTransfer` at `/{record}/edit`
  - `moves` -> `ManageMoves` at `/{record}/moves`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ChatterAction`, `TodoAction`, `CheckAvailabilityAction`, `ValidateAction`, `CancelAction`, `ReturnAction`, `PickingOperationAction`, `DeliverySlipAction`, `PackageAction`, `LabelsAction`, `DeleteAction`, `NextTransferAction`, `ViewAction`, `EditAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `TodoAction` - inspect the configured callback and target records before changing it.
  - `CheckAvailabilityAction` - inspect the configured callback and target records before changing it.
  - `ValidateAction` - inspect the configured callback and target records before changing it.
  - `CancelAction` - inspect the configured callback and target records before changing it.
  - `ReturnAction` - inspect the configured callback and target records before changing it.
  - `PickingOperationAction` - inspect the configured callback and target records before changing it.
  - `DeliverySlipAction` - inspect the configured callback and target records before changing it.
  - `PackageAction` - inspect the configured callback and target records before changing it.
  - `LabelsAction` - inspect the configured callback and target records before changing it.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `NextTransferAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
- Supporting classes:
  - `src/Filament/Clusters/Operations/Resources/TransferResource/Pages/EditTransfer.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Operations/Resources/TransferResource/Pages/ManageMoves.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Operations/Resources/TransferResource/Pages/ViewTransfer.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Operations/Resources/TransferResource/Tables/TransfersTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `WorkOrderResource`

- File: `src/Filament/Clusters/Operations/Resources/WorkOrderResource.php`
- Model: `WorkOrder::class`
- Registered pages/routes:
  - `index` -> `ListWorkOrders` at `/`
  - `view` -> `ViewWorkOrder` at `/{record}`
  - `edit` -> `EditWorkOrder` at `/{record}/edit`
- Form/table/infolist fields discovered: `Select: operation_id`, `Select: work_center_id`, `DateTimePicker: started_at`, `DateTimePicker: finished_at`, `TextInput: expected_duration`, `TextInput: display_product`, `TextInput: display_quantity`, `TextInput: display_lot_serial`, `Select: manufacturing_order_id`, `TextEntry: display_total_real_duration`, `Select: blockedByWorkOrders`, `Hidden: name`, `Hidden: product_id`, `Hidden: uom_id`, `Hidden: display_quantity`, `Repeater: productivityLogs`, `Hidden: work_center_id`, `Hidden: company_id`, `Select: assigned_user_id`, `TextInput: duration`, `Select: loss_id`, `Repeater: rawMaterialMoves`, `Hidden: work_order_id`, `Hidden: source_location_id`, `Hidden: product_uom_qty`, `Hidden: quantity`, `TextEntry: rendered_display_product`, `TextEntry: rendered_to_consume`, `TextEntry: rendered_quantity`, `TextEntry: rendered_uom`, `TextEntry: operation.name`, `TextEntry: workCenter.name`, `TextEntry: product.name`, `TextEntry: quantity_remaining`, `TextEntry: manufacturingOrder.reference`, `TextEntry: manufacturingOrder.producingLot.name`, `TextEntry: started_at`, `TextEntry: finished_at`, `TextEntry: expected_duration`, `TextEntry: duration`, `TextEntry: assignedUser.name`, `TextEntry: loss.name`, `TextEntry: sourceLocation.full_name`, `TextEntry: product_uom_qty`, `TextEntry: uom.name`, `TextEntry: display_name`, `TextEntry: state`, `TextColumn: operation.name`, `TextColumn: workCenter.name`, `TextColumn: manufacturing_order_id`, `TextColumn: product.name`, `TextColumn: quantity_remaining`, `TextColumn: manufacturingOrder.producingLot.name`, `TextColumn: started_at`, `TextColumn: finished_at`, `TextColumn: expected_duration`, `TextColumn: duration`, `TextColumn: state`
- Actions discovered: `Action: button_start`, `Action: button_pending`, `Action: button_done`, `ViewAction`, `EditAction`
- Action effects:
  - `Action: button_start` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: button_pending` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: button_done` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
- Supporting classes:
  - `src/Filament/Clusters/Operations/Resources/WorkOrderResource/Pages/EditWorkOrder.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Operations/Resources/WorkOrderResource/Pages/ListWorkOrders.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Operations/Resources/WorkOrderResource/Pages/ViewWorkOrder.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Operations/Resources/WorkOrderResource/Schemas/WorkOrderForm.php`
  - `src/Filament/Clusters/Operations/Resources/WorkOrderResource/Schemas/WorkOrderInfolist.php`
  - `src/Filament/Clusters/Operations/Resources/WorkOrderResource/Tables/WorkOrdersTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `BillsOfMaterialResource`

- File: `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource.php`
- Model: `BillOfMaterial::class`
- Registered pages/routes:
  - `index` -> `ListBillsOfMaterial` at `/`
  - `create` -> `CreateBillOfMaterial` at `/create`
  - `overview` -> `BillOfMaterialOverview` at `/{record}/overview`
  - `view` -> `ViewBillOfMaterial` at `/{record}`
  - `edit` -> `EditBillOfMaterial` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: quantity`, `Select: variant_id`, `Select: product_id`, `Select: product_variant_id`, `Select: uom_id`, `TextInput: code`, `Radio: type`, `Select: company_id`, `TextEntry: kit_information`, `Radio: ready_to_produce`, `Select: operation_type_id`, `Select: consumption`, `Toggle: allow_operation_dependencies`, `TextInput: produce_delay`, `TextInput: days_to_prepare_mo`, `Repeater: lines`, `Hidden: company_id`, `Select: attributeValues`, `Select: operation_id`, `Checkbox: is_manual_consumption`, `Repeater: operations`, `Hidden: bill_of_material_id`, `Hidden: name`, `Hidden: work_center_id`, `Hidden: time_mode`, `Hidden: time_mode_batch`, `Hidden: manual_cycle_time`, `Hidden: worksheet_type`, `Hidden: worksheet`, `Hidden: worksheet_google_slide_url`, `Hidden: note`, `TextEntry: display_name`, `TextEntry: display_work_center_id`, `TextEntry: display_time_mode`, `TextEntry: display_time_mode_batch`, `TextEntry: display_company`, `TextEntry: display_attribute_values`, `TextEntry: display_manual_cycle_time`, `Repeater: byproducts`, `TextEntry: product.name`, `TextEntry: product_variant`, `TextEntry: quantity`, `TextEntry: uom.name`, `TextEntry: code`, `TextEntry: type`, `TextEntry: company.name`, `TextEntry: attribute_values`, `TextEntry: operation.name`, `IconEntry: is_manual_consumption`, `TextEntry: name`, `TextEntry: workCenter.name`, `TextEntry: time_mode`, `TextEntry: time_mode_batch`, `TextEntry: manual_cycle_time`, `TextEntry: ready_to_produce`, `TextEntry: operationType.name`, `TextEntry: consumption`, `IconEntry: allow_operation_dependencies`, `TextEntry: produce_delay`, `TextEntry: days_to_prepare_mo`, `TextEntry: creator.name`, `TextEntry: created_at`, `TextEntry: updated_at`, `TextColumn: code`, `TextColumn: product.name`, `TextColumn: quantity`, `TextColumn: uom.name`, `TextColumn: type`, `TextColumn: company.name`, `TextColumn: deleted_at`, `TextColumn: updated_at`
- Actions discovered: `CreateAction`, `Action: copyExistingOperation`, `Action: editOperation`, `ViewAction`, `EditAction`, `RestoreAction`, `DeleteAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `Action: copyExistingOperation` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: editOperation` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Pages/BillOfMaterialOverview.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
  - `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Pages/CreateBillOfMaterial.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Pages/EditBillOfMaterial.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Pages/ListBillsOfMaterial.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Pages/ViewBillOfMaterial.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Schemas/BillOfMaterialForm.php`
  - `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Schemas/BillOfMaterialInfolist.php`
  - `src/Filament/Clusters/Products/Resources/BillsOfMaterialResource/Tables/BillsOfMaterialTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `LotResource`

- File: `src/Filament/Clusters/Products/Resources/LotResource.php`
- Model: `Lot::class`
- Registered pages/routes:
  - `index` -> `ListLots` at `/`
  - `create` -> `CreateLot` at `/create`
  - `view` -> `ViewLot` at `/{record}`
  - `edit` -> `EditLot` at `/{record}/edit`
  - `quantities` -> `ManageQuantities` at `/{record}/quantities`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Products/Resources/LotResource/Pages/CreateLot.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/LotResource/Pages/EditLot.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/LotResource/Pages/ListLots.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/LotResource/Pages/ManageQuantities.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/LotResource/Pages/ViewLot.php` - Inspect the parent class and actions to determine mutation and navigation effects.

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
  - `boms` -> `ManageBillsOfMaterials` at `/{record}/boms`
  - `attributes` -> `ManageAttributes` at `/{record}/attributes`
  - `variants` -> `ManageVariants` at `/{record}/variants`
  - `moves` -> `ManageMoves` at `/{record}/moves`
  - `quantities` -> `ManageQuantities` at `/{record}/quantities`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `CreateAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/CreateProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/EditProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ListProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageAttributes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageBillsOfMaterials.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageMoves.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageQuantities.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageVariants.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageVendors.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ViewProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

# Standalone/custom pages

- `src/Filament/Clusters/Settings/Pages/ManageOperations.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Clusters/Settings/Pages/ManagePlanning.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Pages/Settings/ManageOperations.php` - Inspect the parent class and actions to determine mutation and navigation effects.
