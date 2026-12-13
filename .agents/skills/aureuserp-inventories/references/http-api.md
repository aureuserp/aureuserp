# inventories HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::name('admin.api.v1.inventories.')->prefix('admin/api/v1/inventories')->middleware(['auth:sanctum'])->group(function () { Route::softDeletableApiResource('warehouses', WarehouseController::class);`
- `Route::softDeletableApiResource('locations', LocationController::class);`
- `Route::softDeletableApiResource('routes', RouteController::class);`
- `Route::softDeletableApiResource('operation-types', OperationTypeController::class);`
- `Route::softDeletableApiResource('rules', RuleController::class);`
- `Route::apiResource('storage-categories', StorageCategoryController::class);`
- `Route::apiResource('package-types', PackageTypeController::class);`
- `Route::softDeletableApiResource('tags', TagController::class);`
- `Route::softDeletableApiResource('products', ProductController::class);`
- `Route::apiResource('packages', PackageController::class);`
- `Route::apiResource('lots', LotController::class);`
- `Route::apiResource('receipts', ReceiptController::class);`
- `Route::prefix('receipts/{id}')->name('receipts.')->group(function () { Route::post('check-availability', [ReceiptController::class, 'checkAvailability'])->name('check-availability');`
- `Route::post('todo', [ReceiptController::class, 'todo'])->name('todo');`
- `Route::post('validate', [ReceiptController::class, 'validateTransfer'])->name('validate');`
- `Route::post('cancel', [ReceiptController::class, 'cancelTransfer'])->name('cancel');`
- `Route::post('return', [ReceiptController::class, 'returnTransfer'])->name('return');`
- `Route::apiResource('deliveries', DeliveryController::class);`
- `Route::prefix('deliveries/{id}')->name('deliveries.')->group(function () { Route::post('check-availability', [DeliveryController::class, 'checkAvailability'])->name('check-availability');`
- `Route::post('todo', [DeliveryController::class, 'todo'])->name('todo');`
- `Route::post('validate', [DeliveryController::class, 'validateTransfer'])->name('validate');`
- `Route::post('cancel', [DeliveryController::class, 'cancelTransfer'])->name('cancel');`
- `Route::post('return', [DeliveryController::class, 'returnTransfer'])->name('return');`
- `Route::apiResource('internal-transfers', InternalTransferController::class);`
- `Route::prefix('internal-transfers/{id}')->name('internal-transfers.')->group(function () { Route::post('check-availability', [InternalTransferController::class, 'checkAvailability'])->name('check-availability');`
- `Route::post('todo', [InternalTransferController::class, 'todo'])->name('todo');`
- `Route::post('validate', [InternalTransferController::class, 'validateTransfer'])->name('validate');`
- `Route::post('cancel', [InternalTransferController::class, 'cancelTransfer'])->name('cancel');`
- `Route::post('return', [InternalTransferController::class, 'returnTransfer'])->name('return');`
- `Route::apiResource('dropships', DropshipController::class);`
- `Route::prefix('dropships/{id}')->name('dropships.')->group(function () { Route::post('check-availability', [DropshipController::class, 'checkAvailability'])->name('check-availability');`
- `Route::post('todo', [DropshipController::class, 'todo'])->name('todo');`
- `Route::post('validate', [DropshipController::class, 'validateTransfer'])->name('validate');`
- `Route::post('cancel', [DropshipController::class, 'cancelTransfer'])->name('cancel');`
- `Route::post('return', [DropshipController::class, 'returnTransfer'])->name('return');`
- `Route::apiResource('quantities', QuantityController::class);`
- `Route::prefix('quantities/{id}')->name('quantities.')->group(function () { Route::post('apply', [QuantityController::class, 'apply'])->name('apply');`
- `Route::post('clear', [QuantityController::class, 'clear'])->name('clear');`
- `Route::apiResource('scraps', ScrapController::class);`
- `Route::prefix('scraps/{id}')->name('scraps.')->group(function () { Route::post('validate', [ScrapController::class, 'validateScrap'])->name('validate');`
- `Route::apiResource('moves', MoveController::class)->only(['index']);`

## Controllers and endpoint effects

### `Controller`

- File: `src/Http/Controllers/API/V1/Controller.php`
- Public endpoint methods: none detected.

### `DeliveryController`

- File: `src/Http/Controllers/API/V1/DeliveryController.php`
- Public methods:
  - `index()`
  - `store(OperationRequest $request)`
  - `show(string $id)`
  - `update(OperationRequest $request, string $id)`
  - `destroy(string $id)`
  - `checkAvailability(string $id)`
  - `todo(string $id)`
  - `validateTransfer(string $id)`
  - `cancelTransfer(string $id)`
  - `returnTransfer(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `DropshipController`

- File: `src/Http/Controllers/API/V1/DropshipController.php`
- Public methods:
  - `index()`
  - `store(OperationRequest $request)`
  - `show(string $id)`
  - `update(OperationRequest $request, string $id)`
  - `destroy(string $id)`
  - `checkAvailability(string $id)`
  - `todo(string $id)`
  - `validateTransfer(string $id)`
  - `cancelTransfer(string $id)`
  - `returnTransfer(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `InternalTransferController`

- File: `src/Http/Controllers/API/V1/InternalTransferController.php`
- Public methods:
  - `index()`
  - `store(OperationRequest $request)`
  - `show(string $id)`
  - `update(OperationRequest $request, string $id)`
  - `destroy(string $id)`
  - `checkAvailability(string $id)`
  - `todo(string $id)`
  - `validateTransfer(string $id)`
  - `cancelTransfer(string $id)`
  - `returnTransfer(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `LocationController`

- File: `src/Http/Controllers/API/V1/LocationController.php`
- Public methods:
  - `index()`
  - `store(LocationRequest $request)`
  - `show(string $id)`
  - `update(LocationRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `LotController`

- File: `src/Http/Controllers/API/V1/LotController.php`
- Public methods:
  - `index()`
  - `store(LotRequest $request)`
  - `show(string $id)`
  - `update(LotRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `MoveController`

- File: `src/Http/Controllers/API/V1/MoveController.php`
- Public methods:
  - `index()`

### `OperationController`

- File: `src/Http/Controllers/API/V1/OperationController.php`
- Public endpoint methods: none detected.

### `OperationTypeController`

- File: `src/Http/Controllers/API/V1/OperationTypeController.php`
- Public methods:
  - `index()`
  - `store(OperationTypeRequest $request)`
  - `show(string $id)`
  - `update(OperationTypeRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `PackageController`

- File: `src/Http/Controllers/API/V1/PackageController.php`
- Public methods:
  - `index()`
  - `store(PackageRequest $request)`
  - `show(string $id)`
  - `update(PackageRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `PackageTypeController`

- File: `src/Http/Controllers/API/V1/PackageTypeController.php`
- Public methods:
  - `index()`
  - `store(PackageTypeRequest $request)`
  - `show(string $id)`
  - `update(PackageTypeRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `ProductController`

- File: `src/Http/Controllers/API/V1/ProductController.php`
- Public methods:
  - `index()`
  - `store(ProductRequest $request)`
  - `show(string $id)`
  - `update(ProductRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `QuantityController`

- File: `src/Http/Controllers/API/V1/QuantityController.php`
- Public methods:
  - `index()`
  - `store(ProductQuantityRequest $request)`
  - `show(string $id)`
  - `update(ProductQuantityCountRequest $request, string $id)`
  - `apply(string $id)`
  - `clear(string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `delete`
- Action/model targets detected: `ProductQuantity`, `Location`, `Product`, `Warehouse`

### `ReceiptController`

- File: `src/Http/Controllers/API/V1/ReceiptController.php`
- Public methods:
  - `index()`
  - `store(OperationRequest $request)`
  - `show(string $id)`
  - `update(OperationRequest $request, string $id)`
  - `destroy(string $id)`
  - `checkAvailability(string $id)`
  - `todo(string $id)`
  - `validateTransfer(string $id)`
  - `cancelTransfer(string $id)`
  - `returnTransfer(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `RouteController`

- File: `src/Http/Controllers/API/V1/RouteController.php`
- Public methods:
  - `index()`
  - `store(RouteRequest $request)`
  - `show(string $id)`
  - `update(RouteRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `RuleController`

- File: `src/Http/Controllers/API/V1/RuleController.php`
- Public methods:
  - `index()`
  - `store(RuleRequest $request)`
  - `show(string $id)`
  - `update(RuleRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `ScrapController`

- File: `src/Http/Controllers/API/V1/ScrapController.php`
- Public methods:
  - `index()`
  - `store(ScrapRequest $request)`
  - `show(string $id)`
  - `update(ScrapRequest $request, string $id)`
  - `destroy(string $id)`
  - `validateScrap(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`
- Action/model targets detected: `Product`, `Warehouse`, `Location`

### `StorageCategoryController`

- File: `src/Http/Controllers/API/V1/StorageCategoryController.php`
- Public methods:
  - `index()`
  - `store(StorageCategoryRequest $request)`
  - `show(string $id)`
  - `update(StorageCategoryRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `TagController`

- File: `src/Http/Controllers/API/V1/TagController.php`
- Public methods:
  - `index()`
  - `store(TagRequest $request)`
  - `show(string $id)`
  - `update(TagRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `WarehouseController`

- File: `src/Http/Controllers/API/V1/WarehouseController.php`
- Public methods:
  - `index()`
  - `store(WarehouseRequest $request)`
  - `show(string $id)`
  - `update(WarehouseRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

## Form Request writable fields

- `src/Http/Requests/LocationRequest.php`: `name`, `parent_id`, `description`, `type`, `company_id`, `storage_category_id`, `is_scrap`, `is_dock`, `is_replenish`, `cyclic_inventory_frequency`, `barcode`
- `src/Http/Requests/LotRequest.php`: `name`, `product_id`, `reference`, `description`
- `src/Http/Requests/OperationRequest.php`: `partner_id`, `operation_type_id`, `source_location_id`, `destination_location_id`, `user_id`, `move_type`, `scheduled_at`, `origin`, `description`, `moves`, `moves.*.id`, `moves.*.product_id`, `moves.*.product_uom_qty`, `moves.*.uom_id`, `moves.*.final_location_id`, `moves.*.description_picking`, `moves.*.scheduled_at`, `moves.*.deadline`, `moves.*.product_packaging_id`, `moves.*.quantity`, `moves.*.is_picked`, `example`
- `src/Http/Requests/OperationTypeRequest.php`: `name`, `type`, `sequence_code`, `print_label`, `warehouse_id`, `reservation_method`, `auto_show_reception_report`, `company_id`, `return_operation_type_id`, `create_backorder`, `move_type`, `use_create_lots`, `use_existing_lots`, `source_location_id`, `destination_location_id`
- `src/Http/Requests/PackageRequest.php`: `name`, `package_type_id`, `pack_date`, `location_id`
- `src/Http/Requests/PackageTypeRequest.php`: `name`, `length`, `width`, `height`, `base_weight`, `max_weight`, `barcode`, `company_id`
- `src/Http/Requests/ProductQuantityCountRequest.php`: `counted_quantity`
- `src/Http/Requests/ProductQuantityRequest.php`: `location_id`, `product_id`, `storage_category_id`, `lot_id`, `package_id`, `partner_id`, `user_id`, `company_id`, `counted_quantity`, `scheduled_at`
- `src/Http/Requests/ProductRequest.php`: `is_storable`, `tracking`, `use_expiration_date`, `sale_delay`, `expiration_time`, `use_time`, `removal_time`, `alert_time`, `responsible_id`, `routes`, `routes.*`, `example`
- `src/Http/Requests/RouteRequest.php`: `name`, `company_id`, `product_category_selectable`, `product_selectable`, `packaging_selectable`, `warehouse_selectable`, `warehouses`, `warehouses.*`, `example`
- `src/Http/Requests/RuleRequest.php`: `name`, `action`, `operation_type_id`, `source_location_id`, `destination_location_id`, `partner_address_id`, `delay`, `route_id`, `company_id`
- `src/Http/Requests/ScrapRequest.php`: `origin`, `qty`, `product_id`, `uom_id`, `lot_id`, `package_id`, `partner_id`, `source_location_id`, `destination_location_id`, `company_id`, `tags`, `tags.*`, `example`
- `src/Http/Requests/StorageCategoryRequest.php`: `name`, `max_weight`, `allow_new_products`, `company_id`
- `src/Http/Requests/TagRequest.php`: `name`, `color`
- `src/Http/Requests/WarehouseRequest.php`: `name`, `code`, `company_id`, `partner_address_id`, `reception_steps`, `delivery_steps`, `supplier_warehouses`, `supplier_warehouses.*`, `example`

## JSON Resource fields

- `src/Http/Resources/V1/DeliveryResource.php`: serialization is inherited/dynamic
- `src/Http/Resources/V1/DropshipResource.php`: serialization is inherited/dynamic
- `src/Http/Resources/V1/InternalTransferResource.php`: serialization is inherited/dynamic
- `src/Http/Resources/V1/LocationResource.php`: `id`, `name`, `full_name`, `description`, `parent_path`, `barcode`, `type`, `position_x`, `position_y`, `position_z`, `removal_strategy`, `cyclic_inventory_frequency`, `last_inventory_date`, `next_inventory_date`, `is_scrap`, `is_replenish`, `is_dock`, `parent`, `children`, `storage_category`, `warehouse`, `company`, `creator`, `created_at`, `updated_at`, `deleted_at`
- `src/Http/Resources/V1/LotResource.php`: `id`, `name`, `description`, `reference`, `properties`, `expiry_reminded`, `expiration_date`, `use_date`, `removal_date`, `alert_date`, `product`, `uom`, `location`, `company`, `creator`, `created_at`, `updated_at`
- `src/Http/Resources/V1/MoveLineResource.php`: `id`, `lot_name`, `state`, `reference`, `picking_description`, `qty`, `uom_qty`, `is_picked`, `scheduled_at`, `move_id`, `operation_id`, `product_id`, `uom_id`, `package_id`, `result_package_id`, `lot_id`, `partner_id`, `source_location_id`, `destination_location_id`, `company_id`, `creator_id`, `created_at`, `updated_at`, `move`, `operation`, `product`, `uom`, `package`, `result_package`, `lot`, `partner`, `source_location`, `destination_location`, `company`, `creator`
- `src/Http/Resources/V1/MoveResource.php`: `id`, `name`, `state`, `origin`, `procure_method`, `reference`, `description_picking`, `next_serial`, `next_serial_count`, `is_favorite`, `product_qty`, `product_uom_qty`, `quantity`, `is_picked`, `is_scraped`, `is_inventory`, `is_refund`, `deadline`, `reservation_date`, `scheduled_at`, `product_id`, `uom_id`, `source_location_id`, `destination_location_id`, `final_location_id`, `partner_id`, `operation_id`, `rule_id`, `operation_type_id`, `origin_returned_move_id`, `restrict_partner_id`, `warehouse_id`, `product_packaging_id`, `scrap_id`, `company_id`, `creator_id`, `created_at`, `updated_at`, `product`, `uom`, `source_location`, `destination_location`, `final_location`, `partner`, `operation`, `rule`, `operation_type`, `origin_returned_move`, `restrict_partner`, `warehouse`, `product_packaging`, `scrap`, `company`, `creator`
- `src/Http/Resources/V1/OperationResource.php`: `id`, `name`, `origin`, `move_type`, `state`, `is_favorite`, `description`, `has_deadline_issue`, `is_printed`, `is_locked`, `deadline`, `scheduled_at`, `closed_at`, `user`, `owner`, `operation_type`, `source_location`, `destination_location`, `back_order`, `return`, `partner`, `company`, `creator`, `moves`, `move_lines`, `created_at`, `updated_at`
- `src/Http/Resources/V1/OperationTypeResource.php`: `id`, `name`, `type`, `sort`, `sequence_code`, `reservation_method`, `reservation_days_before`, `reservation_days_before_priority`, `product_label_format`, `lot_label_format`, `package_label_to_print`, `barcode`, `create_backorder`, `move_type`, `show_entire_packs`, `use_create_lots`, `use_existing_lots`, `print_label`, `show_operations`, `auto_show_reception_report`, `auto_print_delivery_slip`, `auto_print_return_slip`, `auto_print_product_labels`, `auto_print_lot_labels`, `auto_print_reception_report`, `auto_print_reception_report_labels`, `auto_print_packages`, `auto_print_package_label`, `return_operation_type`, `source_location`, `destination_location`, `warehouse`, `company`, `creator`, `created_at`, `updated_at`, `deleted_at`
- `src/Http/Resources/V1/PackageResource.php`: `id`, `name`, `package_use`, `pack_date`, `package_type`, `location`, `company`, `creator`, `created_at`, `updated_at`
- `src/Http/Resources/V1/PackageTypeResource.php`: `id`, `name`, `sort`, `barcode`, `height`, `width`, `length`, `base_weight`, `max_weight`, `shipper_package_code`, `package_carrier_type`, `company`, `creator`, `created_at`, `updated_at`
- `src/Http/Resources/V1/ProductQuantityResource.php`: `id`, `quantity`, `reserved_quantity`, `counted_quantity`, `difference_quantity`, `inventory_diff_quantity`, `available_quantity`, `inventory_quantity_set`, `scheduled_at`, `incoming_at`, `product`, `location`, `storage_category`, `lot`, `package`, `partner`, `user`, `company`, `creator`, `created_at`, `updated_at`
- `src/Http/Resources/V1/ProductResource.php`: `is_storable`, `tracking`, `use_expiration_date`, `sale_delay`, `expiration_time`, `use_time`, `removal_time`, `alert_time`, `responsible_id`, `responsible`, `routes`
- `src/Http/Resources/V1/ReceiptResource.php`: serialization is inherited/dynamic
- `src/Http/Resources/V1/RouteResource.php`: `id`, `name`, `sort`, `product_selectable`, `product_category_selectable`, `warehouse_selectable`, `packaging_selectable`, `supplied_warehouse`, `supplier_warehouse`, `warehouses`, `company`, `creator`, `rules`, `created_at`, `updated_at`, `deleted_at`
- `src/Http/Resources/V1/RuleResource.php`: `id`, `name`, `sort`, `route_sort`, `delay`, `group_propagation_option`, `action`, `procure_method`, `auto`, `push_domain`, `location_dest_from_rule`, `propagate_cancel`, `propagate_carrier`, `source_location`, `destination_location`, `route`, `operation_type`, `partner_address`, `warehouse`, `propagate_warehouse`, `company`, `creator`, `created_at`, `updated_at`, `deleted_at`
- `src/Http/Resources/V1/ScrapResource.php`: `id`, `name`, `origin`, `state`, `qty`, `should_replenish`, `closed_at`, `product`, `uom`, `lot`, `package`, `partner`, `operation`, `source_location`, `destination_location`, `company`, `creator`, `created_at`, `updated_at`
- `src/Http/Resources/V1/StorageCategoryResource.php`: `id`, `name`, `sort`, `allow_new_products`, `parent_path`, `max_weight`, `company`, `creator`, `locations`, `created_at`, `updated_at`
- `src/Http/Resources/V1/TagResource.php`: `id`, `name`, `color`, `sort`, `creator`, `created_at`, `updated_at`, `deleted_at`
- `src/Http/Resources/V1/WarehouseResource.php`: `id`, `name`, `code`, `sort`, `reception_steps`, `delivery_steps`, `company`, `partner_address`, `creator`, `locations`, `created_at`, `updated_at`, `deleted_at`
