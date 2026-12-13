# inventories Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `LocationResource`

- File: `src/Filament/Clusters/Configurations/Resources/LocationResource.php`
- Model: `Location::class`
- Registered pages/routes:
  - `index` -> `ListLocations` at `/`
  - `create` -> `CreateLocation` at `/create`
  - `view` -> `ViewLocation` at `/{record}`
  - `edit` -> `EditLocation` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: parent_id`, `RichEditor: description`, `Select: type`, `Select: company_id`, `Select: storage_category_id`, `Toggle: is_scrap`, `Toggle: is_dock`, `Toggle: is_replenish`, `TextInput: cyclic_inventory_frequency`, `TextEntry: last_inventory_date`, `TextEntry: next_inventory_date`, `TextEntry: name`, `TextEntry: parent.full_name`, `TextEntry: description`, `TextEntry: type`, `TextEntry: company.name`, `TextEntry: storageCategory.name`, `IconEntry: is_scrap`, `IconEntry: is_dock`, `IconEntry: is_replenish`, `TextEntry: cyclic_inventory_frequency`, `TextEntry: cyclic_inventory_last`, `TextEntry: cyclic_inventory_next_expected`, `TextEntry: created_at`, `TextEntry: creator.name`, `TextEntry: updated_at`, `TextColumn: full_name`, `TextColumn: type`, `TextColumn: storageCategory.name`, `TextColumn: company.name`, `TextColumn: deleted_at`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `Action: print`, `DeleteAction`, `CreateAction`, `ViewAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `BulkAction: print`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `Action: print` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `BulkAction: print` - inspect the configured callback and target records before changing it.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/LocationResource/Pages/CreateLocation.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Configurations/Resources/LocationResource/Pages/EditLocation.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/LocationResource/Pages/ListLocations.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/LocationResource/Pages/ViewLocation.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/LocationResource/Schemas/LocationForm.php`
  - `src/Filament/Clusters/Configurations/Resources/LocationResource/Schemas/LocationInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/LocationResource/Tables/LocationsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `OperationTypeResource`

- File: `src/Filament/Clusters/Configurations/Resources/OperationTypeResource.php`
- Model: `OperationType::class`
- Registered pages/routes:
  - `index` -> `ListOperationTypes` at `/`
  - `create` -> `CreateOperationType` at `/create`
  - `view` -> `ViewOperationType` at `/{record}`
  - `edit` -> `EditOperationType` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: type`, `TextInput: sequence_code`, `Toggle: print_label`, `Select: warehouse_id`, `Radio: reservation_method`, `Toggle: auto_show_reception_report`, `Select: company_id`, `Select: return_operation_type_id`, `Select: create_backorder`, `Select: move_type`, `Toggle: use_create_lots`, `Toggle: use_existing_lots`, `Select: source_location_id`, `Select: destination_location_id`, `Toggle: show_entire_packs`, `TextEntry: name`, `TextEntry: type`, `TextEntry: sequence_code`, `IconEntry: print_label`, `TextEntry: warehouse.name`, `TextEntry: reservation_method`, `IconEntry: auto_show_reception_report`, `TextEntry: company.name`, `TextEntry: returnOperationType.name`, `TextEntry: create_backorder`, `TextEntry: move_type`, `IconEntry: use_create_lots`, `IconEntry: use_existing_lots`, `TextEntry: sourceLocation.full_name`, `TextEntry: destinationLocation.full_name`, `TextEntry: created_at`, `TextEntry: creator.name`, `TextEntry: updated_at`, `TextColumn: name`, `TextColumn: company.name`, `TextColumn: warehouse.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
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
  - `src/Filament/Clusters/Configurations/Resources/OperationTypeResource/Pages/CreateOperationType.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Configurations/Resources/OperationTypeResource/Pages/EditOperationType.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/OperationTypeResource/Pages/ListOperationTypes.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/OperationTypeResource/Pages/ViewOperationType.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/OperationTypeResource/Schemas/OperationTypeForm.php`
  - `src/Filament/Clusters/Configurations/Resources/OperationTypeResource/Schemas/OperationTypeInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/OperationTypeResource/Tables/OperationTypesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PackageTypeResource`

- File: `src/Filament/Clusters/Configurations/Resources/PackageTypeResource.php`
- Model: `PackageType::class`
- Registered pages/routes:
  - `index` -> `ListPackageTypes` at `/`
  - `create` -> `CreatePackageType` at `/create`
  - `view` -> `ViewPackageType` at `/{record}`
  - `edit` -> `EditPackageType` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: barcode`, `Select: company_id`, `TextInput: length`, `TextInput: width`, `TextInput: height`, `TextInput: base_weight`, `TextInput: max_weight`, `TextEntry: name`, `TextEntry: length`, `TextEntry: width`, `TextEntry: height`, `TextEntry: base_weight`, `TextEntry: max_weight`, `TextEntry: barcode`, `TextEntry: company.name`, `TextEntry: created_at`, `TextEntry: creator.name`, `TextEntry: updated_at`, `TextColumn: name`, `TextColumn: height`, `TextColumn: width`, `TextColumn: length`, `TextColumn: barcode`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/PackageTypeResource/Pages/CreatePackageType.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Configurations/Resources/PackageTypeResource/Pages/EditPackageType.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/PackageTypeResource/Pages/ListPackageTypes.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/PackageTypeResource/Pages/ViewPackageType.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/PackageTypeResource/Schemas/PackageTypeForm.php`
  - `src/Filament/Clusters/Configurations/Resources/PackageTypeResource/Schemas/PackageTypeInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/PackageTypeResource/Tables/PackageTypesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PackagingResource`

- File: `src/Filament/Clusters/Configurations/Resources/PackagingResource.php`
- Model: `Packaging::class`
- Registered pages/routes:
  - `index` -> `ManagePackagings` at `/`
- Form/table/infolist fields discovered: `Select: product_id`, `Select: package_type_id`, `Select: routes`, `TextEntry: packageType.name`, `TextEntry: name`, `TextColumn: packageType.name`
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/PackagingResource/Pages/ManagePackagings.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/PackagingResource/Schemas/PackagingForm.php`
  - `src/Filament/Clusters/Configurations/Resources/PackagingResource/Schemas/PackagingInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/PackagingResource/Tables/PackagingsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProductAttributeResource`

- File: `src/Filament/Clusters/Configurations/Resources/ProductAttributeResource.php`
- Model: `Attribute::class`
- Registered pages/routes:
  - `index` -> `ListProductAttributes` at `/`
  - `create` -> `CreateProductAttribute` at `/create`
  - `view` -> `ViewProductAttribute` at `/{record}`
  - `edit` -> `EditProductAttribute` at `/{record}/edit`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/ProductAttributeResource/Pages/CreateProductAttribute.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/ProductAttributeResource/Pages/EditProductAttribute.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/ProductAttributeResource/Pages/ListProductAttributes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/ProductAttributeResource/Pages/ViewProductAttribute.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ProductCategoryResource`

- File: `src/Filament/Clusters/Configurations/Resources/ProductCategoryResource.php`
- Model: `Category::class`
- Registered pages/routes:
  - `index` -> `ListProductCategories` at `/`
  - `create` -> `CreateProductCategory` at `/create`
  - `view` -> `ViewProductCategory` at `/{record}`
  - `edit` -> `EditProductCategory` at `/{record}/edit`
  - `products` -> `ManageProducts` at `/{record}/products`
- Form/table/infolist fields discovered: `Select: routes`, `TextEntry: name`
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/ProductCategoryResource/Pages/CreateProductCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/ProductCategoryResource/Pages/EditProductCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/ProductCategoryResource/Pages/ListProductCategories.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/ProductCategoryResource/Pages/ManageProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/ProductCategoryResource/Pages/ViewProductCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/ProductCategoryResource/Schemas/ProductCategoryForm.php`
  - `src/Filament/Clusters/Configurations/Resources/ProductCategoryResource/Schemas/ProductCategoryInfolist.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PutawayRuleResource`

- File: `src/Filament/Clusters/Configurations/Resources/PutawayRuleResource.php`
- Model: `PutawayRule::class`
- Registered pages/routes:
  - `index` -> `ManagePutawayRules` at `/`
- Form/table/infolist fields discovered: `Select: company_id`, `Select: in_location_id`, `Select: out_location_id`, `Select: product_id`, `Select: category_id`, `Select: storage_category_id`, `Select: sub_location`, `TextColumn: inLocation.full_name`, `TextColumn: product.name`, `TextColumn: category.name`, `TextColumn: storageCategory.name`, `TextColumn: outLocation.full_name`, `TextColumn: sub_location`, `TextColumn: company.name`, `TextColumn: deleted_at`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `CreateAction`, `EditAction`, `RestoreAction`, `DeleteAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `RestoreAction` - restores a soft-deleted record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `ForceDeleteAction` - permanently deletes a soft-deleted record.
  - `RestoreBulkAction` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
  - `ForceDeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/PutawayRuleResource/Pages/ManagePutawayRules.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Clusters/Configurations/Resources/PutawayRuleResource/Schemas/PutawayRuleForm.php`
  - `src/Filament/Clusters/Configurations/Resources/PutawayRuleResource/Tables/PutawayRulesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `RouteResource`

- File: `src/Filament/Clusters/Configurations/Resources/RouteResource.php`
- Model: `Route::class`
- Registered pages/routes:
  - `index` -> `ListRoutes` at `/`
  - `create` -> `CreateRoute` at `/create`
  - `view` -> `ViewRoute` at `/{record}`
  - `edit` -> `EditRoute` at `/{record}/edit`
  - `rules` -> `ManageRules` at `/{record}/rules`
- Form/table/infolist fields discovered: `TextColumn: action`, `TextColumn: sourceLocation.full_name`, `TextColumn: destinationLocation.full_name`, `TextInput: name`, `Select: company_id`, `Toggle: product_category_selectable`, `Toggle: product_selectable`, `Toggle: packaging_selectable`, `Toggle: warehouse_selectable`, `Select: warehouses`, `TextEntry: name`, `TextEntry: company.name`, `IconEntry: product_category_selectable`, `IconEntry: product_selectable`, `IconEntry: packaging_selectable`, `IconEntry: warehouse_selectable`, `TextEntry: warehouses.name`, `TextEntry: created_at`, `TextEntry: creator.name`, `TextEntry: updated_at`, `TextColumn: name`, `TextColumn: company.name`, `TextColumn: deleted_at`, `TextColumn: created_at`, `TextColumn: updated_at`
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
  - `src/Filament/Clusters/Configurations/Resources/RouteResource/Pages/CreateRoute.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Configurations/Resources/RouteResource/Pages/EditRoute.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/RouteResource/Pages/ListRoutes.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/RouteResource/Pages/ManageRules.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Configurations/Resources/RouteResource/Pages/ViewRoute.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/RouteResource/RelationManagers/RulesRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/RouteResource/Schemas/RouteForm.php`
  - `src/Filament/Clusters/Configurations/Resources/RouteResource/Schemas/RouteInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/RouteResource/Tables/RoutesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `RuleResource`

- File: `src/Filament/Clusters/Configurations/Resources/RuleResource.php`
- Model: `Rule::class`
- Registered pages/routes:
  - `index` -> `ListRules` at `/`
  - `create` -> `CreateRule` at `/create`
  - `view` -> `ViewRule` at `/{record}`
  - `edit` -> `EditRule` at `/{record}/edit`
- Form/table/infolist fields discovered: `TextInput: name`, `Select: action`, `Select: operation_type_id`, `Select: source_location_id`, `Select: destination_location_id`, `Select: procure_method`, `Select: auto`, `TextEntry: placeholder`, `Select: partner_address_id`, `TextInput: delay`, `Select: route_id`, `Select: company_id`, `TextEntry: name`, `TextEntry: action`, `TextEntry: operationType.name`, `TextEntry: sourceLocation.full_name`, `TextEntry: destinationLocation.full_name`, `TextEntry: route.name`, `TextEntry: company.name`, `TextEntry: partner_address_id`, `TextEntry: delay`, `TextEntry: created_at`, `TextEntry: creator.name`, `TextEntry: updated_at`, `TextColumn: action`, `TextColumn: sourceLocation.full_name`, `TextColumn: destinationLocation.full_name`, `TextColumn: route.name`, `TextColumn: name`, `TextColumn: deleted_at`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `RestoreAction`, `ForceDeleteAction`, `RestoreBulkAction`, `DeleteBulkAction`, `ForceDeleteBulkAction`
- Action effects:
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
  - `src/Filament/Clusters/Configurations/Resources/RuleResource/Pages/CreateRule.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Configurations/Resources/RuleResource/Pages/EditRule.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/RuleResource/Pages/ListRules.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/RuleResource/Pages/ViewRule.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/RuleResource/Schemas/RuleForm.php`
  - `src/Filament/Clusters/Configurations/Resources/RuleResource/Schemas/RuleInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/RuleResource/Tables/RulesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `StorageCategoryResource`

- File: `src/Filament/Clusters/Configurations/Resources/StorageCategoryResource.php`
- Model: `StorageCategory::class`
- Registered pages/routes:
  - `index` -> `ListStorageCategories` at `/`
  - `create` -> `CreateStorageCategory` at `/create`
  - `view` -> `ViewStorageCategory` at `/{record}`
  - `edit` -> `EditStorageCategory` at `/{record}/edit`
  - `packages` -> `ManageCapacityByPackages` at `/{record}/packages`
  - `products` -> `ManageCapacityByProducts` at `/{record}/products`
  - `locations` -> `ManageLocations` at `/{record}/locations`
- Form/table/infolist fields discovered: `Select: package_type_id`, `TextInput: qty`, `TextColumn: packageType.name`, `TextColumn: qty`, `Select: product_id`, `TextColumn: product.name`, `TextInput: name`, `TextInput: max_weight`, `Select: allow_new_products`, `Select: company_id`, `TextEntry: name`, `TextEntry: max_weight`, `TextEntry: allow_new_products`, `TextEntry: company.name`, `TextEntry: created_at`, `TextEntry: creator.name`, `TextEntry: updated_at`, `TextColumn: name`, `TextColumn: allow_new_products`, `TextColumn: max_weight`, `TextColumn: company.name`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `ViewAction`, `DeleteAction`, `CreateAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ViewAction` - opens a read-only record view.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/StorageCategoryResource/Pages/CreateStorageCategory.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Configurations/Resources/StorageCategoryResource/Pages/EditStorageCategory.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/StorageCategoryResource/Pages/ListStorageCategories.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/StorageCategoryResource/Pages/ManageCapacityByPackages.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Configurations/Resources/StorageCategoryResource/Pages/ManageCapacityByProducts.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Configurations/Resources/StorageCategoryResource/Pages/ManageLocations.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Configurations/Resources/StorageCategoryResource/Pages/ViewStorageCategory.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/StorageCategoryResource/RelationManagers/CapacityByPackagesRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/StorageCategoryResource/RelationManagers/CapacityByProductsRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/StorageCategoryResource/Schemas/StorageCategoryForm.php`
  - `src/Filament/Clusters/Configurations/Resources/StorageCategoryResource/Schemas/StorageCategoryInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/StorageCategoryResource/Tables/StorageCategoriesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `UOMCategoryResource`

- File: `src/Filament/Clusters/Configurations/Resources/UOMCategoryResource.php`
- Model: `UOMCategory::class`
- Registered pages/routes:
  - `index` -> `ListUOMCategories` at `/`
  - `create` -> `CreateUOMCategory` at `/create`
  - `view` -> `ViewUOMCategory` at `/{record}`
  - `edit` -> `EditUOMCategory` at `/{record}/edit`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: none in local class (possibly inherited)
- Supporting classes:
  - `src/Filament/Clusters/Configurations/Resources/UOMCategoryResource/Pages/CreateUOMCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/UOMCategoryResource/Pages/EditUOMCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/UOMCategoryResource/Pages/ListUOMCategories.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Configurations/Resources/UOMCategoryResource/Pages/ViewUOMCategory.php` - Inspect the parent class and actions to determine mutation and navigation effects.

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `WarehouseResource`

- File: `src/Filament/Clusters/Configurations/Resources/WarehouseResource.php`
- Model: `Warehouse::class`
- Registered pages/routes:
  - `index` -> `ListWarehouses` at `/`
  - `create` -> `CreateWarehouse` at `/create`
  - `view` -> `ViewWarehouse` at `/{record}`
  - `edit` -> `EditWarehouse` at `/{record}/edit`
  - `routes` -> `ManageRoutes` at `/{record}/routes`
- Form/table/infolist fields discovered: `TextInput: name`, `TextInput: code`, `Select: company_id`, `Select: partner_address_id`, `Radio: reception_steps`, `Radio: delivery_steps`, `Radio: manufacture_steps`, `TextEntry: name`, `TextEntry: code`, `TextEntry: company.name`, `TextEntry: partnerAddress.name`, `TextEntry: reception_steps`, `TextEntry: delivery_steps`, `TextEntry: supplierWarehouses.name`, `TextEntry: created_at`, `TextEntry: creator.name`, `TextEntry: updated_at`, `TextColumn: name`, `TextColumn: code`, `TextColumn: company.name`, `TextColumn: partnerAddress.name`, `TextColumn: deleted_at`, `TextColumn: created_at`, `TextColumn: updated_at`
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
  - `src/Filament/Clusters/Configurations/Resources/WarehouseResource/Pages/CreateWarehouse.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Configurations/Resources/WarehouseResource/Pages/EditWarehouse.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Configurations/Resources/WarehouseResource/Pages/ListWarehouses.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Configurations/Resources/WarehouseResource/Pages/ManageRoutes.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Configurations/Resources/WarehouseResource/Pages/ViewWarehouse.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Configurations/Resources/WarehouseResource/Schemas/WarehouseForm.php`
  - `src/Filament/Clusters/Configurations/Resources/WarehouseResource/Schemas/WarehouseInfolist.php`
  - `src/Filament/Clusters/Configurations/Resources/WarehouseResource/Tables/WarehousesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `DeliveryResource`

- File: `src/Filament/Clusters/Operations/Resources/DeliveryResource.php`
- Model: `Delivery::class`
- Registered pages/routes:
  - `index` -> `ListDeliveries` at `/`
  - `create` -> `CreateDelivery` at `/create`
  - `view` -> `ViewDelivery` at `/{record}/view`
  - `edit` -> `EditDelivery` at `/{record}/edit`
  - `moves` -> `ManageMoves` at `/{record}/moves`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ChatterAction`, `TodoAction`, `CheckAvailabilityAction`, `ValidateAction`, `CancelAction`, `ReturnAction`, `PickingOperationAction`, `DeliverySlipAction`, `PackageAction`, `LabelsAction`, `DeleteAction`, `NextTransferAction`, `CreateAction`, `ActivityTableAction`, `ViewAction`, `EditAction`, `DeleteBulkAction`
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
  - `CreateAction` - creates a model record through the resource form.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Operations/Resources/DeliveryResource/Pages/CreateDelivery.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Operations/Resources/DeliveryResource/Pages/EditDelivery.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Operations/Resources/DeliveryResource/Pages/ListDeliveries.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Operations/Resources/DeliveryResource/Pages/ManageMoves.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Operations/Resources/DeliveryResource/Pages/ViewDelivery.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Operations/Resources/DeliveryResource/Tables/DeliveriesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `DropshipResource`

- File: `src/Filament/Clusters/Operations/Resources/DropshipResource.php`
- Model: `Dropship::class`
- Registered pages/routes:
  - `index` -> `ListDropships` at `/`
  - `create` -> `CreateDropship` at `/create`
  - `edit` -> `EditDropship` at `/{record}/edit`
  - `view` -> `ViewDropship` at `/{record}/view`
  - `moves` -> `ManageMoves` at `/{record}/moves`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ChatterAction`, `TodoAction`, `ValidateAction`, `CancelAction`, `ReturnAction`, `PickingOperationAction`, `DeliverySlipAction`, `PackageAction`, `LabelsAction`, `DeleteAction`, `NextTransferAction`, `CreateAction`, `ViewAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `TodoAction` - inspect the configured callback and target records before changing it.
  - `ValidateAction` - inspect the configured callback and target records before changing it.
  - `CancelAction` - inspect the configured callback and target records before changing it.
  - `ReturnAction` - inspect the configured callback and target records before changing it.
  - `PickingOperationAction` - inspect the configured callback and target records before changing it.
  - `DeliverySlipAction` - inspect the configured callback and target records before changing it.
  - `PackageAction` - inspect the configured callback and target records before changing it.
  - `LabelsAction` - inspect the configured callback and target records before changing it.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `NextTransferAction` - inspect the configured callback and target records before changing it.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Operations/Resources/DropshipResource/Pages/CreateDropship.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Operations/Resources/DropshipResource/Pages/EditDropship.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Operations/Resources/DropshipResource/Pages/ListDropships.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Operations/Resources/DropshipResource/Pages/ManageMoves.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Operations/Resources/DropshipResource/Pages/ViewDropship.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Operations/Resources/DropshipResource/Tables/DropshipsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `InternalResource`

- File: `src/Filament/Clusters/Operations/Resources/InternalResource.php`
- Model: `InternalTransfer::class`
- Registered pages/routes:
  - `index` -> `ListInternals` at `/`
  - `create` -> `CreateInternal` at `/create`
  - `view` -> `ViewInternal` at `/{record}/view`
  - `edit` -> `EditInternal` at `/{record}/edit`
  - `moves` -> `ManageMoves` at `/{record}/moves`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ChatterAction`, `TodoAction`, `CheckAvailabilityAction`, `ValidateAction`, `CancelAction`, `ReturnAction`, `PickingOperationAction`, `DeliverySlipAction`, `PackageAction`, `LabelsAction`, `DeleteAction`, `NextTransferAction`, `CreateAction`, `ViewAction`, `EditAction`, `DeleteBulkAction`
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
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Operations/Resources/InternalResource/Pages/CreateInternal.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Operations/Resources/InternalResource/Pages/EditInternal.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Operations/Resources/InternalResource/Pages/ListInternals.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Operations/Resources/InternalResource/Pages/ManageMoves.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Operations/Resources/InternalResource/Pages/ViewInternal.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Operations/Resources/InternalResource/Tables/InternalsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `OperationResource`

- File: `src/Filament/Clusters/Operations/Resources/OperationResource.php`
- Model: `Operation::class`
- Form/table/infolist fields discovered: `TextColumn: product.name`, `TextColumn: scheduled_at`, `TextColumn: reference`, `TextColumn: lot.name`, `TextColumn: resultPackage.name`, `TextColumn: sourceLocation.full_name`, `TextColumn: destinationLocation.full_name`, `TextColumn: uom_qty`, `TextColumn: uom.name`, `TextColumn: state`, `TextColumn: creator.name`, `Select: partner_id`, `Select: operation_type_id`, `Select: source_location_id`, `Select: destination_location_id`, `Select: user_id`, `Select: move_type`, `DateTimePicker: scheduled_at`, `TextInput: origin`, `RichEditor: description`, `Repeater: moves`, `Select: product_id`, `Select: final_location_id`, `TextInput: description_picking`, `DateTimePicker: deadline`, `Select: product_packaging_id`, `TextInput: product_uom_qty`, `TextInput: quantity`, `Select: uom_id`, `Toggle: is_picked`, `Hidden: product_qty`, `TextInput: first_lot`, `TextInput: quantity_per_lot`, `TextInput: quantity_received`, `Toggle: keep_current_lines`, `Textarea: serials`, `Repeater: lines`, `Select: quantity_id`, `Select: lot_name`, `TextInput: name`, `Select: result_package_id`, `TextInput: qty`, `TextEntry: partner.name`, `TextEntry: operationType.name`, `TextEntry: sourceLocation.full_name`, `TextEntry: destinationLocation.full_name`, `TextEntry: product.name`, `TextEntry: finalLocation.full_name`, `TextEntry: description_picking`, `TextEntry: scheduled_at`, `TextEntry: deadline`, `TextEntry: productPackaging.name`, `TextEntry: product_uom_qty`, `TextEntry: quantity`, `TextEntry: uom.name`, `IconEntry: is_picked`, `TextEntry: user.name`, `TextEntry: move_type`, `TextEntry: origin`, `TextEntry: description`, `IconColumn: is_favorite`, `TextColumn: name`, `TextColumn: partner.name`, `TextColumn: user.name`, `TextColumn: deadline`, `TextColumn: closed_at`, `TextColumn: origin`, `TextColumn: operationType.name`, `TextColumn: company.name`
- Actions discovered: `DeleteAction`, `Action: openProduct`, `Action: manageLines`, `Action: generateLots`, `Action: importLots`
- Action effects:
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `Action: openProduct` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: manageLines` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: generateLots` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: importLots` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
- Supporting classes:
  - `src/Filament/Clusters/Operations/Resources/OperationResource/Pages/ManageMoves.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Operations/Resources/OperationResource/Schemas/OperationForm.php`
  - `src/Filament/Clusters/Operations/Resources/OperationResource/Schemas/OperationInfolist.php`
  - `src/Filament/Clusters/Operations/Resources/OperationResource/Tables/OperationsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `QuantityResource`

- File: `src/Filament/Clusters/Operations/Resources/QuantityResource.php`
- Model: `ProductQuantity::class`
- Registered pages/routes:
  - `index` -> `ManageQuantities` at `/`
- Form/table/infolist fields discovered: `Select: location_id`, `Select: product_id`, `Select: lot_id`, `Select: package_id`, `TextInput: counted_quantity`, `DatePicker: scheduled_at`, `TextColumn: location.full_name`, `TextColumn: storageCategory.name`, `TextColumn: product.name`, `TextColumn: product.category.name`, `TextColumn: lot.name`, `TextColumn: package.name`, `TextColumn: available_quantity`, `TextColumn: quantity`, `TextColumn: product.uom.name`, `TextColumn: inventory_diff_quantity`, `TextColumn: scheduled_at`, `TextColumn: user.name`, `TextColumn: company.name`
- Actions discovered: `CreateAction`, `Action: apply`, `Action: clear`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `Action: apply` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: clear` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
- Supporting classes:
  - `src/Filament/Clusters/Operations/Resources/QuantityResource/Pages/ManageQuantities.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Clusters/Operations/Resources/QuantityResource/Schemas/QuantityForm.php`
  - `src/Filament/Clusters/Operations/Resources/QuantityResource/Tables/QuantitiesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ReceiptResource`

- File: `src/Filament/Clusters/Operations/Resources/ReceiptResource.php`
- Model: `Receipt::class`
- Registered pages/routes:
  - `index` -> `ListReceipts` at `/`
  - `create` -> `CreateReceipt` at `/create`
  - `edit` -> `EditReceipt` at `/{record}/edit`
  - `view` -> `ViewReceipt` at `/{record}/view`
  - `moves` -> `ManageMoves` at `/{record}/moves`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `ChatterAction`, `TodoAction`, `ValidateAction`, `CancelAction`, `ReturnAction`, `PickingOperationAction`, `DeliverySlipAction`, `PackageAction`, `LabelsAction`, `DeleteAction`, `NextTransferAction`, `CreateAction`, `ActivityTableAction`, `ViewAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `TodoAction` - inspect the configured callback and target records before changing it.
  - `ValidateAction` - inspect the configured callback and target records before changing it.
  - `CancelAction` - inspect the configured callback and target records before changing it.
  - `ReturnAction` - inspect the configured callback and target records before changing it.
  - `PickingOperationAction` - inspect the configured callback and target records before changing it.
  - `DeliverySlipAction` - inspect the configured callback and target records before changing it.
  - `PackageAction` - inspect the configured callback and target records before changing it.
  - `LabelsAction` - inspect the configured callback and target records before changing it.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `NextTransferAction` - inspect the configured callback and target records before changing it.
  - `CreateAction` - creates a model record through the resource form.
  - `ActivityTableAction` - inspect the configured callback and target records before changing it.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Operations/Resources/ReceiptResource/Pages/CreateReceipt.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Operations/Resources/ReceiptResource/Pages/EditReceipt.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Operations/Resources/ReceiptResource/Pages/ListReceipts.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Operations/Resources/ReceiptResource/Pages/ManageMoves.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Operations/Resources/ReceiptResource/Pages/ViewReceipt.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Operations/Resources/ReceiptResource/Tables/ReceiptsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ReplenishmentResource`

- File: `src/Filament/Clusters/Operations/Resources/ReplenishmentResource.php`
- Model: `OrderPoint::class`
- Registered pages/routes:
  - `index` -> `ManageReplenishment` at `/`
- Form/table/infolist fields discovered: none in local class (possibly inherited)
- Actions discovered: `CreateAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Clusters/Operations/Resources/ReplenishmentResource/Pages/ManageReplenishment.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Clusters/Operations/Resources/ReplenishmentResource/Schemas/ReplenishmentForm.php`
  - `src/Filament/Clusters/Operations/Resources/ReplenishmentResource/Tables/ReplenishmentsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `ScrapResource`

- File: `src/Filament/Clusters/Operations/Resources/ScrapResource.php`
- Model: `Scrap::class`
- Registered pages/routes:
  - `index` -> `ListScraps` at `/`
  - `create` -> `CreateScrap` at `/create`
  - `view` -> `ViewScrap` at `/{record}/view`
  - `edit` -> `EditScrap` at `/{record}/edit`
  - `moves` -> `ManageMoves` at `/{record}/moves`
- Form/table/infolist fields discovered: `Select: product_id`, `TextInput: qty`, `Select: uom_id`, `Select: lot_id`, `Select: tags`, `TextInput: name`, `Select: package_id`, `Select: partner_id`, `Select: source_location_id`, `Select: destination_location_id`, `TextInput: origin`, `Select: company_id`, `TextEntry: product.name`, `TextEntry: qty`, `TextEntry: lot.name`, `TextEntry: tags.name`, `TextEntry: package.name`, `TextEntry: partner.name`, `TextEntry: sourceLocation.full_name`, `TextEntry: destinationLocation.full_name`, `TextEntry: origin`, `TextEntry: company.name`, `TextEntry: created_at`, `TextEntry: creator.name`, `TextEntry: updated_at`, `TextColumn: closed_at`, `TextColumn: name`, `TextColumn: product.name`, `TextColumn: lot.name`, `TextColumn: package.name`, `TextColumn: sourceLocation.full_name`, `TextColumn: destinationLocation.full_name`, `TextColumn: qty`, `TextColumn: uom.name`, `TextColumn: state`
- Actions discovered: `ChatterAction`, `Action: validate`, `DeleteAction`, `CreateAction`, `ViewAction`, `EditAction`, `DeleteBulkAction`
- Action effects:
  - `ChatterAction` - inspect the configured callback and target records before changing it.
  - `Action: validate` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Operations/Resources/ScrapResource/Pages/CreateScrap.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Operations/Resources/ScrapResource/Pages/EditScrap.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Operations/Resources/ScrapResource/Pages/ListScraps.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Operations/Resources/ScrapResource/Pages/ManageMoves.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Operations/Resources/ScrapResource/Pages/ViewScrap.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Operations/Resources/ScrapResource/Schemas/ScrapForm.php`
  - `src/Filament/Clusters/Operations/Resources/ScrapResource/Schemas/ScrapInfolist.php`
  - `src/Filament/Clusters/Operations/Resources/ScrapResource/Tables/ScrapsTable.php`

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
  - `quantities` -> `Pages\ManageQuantities` at `/{record}/quantities`
- Form/table/infolist fields discovered: `TextColumn: product.name`, `TextColumn: location.full_name`, `TextColumn: storageCategory.name`, `TextColumn: package.name`, `TextColumn: product.uom.name`, `TextInput: name`, `Select: product_id`, `Select: company_id`, `TextInput: reference`, `RichEditor: description`, `TextEntry: name`, `TextEntry: product.name`, `TextEntry: reference`, `TextEntry: description`, `TextEntry: total_quantity`, `TextEntry: company.name`, `TextEntry: created_at`, `TextEntry: creator.name`, `TextEntry: updated_at`, `TextColumn: name`, `TextColumn: reference`, `TextColumn: total_quantity`, `TextColumn: created_at`, `TextColumn: updated_at`
- Actions discovered: `Action: print`, `DeleteAction`, `CreateAction`, `ViewAction`, `EditAction`, `BulkAction: print`, `DeleteBulkAction`
- Action effects:
  - `Action: print` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `BulkAction: print` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Products/Resources/LotResource/Pages/CreateLot.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Products/Resources/LotResource/Pages/EditLot.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Products/Resources/LotResource/Pages/ListLots.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Products/Resources/LotResource/Pages/ManageQuantities.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Products/Resources/LotResource/Pages/ViewLot.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Products/Resources/LotResource/Schemas/LotForm.php`
  - `src/Filament/Clusters/Products/Resources/LotResource/Schemas/LotInfolist.php`
  - `src/Filament/Clusters/Products/Resources/LotResource/Tables/LotsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `PackageResource`

- File: `src/Filament/Clusters/Products/Resources/PackageResource.php`
- Model: `Package::class`
- Registered pages/routes:
  - `index` -> `ListPackages` at `/`
  - `create` -> `CreatePackage` at `/create`
  - `edit` -> `EditPackage` at `/{record}/edit`
  - `view` -> `ViewPackage` at `/{record}/view`
  - `products` -> `ManageProducts` at `/{record}/products`
  - `operations` -> `ManageOperations` at `/{record}/operations`
- Form/table/infolist fields discovered: `TextColumn: product.name`, `TextColumn: lot.name`, `TextColumn: quantity`, `TextColumn: product.uom.name`, `TextInput: name`, `Select: package_type_id`, `DatePicker: pack_date`, `Select: location_id`, `TextEntry: name`, `TextEntry: packageType.name`, `TextEntry: pack_date`, `TextEntry: location.full_name`, `TextEntry: company.name`, `TextEntry: created_at`, `TextEntry: creator.name`, `TextEntry: updated_at`, `TextColumn: name`, `TextColumn: packageType.name`, `TextColumn: location.full_name`, `TextColumn: company.name`
- Actions discovered: `Action: print-without-content`, `Action: print-with-content`, `DeleteAction`, `CreateAction`, `ViewAction`, `EditAction`, `BulkAction: print-without-content`, `BulkAction: print-with-content`, `DeleteBulkAction`
- Action effects:
  - `Action: print-without-content` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: print-with-content` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
  - `ViewAction` - opens a read-only record view.
  - `EditAction` - updates the selected model record.
  - `BulkAction: print-without-content` - inspect the configured callback and target records before changing it.
  - `BulkAction: print-with-content` - inspect the configured callback and target records before changing it.
  - `DeleteBulkAction` - inspect the configured callback and target records before changing it.
- Supporting classes:
  - `src/Filament/Clusters/Products/Resources/PackageResource/Pages/CreatePackage.php` - Creates a new model record through the resource form.
  - `src/Filament/Clusters/Products/Resources/PackageResource/Pages/EditPackage.php` - Updates an existing model record and may expose delete/restore actions.
  - `src/Filament/Clusters/Products/Resources/PackageResource/Pages/ListPackages.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Clusters/Products/Resources/PackageResource/Pages/ManageOperations.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Products/Resources/PackageResource/Pages/ManageProducts.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Products/Resources/PackageResource/Pages/ViewPackage.php` - Displays a read-only record/infolist and record actions.
  - `src/Filament/Clusters/Products/Resources/PackageResource/RelationManagers/ProductsRelationManager.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/PackageResource/Schemas/PackageForm.php`
  - `src/Filament/Clusters/Products/Resources/PackageResource/Schemas/PackageInfolist.php`
  - `src/Filament/Clusters/Products/Resources/PackageResource/Tables/PackagesTable.php`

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
  - `moves` -> `ManageMoves` at `/{record}/moves`
  - `quantities` -> `ManageQuantities` at `/{record}/quantities`
- Form/table/infolist fields discovered: `Select: product_id`, `TextInput: quantity`, `TextColumn: product.name`, `TextColumn: scheduled_at`, `TextColumn: reference`, `TextColumn: lot.name`, `TextColumn: resultPackage.name`, `TextColumn: sourceLocation.full_name`, `TextColumn: destinationLocation.full_name`, `TextColumn: uom_qty`, `TextColumn: uom.name`, `TextColumn: state`, `TextColumn: creator.name`, `Select: location_id`, `Select: lot_id`, `Select: package_id`, `TextColumn: location.full_name`, `TextColumn: storageCategory.name`, `TextColumn: package.name`, `TextColumn: reserved_quantity`, `TextColumn: product.uom.name`, `TextColumn: on_hand`, `TextColumn: forecasted`, `Toggle: is_storable`, `Select: tracking`, `Select: responsible_id`, `TextInput: weight`, `TextInput: volume`, `TextInput: sale_delay`, `TextInput: expiration_time`, `TextInput: use_time`, `TextInput: removal_time`, `TextInput: alert_time`, `IconEntry: is_storable`, `TextEntry: tracking`, `IconEntry: use_expiration_date`, `TextEntry: routes.name`, `TextEntry: responsible.name`, `TextEntry: weight`, `TextEntry: volume`, `TextEntry: sale_delay`, `TextEntry: expiration_time`, `TextEntry: use_time`, `TextEntry: removal_time`, `TextEntry: alert_time`
- Actions discovered: `DeleteAction`, `CreateAction`
- Action effects:
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
  - `CreateAction` - creates a model record through the resource form.
- Supporting classes:
  - `src/Filament/Clusters/Products/Resources/ProductResource/Actions/UpdateQuantityAction.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/CreateProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/EditProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ListProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageAttributes.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageBillsOfMaterials.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageMoves.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageQuantities.php` - Manages records through a parent relation and therefore affects both sides of that relation.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageVariants.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ManageVendors.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Pages/ViewProduct.php` - Inspect the parent class and actions to determine mutation and navigation effects.
  - `src/Filament/Clusters/Products/Resources/ProductResource/Schemas/InventoryProductSchema.php`
  - `src/Filament/Clusters/Products/Resources/ProductResource/Support/QuantityResolver.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `MoveResource`

- File: `src/Filament/Clusters/Reporting/Resources/MoveResource.php`
- Model: `MoveLine::class`
- Registered pages/routes:
  - `index` -> `ManageMoves` at `/`
- Form/table/infolist fields discovered: `TextColumn: product.name`, `TextColumn: scheduled_at`, `TextColumn: reference`, `TextColumn: lot.name`, `TextColumn: resultPackage.name`, `TextColumn: sourceLocation.full_name`, `TextColumn: destinationLocation.full_name`, `TextColumn: uom_qty`, `TextColumn: uom.name`, `TextColumn: state`, `TextColumn: creator.name`
- Actions discovered: `DeleteAction`
- Action effects:
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
- Supporting classes:
  - `src/Filament/Clusters/Reporting/Resources/MoveResource/Pages/ManageMoves.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Clusters/Reporting/Resources/MoveResource/Tables/MovesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

## `QuantityResource`

- File: `src/Filament/Clusters/Reporting/Resources/QuantityResource.php`
- Model: `ProductQuantity::class`
- Registered pages/routes:
  - `index` -> `ManageQuantities` at `/`
- Form/table/infolist fields discovered: `Select: product_id`, `Select: location_id`, `Select: lot_id`, `Select: package_id`, `TextInput: quantity`, `TextColumn: product.name`, `TextColumn: location.full_name`, `TextColumn: storageCategory.name`, `TextColumn: package.name`, `TextColumn: lot.name`, `TextColumn: reserved_quantity`, `TextColumn: product.uom.name`
- Actions discovered: `CreateAction`, `DeleteAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
- Supporting classes:
  - `src/Filament/Clusters/Reporting/Resources/QuantityResource/Pages/ManageQuantities.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Clusters/Reporting/Resources/QuantityResource/Schemas/QuantityForm.php`
  - `src/Filament/Clusters/Reporting/Resources/QuantityResource/Tables/QuantitiesTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

# Standalone/custom pages

- `src/Filament/Clusters/Settings/Pages/ManageLogistics.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Clusters/Settings/Pages/ManageOperations.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Clusters/Settings/Pages/ManageProducts.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Clusters/Settings/Pages/ManageTraceability.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Clusters/Settings/Pages/ManageWarehouses.php` - Persists application/plugin settings rather than a normal Eloquent resource.
- `src/Filament/Pages/Overview.php` - Custom workflow page; inspect its actions and service calls before changing behavior.
- `src/Filament/Pages/Settings/ManageLogistics.php` - Inspect the parent class and actions to determine mutation and navigation effects.
- `src/Filament/Pages/Settings/ManageOperations.php` - Inspect the parent class and actions to determine mutation and navigation effects.
- `src/Filament/Pages/Settings/ManageProducts.php` - Inspect the parent class and actions to determine mutation and navigation effects.
- `src/Filament/Pages/Settings/ManageTraceability.php` - Inspect the parent class and actions to determine mutation and navigation effects.
- `src/Filament/Pages/Settings/ManageWarehouses.php` - Inspect the parent class and actions to determine mutation and navigation effects.
