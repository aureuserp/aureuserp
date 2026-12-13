# inventories schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `inventories_category_routes`

- Defined/altered by: `database/migrations/tenant/2025_01_10_095946_create_inventories_category_routes_table.php`

### Column, key, and index definitions

- `$table->foreignId('category_id') ->constrained('products_categories') ->cascadeOnDelete();`
- `$table->foreignId('route_id') ->constrained('inventories_routes') ->cascadeOnDelete();`

### Foreign-key links

- `category_id` -> `products_categories` with `->cascadeOnDelete()`
- `route_id` -> `inventories_routes` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Category.php`

## `inventories_locations`

- Defined/altered by: `database/migrations/tenant/2025_01_06_072224_create_inventories_locations_table.php`, `database/migrations/tenant/2025_08_13_120000_alter_description_column_in_inventories_locations_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('position_x')->nullable()->default(0)->comment('Corridor X');`
- `$table->integer('position_y')->nullable()->default(0)->comment('Shelves Y');`
- `$table->integer('position_z')->nullable()->default(0)->comment('Height Z');`
- `$table->string('type');`
- `$table->string('name');`
- `$table->string('full_name')->nullable();`
- `$table->string('description')->nullable();`
- `$table->string('parent_path')->nullable();`
- `$table->string('barcode')->nullable();`
- `$table->string('removal_strategy')->nullable();`
- `$table->integer('cyclic_inventory_frequency')->nullable()->default(0);`
- `$table->date('last_inventory_date')->nullable();`
- `$table->date('next_inventory_date')->nullable();`
- `$table->boolean('is_scrap')->nullable()->default(0);`
- `$table->boolean('is_replenish')->nullable()->default(0);`
- `$table->boolean('is_dock')->nullable()->default(0);`
- `$table->foreignId('parent_id') ->nullable() ->constrained('inventories_locations') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('storage_category_id') ->nullable() ->constrained('inventories_storage_categories') ->nullOnDelete();`
- `$table->foreignId('warehouse_id') ->nullable() ->constrained('inventories_warehouses') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->unique(['company_id', 'barcode']);`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->text('description')->nullable()->change();`
- `$table->string('description')->nullable()->change();`

### Foreign-key links

- `parent_id` -> `inventories_locations` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `storage_category_id` -> `inventories_storage_categories` with `->nullOnDelete()`
- `warehouse_id` -> `inventories_warehouses` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Http/Requests/LocationRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationTypeRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/PackageRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ProductQuantityRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/RuleRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ScrapRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Location.php`
- `plugins/webkul/inventories/src/Services/CompanyLocationProvisioner.php`

## `inventories_lots`

- Defined/altered by: `database/migrations/tenant/2025_01_14_092601_create_inventories_lots_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->index();`
- `$table->text('description')->nullable();`
- `$table->string('reference')->nullable();`
- `$table->json('properties')->nullable();`
- `$table->boolean('expiry_reminded')->nullable()->default(0);`
- `$table->datetime('expiration_date')->nullable();`
- `$table->datetime('use_date')->nullable();`
- `$table->datetime('removal_date')->nullable();`
- `$table->datetime('alert_date')->nullable();`
- `$table->foreignId('product_id') ->constrained('products_products') ->restrictOnDelete();`
- `$table->foreignId('uom_id') ->nullable() ->constrained('unit_of_measures') ->nullOnDelete();`
- `$table->foreignId('location_id') ->nullable() ->constrained('inventories_locations') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `product_id` -> `products_products` with `->restrictOnDelete()`
- `uom_id` -> `unit_of_measures` with `->nullOnDelete()`
- `location_id` -> `inventories_locations` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Http/Requests/ProductQuantityRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ScrapRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Lot.php`

## `inventories_move_destinations`

- Defined/altered by: `database/migrations/tenant/2025_01_14_133266_create_inventories_move_destinations_table.php`

### Column, key, and index definitions

- `$table->foreignId('origin_move_id') ->constrained('inventories_moves') ->cascadeOnDelete();`
- `$table->foreignId('destination_move_id') ->constrained('inventories_moves') ->cascadeOnDelete();`

### Foreign-key links

- `origin_move_id` -> `inventories_moves` with `->cascadeOnDelete()`
- `destination_move_id` -> `inventories_moves` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Move.php`
- `plugins/webkul/manufacturing/src/Models/Move.php`

## `inventories_move_lines`

- Defined/altered by: `database/migrations/tenant/2025_01_15_095753_create_inventories_move_lines_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('lot_name')->nullable();`
- `$table->string('state')->nullable();`
- `$table->string('reference')->nullable();`
- `$table->string('picking_description')->nullable();`
- `$table->decimal('qty', 15, 4)->nullable()->default(0);`
- `$table->decimal('uom_qty', 15, 4)->nullable()->default(0);`
- `$table->boolean('is_picked')->default(0);`
- `$table->datetime('scheduled_at');`
- `$table->foreignId('move_id') ->nullable() ->constrained('inventories_moves') ->nullOnDelete();`
- `$table->foreignId('operation_id') ->nullable() ->constrained('inventories_operations') ->nullOnDelete();`
- `$table->foreignId('product_id') ->constrained('products_products') ->cascadeOnDelete();`
- `$table->foreignId('uom_id') ->constrained('unit_of_measures') ->restrictOnDelete();`
- `$table->foreignId('package_id') ->nullable() ->constrained('inventories_packages') ->restrictOnDelete();`
- `$table->foreignId('result_package_id') ->nullable() ->constrained('inventories_packages') ->restrictOnDelete();`
- `$table->foreignId('package_level_id') ->nullable() ->constrained('inventories_package_levels') ->nullOnDelete();`
- `$table->foreignId('lot_id') ->nullable() ->constrained('inventories_lots') ->nullOnDelete();`
- `$table->foreignId('partner_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('source_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('destination_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('company_id') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `move_id` -> `inventories_moves` with `->nullOnDelete()`
- `operation_id` -> `inventories_operations` with `->nullOnDelete()`
- `product_id` -> `products_products` with `->cascadeOnDelete()`
- `uom_id` -> `unit_of_measures` with `->restrictOnDelete()`
- `package_id` -> `inventories_packages` with `->restrictOnDelete()`
- `result_package_id` -> `inventories_packages` with `->restrictOnDelete()`
- `package_level_id` -> `inventories_package_levels` with `->nullOnDelete()`
- `lot_id` -> `inventories_lots` with `->nullOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `source_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `destination_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/MoveLine.php`
- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`

## `inventories_moves`

- Defined/altered by: `database/migrations/tenant/2025_01_14_133260_create_inventories_moves_table.php`, `database/migrations/tenant/2025_03_17_111610_add_purchases_columns_to_inventories_moves_table_from_inventories.php`, `database/migrations/tenant/2025_03_19_100337_add_is_refund_column_in_inventories_moves_table.php`, `database/migrations/tenant/2025_04_07_111610_add_sales_columns_to_inventories_moves_table_from_inventories.php`, `database/migrations/tenant/2026_04_08_043248_add_procurement_group_id_inventories_operations_table.php`, `database/migrations/tenant/2026_04_10_094203_add_price_unit_column_in_inventories_moves_table.php`, `database/migrations/tenant/2026_06_22_104603_add_additional_column_in_inventories_moves_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('state')->nullable();`
- `$table->string('origin')->nullable();`
- `$table->string('procure_method')->default(ProcureMethod::MAKE_TO_STOCK);`
- `$table->string('reference')->nullable();`
- `$table->text('description_picking')->nullable();`
- `$table->string('next_serial')->nullable();`
- `$table->integer('next_serial_count')->nullable();`
- `$table->boolean('is_favorite')->default(0);`
- `$table->decimal('product_qty', 15, 4)->nullable()->default(0);`
- `$table->decimal('product_uom_qty', 15, 4)->nullable()->default(0);`
- `$table->decimal('quantity', 15, 4)->nullable()->default(0);`
- `$table->boolean('is_picked')->default(0);`
- `$table->boolean('is_scraped')->default(0);`
- `$table->boolean('is_inventory')->default(0);`
- `$table->date('reservation_date')->nullable();`
- `$table->datetime('scheduled_at');`
- `$table->datetime('deadline')->nullable();`
- `$table->datetime('alert_Date')->nullable();`
- `$table->foreignId('operation_id') ->nullable() ->constrained('inventories_operations') ->nullOnDelete();`
- `$table->foreignId('product_id') ->constrained('products_products') ->restrictOnDelete();`
- `$table->foreignId('uom_id') ->constrained('unit_of_measures') ->restrictOnDelete();`
- `$table->foreignId('source_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('destination_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('final_location_id') ->nullable() ->constrained('inventories_locations') ->nullOnDelete();`
- `$table->foreignId('partner_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('scrap_id') ->nullable() ->constrained('inventories_scraps') ->nullOnDelete();`
- `$table->foreignId('rule_id') ->nullable() ->constrained('inventories_rules') ->nullOnDelete();`
- `$table->foreignId('operation_type_id') ->nullable() ->constrained('inventories_operation_types') ->nullOnDelete();`
- `$table->foreignId('origin_returned_move_id') ->nullable() ->constrained('inventories_moves') ->nullOnDelete();`
- `$table->foreignId('restrict_partner_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('warehouse_id') ->nullable() ->constrained('inventories_warehouses') ->nullOnDelete();`
- `$table->foreignId('package_level_id') ->nullable() ->constrained('inventories_package_levels') ->nullOnDelete();`
- `$table->foreignId('warehouse_order_point_id') // ->constrained('inventories_warehouse_order_points') // ->restrictOnDelete();`
- `$table->foreignId('product_packaging_id') ->nullable() ->constrained('products_packagings') ->nullOnDelete();`
- `$table->foreignId('company_id') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`
- `$table->foreignId('purchase_order_line_id') ->nullable() ->constrained('purchases_order_lines') ->restrictOnDelete();`
- `$table->boolean('is_refund')->default(0);`
- `$table->foreignId('sale_order_line_id') ->nullable() ->constrained('sales_order_lines') ->restrictOnDelete();`
- `$table->foreignId('procurement_group_id') ->nullable() ->constrained('inventories_procurement_groups') ->nullOnDelete();`
- `$table->double('price_unit')->nullable()->default(0);`
- `$table->boolean('additional')->default(0)->after('is_inventory');`

### Foreign-key links

- `operation_id` -> `inventories_operations` with `->nullOnDelete()`
- `product_id` -> `products_products` with `->restrictOnDelete()`
- `uom_id` -> `unit_of_measures` with `->restrictOnDelete()`
- `source_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `destination_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `final_location_id` -> `inventories_locations` with `->nullOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `scrap_id` -> `inventories_scraps` with `->nullOnDelete()`
- `rule_id` -> `inventories_rules` with `->nullOnDelete()`
- `operation_type_id` -> `inventories_operation_types` with `->nullOnDelete()`
- `origin_returned_move_id` -> `inventories_moves` with `->nullOnDelete()`
- `restrict_partner_id` -> `partners_partners` with `->nullOnDelete()`
- `warehouse_id` -> `inventories_warehouses` with `->nullOnDelete()`
- `package_level_id` -> `inventories_package_levels` with `->nullOnDelete()`
- `warehouse_order_point_id` -> `inventories_warehouse_order_points` with `// ->restrictOnDelete()`
- `product_packaging_id` -> `products_packagings` with `->nullOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `purchase_order_line_id` -> `purchases_order_lines` with `->restrictOnDelete()`
- `sale_order_line_id` -> `sales_order_lines` with `->restrictOnDelete()`
- `procurement_group_id` -> `inventories_procurement_groups` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Filament/Clusters/Operations/Resources/OperationResource/Pages/ManageMoves.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Move.php`
- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `inventories_operation_types`

- Defined/altered by: `database/migrations/tenant/2025_01_06_072349_create_inventories_operation_types_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('type');`
- `$table->integer('sort')->nullable();`
- `$table->string('sequence_code');`
- `$table->string('reservation_method')->default(ReservationMethod::AT_CONFIRM);`
- `$table->integer('reservation_days_before')->nullable()->default(0);`
- `$table->integer('reservation_days_before_priority')->nullable()->default(0);`
- `$table->string('product_label_format')->nullable();`
- `$table->string('lot_label_format')->nullable();`
- `$table->string('package_label_to_print')->nullable();`
- `$table->string('barcode')->nullable();`
- `$table->string('create_backorder')->default(CreateBackorder::ASK);`
- `$table->string('move_type')->nullable()->default(MoveType::DIRECT);`
- `$table->boolean('show_entire_packs')->nullable()->default(0);`
- `$table->boolean('use_create_lots')->nullable()->default(0);`
- `$table->boolean('use_existing_lots')->nullable()->default(0);`
- `$table->boolean('print_label')->nullable()->default(0);`
- `$table->boolean('show_operations')->nullable()->default(0);`
- `$table->boolean('auto_show_reception_report')->nullable()->default(0);`
- `$table->boolean('auto_print_delivery_slip')->nullable()->default(0);`
- `$table->boolean('auto_print_return_slip')->nullable()->default(0);`
- `$table->boolean('auto_print_product_labels')->nullable()->default(0);`
- `$table->boolean('auto_print_lot_labels')->nullable()->default(0);`
- `$table->boolean('auto_print_reception_report')->nullable()->default(0);`
- `$table->boolean('auto_print_reception_report_labels')->nullable()->default(0);`
- `$table->boolean('auto_print_packages')->nullable()->default(0);`
- `$table->boolean('auto_print_package_label')->nullable()->default(0);`
- `$table->foreignId('return_operation_type_id') ->nullable() ->constrained('inventories_operation_types') ->nullOnDelete();`
- `$table->foreignId('source_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('destination_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('warehouse_id') ->nullable() ->constrained('inventories_warehouses') ->cascadeOnDelete();`
- `$table->foreignId('company_id') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `return_operation_type_id` -> `inventories_operation_types` with `->nullOnDelete()`
- `source_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `destination_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `warehouse_id` -> `inventories_warehouses` with `->cascadeOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/barcode/src/Livewire/Dashboard.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationTypeRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/RuleRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/OperationType.php`

## `inventories_operations`

- Defined/altered by: `database/migrations/tenant/2025_01_14_133233_create_inventories_operations_table.php`, `database/migrations/tenant/2025_04_07_111609_add_sales_columns_to_inventories_operations_table_from_inventories.php`, `database/migrations/tenant/2026_04_08_043311_add_procurement_group_id_inventories_moves_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->nullable();`
- `$table->text('description')->nullable();`
- `$table->string('origin')->nullable();`
- `$table->string('move_type')->default(MoveType::DIRECT);`
- `$table->string('state')->nullable();`
- `$table->boolean('is_favorite')->default(0);`
- `$table->boolean('has_deadline_issue')->default(0);`
- `$table->boolean('is_printed')->default(0);`
- `$table->boolean('is_locked')->default(0);`
- `$table->datetime('deadline')->nullable();`
- `$table->datetime('scheduled_at')->nullable();`
- `$table->datetime('closed_at')->nullable();`
- `$table->foreignId('user_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('owner_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('operation_type_id') ->constrained('inventories_operation_types') ->restrictOnDelete();`
- `$table->foreignId('source_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('destination_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('back_order_id') ->nullable() ->constrained('inventories_operations') ->nullOnDelete();`
- `$table->foreignId('return_id') ->nullable() ->constrained('inventories_operations') ->nullOnDelete();`
- `$table->foreignId('partner_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`
- `$table->foreignId('sale_order_id') ->nullable() ->constrained('sales_orders') ->restrictOnDelete();`
- `$table->foreignId('procurement_group_id') ->nullable() ->constrained('inventories_procurement_groups') ->nullOnDelete();`

### Foreign-key links

- `user_id` -> `users` with `->nullOnDelete()`
- `owner_id` -> `users` with `->nullOnDelete()`
- `operation_type_id` -> `inventories_operation_types` with `->restrictOnDelete()`
- `source_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `destination_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `back_order_id` -> `inventories_operations` with `->nullOnDelete()`
- `return_id` -> `inventories_operations` with `->nullOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `sale_order_id` -> `sales_orders` with `->restrictOnDelete()`
- `procurement_group_id` -> `inventories_procurement_groups` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/barcode/src/Livewire/Dashboard.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Operation.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `inventories_order_points`

- Defined/altered by: `database/migrations/tenant/2025_03_13_074205_create_inventories_order_points_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('trigger');`
- `$table->date('snoozed_until')->nullable();`
- `$table->decimal('product_min_qty', 15, 4)->default(0);`
- `$table->decimal('product_max_qty', 15, 4)->default(0);`
- `$table->decimal('qty_multiple', 15, 4)->default(0);`
- `$table->decimal('qty_to_order_manual', 15, 4)->nullable()->default(0);`
- `$table->foreignId('product_id') ->constrained('products_products') ->cascadeOnDelete();`
- `$table->foreignId('product_category_id') ->nullable() ->constrained('products_categories') ->nullOnDelete();`
- `$table->foreignId('warehouse_id') ->constrained('inventories_warehouses') ->cascadeOnDelete();`
- `$table->foreignId('location_id') ->constrained('inventories_locations') ->cascadeOnDelete();`
- `$table->foreignId('route_id') ->nullable() ->constrained('inventories_routes') ->nullOnDelete();`
- `$table->foreignId('company_id') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `product_id` -> `products_products` with `->cascadeOnDelete()`
- `product_category_id` -> `products_categories` with `->nullOnDelete()`
- `warehouse_id` -> `inventories_warehouses` with `->cascadeOnDelete()`
- `location_id` -> `inventories_locations` with `->cascadeOnDelete()`
- `route_id` -> `inventories_routes` with `->nullOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/OrderPoint.php`

## `inventories_package_destinations`

- Defined/altered by: `database/migrations/tenant/2025_01_14_133246_create_inventories_package_destinations_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('operation_id') ->nullable() ->constrained('inventories_operations') ->nullOnDelete();`
- `$table->foreignId('destination_location_id') ->nullable() ->constrained('inventories_locations') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `operation_id` -> `inventories_operations` with `->nullOnDelete()`
- `destination_location_id` -> `inventories_locations` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/PackageDestination.php`

## `inventories_package_levels`

- Defined/altered by: `database/migrations/tenant/2025_01_14_133245_create_inventories_package_levels_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('package_id') ->constrained('inventories_packages') ->restrictOnDelete();`
- `$table->foreignId('operation_id') ->nullable() ->constrained('inventories_operations') ->nullOnDelete();`
- `$table->foreignId('destination_location_id') ->nullable() ->constrained('inventories_locations') ->nullOnDelete();`
- `$table->foreignId('company_id') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `package_id` -> `inventories_packages` with `->restrictOnDelete()`
- `operation_id` -> `inventories_operations` with `->nullOnDelete()`
- `destination_location_id` -> `inventories_locations` with `->nullOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/PackageLevel.php`

## `inventories_package_types`

- Defined/altered by: `database/migrations/tenant/2025_01_07_145741_create_inventories_package_types_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable();`
- `$table->string('name');`
- `$table->string('barcode')->nullable()->unique();`
- `$table->decimal('height', 15, 4)->nullable()->default(0);`
- `$table->decimal('width', 15, 4)->nullable()->default(0);`
- `$table->decimal('length', 15, 4)->nullable()->default(0);`
- `$table->decimal('base_weight', 15, 4)->nullable()->default(0);`
- `$table->decimal('max_weight', 15, 4)->nullable()->default(0);`
- `$table->string('shipper_package_code')->nullable();`
- `$table->string('package_carrier_type')->nullable();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Http/Requests/PackageRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/PackageType.php`

## `inventories_packages`

- Defined/altered by: `database/migrations/tenant/2025_01_07_145741_create_inventories_packages_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('package_use')->default(PackageUse::DISPOSABLE);`
- `$table->date('pack_date')->nullable();`
- `$table->foreignId('package_type_id') ->nullable() ->constrained('inventories_package_types') ->nullOnDelete();`
- `$table->foreignId('location_id') ->nullable() ->constrained('inventories_locations') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `package_type_id` -> `inventories_package_types` with `->nullOnDelete()`
- `location_id` -> `inventories_locations` with `->nullOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Http/Requests/ProductQuantityRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ScrapRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Package.php`

## `inventories_procurement_groups`

- Defined/altered by: `database/migrations/tenant/2026_04_08_042911_create_procurement_groups_table.php`, `database/migrations/tenant/2026_04_08_043511_add_sale_order_id_column_in_inventories_procurement_groups_table_from_inventories.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->nullable();`
- `$table->string('move_type')->nullable();`
- `$table->foreignId('partner_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`
- `$table->foreignId('sale_order_id') ->nullable() ->constrained('sales_orders') ->restrictOnDelete();`

### Foreign-key links

- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `sale_order_id` -> `sales_orders` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/ProcurementGroup.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `inventories_product_quantities`

- Defined/altered by: `database/migrations/tenant/2025_01_14_113233_create_inventories_product_quantities_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->decimal('quantity', 15, 4)->nullable()->default(0);`
- `$table->decimal('reserved_quantity', 15, 4)->default(0);`
- `$table->decimal('counted_quantity', 15, 4)->nullable()->default(0);`
- `$table->decimal('difference_quantity', 15, 4)->nullable()->default(0);`
- `$table->decimal('inventory_diff_quantity', 15, 4)->nullable()->default(0);`
- `$table->boolean('inventory_quantity_set')->default(0);`
- `$table->date('scheduled_at')->nullable();`
- `$table->datetime('incoming_at');`
- `$table->foreignId('product_id') ->constrained('products_products') ->restrictOnDelete();`
- `$table->foreignId('location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('storage_category_id') ->nullable() ->constrained('inventories_storage_categories') ->nullOnDelete();`
- `$table->foreignId('lot_id') ->nullable() ->constrained('inventories_lots') ->restrictOnDelete();`
- `$table->foreignId('package_id') ->nullable() ->constrained('inventories_packages') ->restrictOnDelete();`
- `$table->foreignId('partner_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('user_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `product_id` -> `products_products` with `->restrictOnDelete()`
- `location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `storage_category_id` -> `inventories_storage_categories` with `->nullOnDelete()`
- `lot_id` -> `inventories_lots` with `->restrictOnDelete()`
- `package_id` -> `inventories_packages` with `->restrictOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `user_id` -> `users` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/ProductQuantity.php`
- `plugins/webkul/restaurant-pos/src/Actions/ProcessInventoryConsumption.php`

## `inventories_product_quantity_relocations`

- Defined/altered by: `database/migrations/tenant/2025_01_14_113235_create_inventories_product_quantity_relocations_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->text('description')->nullable();`
- `$table->foreignId('destination_location_id') ->nullable() ->constrained('inventories_locations', 'id', 'dest_loc_fk') ->nullOnDelete();`
- `$table->foreignId('destination_package_id') ->constrained('inventories_packages', 'id', 'dest_pkg_fk') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users', 'id', 'creator_fk') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/ProductQuantityRelocation.php`

## `inventories_product_routes`

- Defined/altered by: `database/migrations/tenant/2025_01_10_095946_create_inventories_product_routes_table.php`

### Column, key, and index definitions

- `$table->foreignId('product_id') ->constrained('products_products') ->cascadeOnDelete();`
- `$table->foreignId('route_id') ->constrained('inventories_routes') ->cascadeOnDelete();`

### Foreign-key links

- `product_id` -> `products_products` with `->cascadeOnDelete()`
- `route_id` -> `inventories_routes` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Product.php`

## `inventories_putaway_rule_package_types`

- Defined/altered by: `database/migrations/tenant/2026_05_15_103923_create_inventories_putaway_rule_package_types_table.php`

### Column, key, and index definitions

- `$table->foreignId('putaway_rule_id') ->constrained('inventories_putaway_rules') ->cascadeOnDelete();`
- `$table->foreignId('package_type_id') ->constrained('inventories_package_types') ->cascadeOnDelete();`

### Foreign-key links

- `putaway_rule_id` -> `inventories_putaway_rules` with `->cascadeOnDelete()`
- `package_type_id` -> `inventories_package_types` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/PutawayRule.php`

## `inventories_putaway_rules`

- Defined/altered by: `database/migrations/tenant/2026_05_14_092628_inventories_create_putaway_rules_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('sub_location')->nullable();`
- `$table->integer('sort')->nullable();`
- `$table->foreignId('product_id') ->nullable() ->constrained('products_products') ->cascadeOnDelete();`
- `$table->foreignId('category_id') ->nullable() ->constrained('products_categories') ->cascadeOnDelete();`
- `$table->foreignId('storage_category_id') ->nullable() ->constrained('inventories_storage_categories') ->cascadeOnDelete();`
- `$table->foreignId('in_location_id') ->constrained('inventories_locations') ->cascadeOnDelete();`
- `$table->foreignId('out_location_id') ->constrained('inventories_locations') ->cascadeOnDelete();`
- `$table->foreignId('company_id') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `product_id` -> `products_products` with `->cascadeOnDelete()`
- `category_id` -> `products_categories` with `->cascadeOnDelete()`
- `storage_category_id` -> `inventories_storage_categories` with `->cascadeOnDelete()`
- `in_location_id` -> `inventories_locations` with `->cascadeOnDelete()`
- `out_location_id` -> `inventories_locations` with `->cascadeOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Models/PutawayRule.php`

## `inventories_route_moves`

- Defined/altered by: `database/migrations/tenant/2026_04_16_074549_create_inventories_route_moves_table.php`

### Column, key, and index definitions

- `$table->foreignId('route_id') ->constrained('inventories_routes') ->cascadeOnDelete();`
- `$table->foreignId('move_id') ->constrained('inventories_moves') ->cascadeOnDelete();`

### Foreign-key links

- `route_id` -> `inventories_routes` with `->cascadeOnDelete()`
- `move_id` -> `inventories_moves` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Move.php`

## `inventories_route_packagings`

- Defined/altered by: `database/migrations/tenant/2025_01_13_061029_create_inventories_route_packagings_table.php`

### Column, key, and index definitions

- `$table->foreignId('route_id') ->constrained('inventories_routes') ->cascadeOnDelete();`
- `$table->foreignId('packaging_id') ->constrained('products_packagings') ->cascadeOnDelete();`

### Foreign-key links

- `route_id` -> `inventories_routes` with `->cascadeOnDelete()`
- `packaging_id` -> `products_packagings` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Packaging.php`
- `plugins/webkul/inventories/src/Models/Route.php`

## `inventories_route_warehouses`

- Defined/altered by: `database/migrations/tenant/2025_01_06_143103_create_inventories_route_warehouses_table.php`

### Column, key, and index definitions

- `$table->foreignId('warehouse_id') ->constrained('inventories_warehouses') ->cascadeOnDelete();`
- `$table->foreignId('route_id') ->constrained('inventories_routes') ->cascadeOnDelete();`

### Foreign-key links

- `warehouse_id` -> `inventories_warehouses` with `->cascadeOnDelete()`
- `route_id` -> `inventories_routes` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Route.php`
- `plugins/webkul/inventories/src/Models/Warehouse.php`

## `inventories_routes`

- Defined/altered by: `database/migrations/tenant/2025_01_06_072353_create_inventories_routes_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable();`
- `$table->string('name');`
- `$table->boolean('product_selectable')->nullable()->default(0);`
- `$table->boolean('product_category_selectable')->nullable()->default(0);`
- `$table->boolean('warehouse_selectable')->nullable()->default(0);`
- `$table->boolean('packaging_selectable')->nullable()->default(0);`
- `$table->foreignId('supplied_warehouse_id') ->nullable() ->constrained('inventories_warehouses') ->nullOnDelete();`
- `$table->foreignId('supplier_warehouse_id') ->nullable() ->constrained('inventories_warehouses') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `supplied_warehouse_id` -> `inventories_warehouses` with `->nullOnDelete()`
- `supplier_warehouse_id` -> `inventories_warehouses` with `->nullOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Http/Requests/ProductRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/RuleRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Route.php`

## `inventories_rules`

- Defined/altered by: `database/migrations/tenant/2025_01_06_072356_create_inventories_rules_table.php`, `database/migrations/tenant/2026_04_09_113843_add_procurement_group_id_column_in_inventories_rules_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable();`
- `$table->string('name');`
- `$table->integer('route_sort')->nullable()->default(0);`
- `$table->integer('delay')->nullable()->default(0);`
- `$table->string('group_propagation_option')->nullable();`
- `$table->string('action')->index();`
- `$table->string('procure_method')->default(ProcureMethod::MAKE_TO_STOCK);`
- `$table->string('auto')->default(RuleAuto::MANUAL);`
- `$table->string('push_domain')->nullable();`
- `$table->boolean('location_dest_from_rule')->nullable()->default(0);`
- `$table->boolean('propagate_cancel')->nullable()->default(0);`
- `$table->boolean('propagate_carrier')->nullable()->default(0);`
- `$table->foreignId('source_location_id') ->nullable() ->constrained('inventories_locations') ->nullOnDelete();`
- `$table->foreignId('destination_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('route_id') ->constrained('inventories_routes') ->cascadeOnDelete();`
- `$table->foreignId('operation_type_id') ->nullable() ->constrained('inventories_operation_types') ->nullOnDelete();`
- `$table->foreignId('partner_address_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('warehouse_id') ->nullable() ->constrained('inventories_warehouses') ->nullOnDelete();`
- `$table->foreignId('propagate_warehouse_id') ->nullable() ->constrained('inventories_warehouses') ->nullOnDelete();`
- `$table->foreignId('company_id') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->foreignId('procurement_group_id') ->nullable() ->constrained('inventories_procurement_groups') ->nullOnDelete();`

### Foreign-key links

- `source_location_id` -> `inventories_locations` with `->nullOnDelete()`
- `destination_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `route_id` -> `inventories_routes` with `->cascadeOnDelete()`
- `operation_type_id` -> `inventories_operation_types` with `->nullOnDelete()`
- `partner_address_id` -> `partners_partners` with `->nullOnDelete()`
- `warehouse_id` -> `inventories_warehouses` with `->nullOnDelete()`
- `propagate_warehouse_id` -> `inventories_warehouses` with `->nullOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `procurement_group_id` -> `inventories_procurement_groups` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Rule.php`

## `inventories_scrap_tags`

- Defined/altered by: `database/migrations/tenant/2025_01_14_133255_create_inventories_scrap_tags_table.php`

### Column, key, and index definitions

- `$table->foreignId('tag_id') ->constrained('inventories_tags') ->cascadeOnDelete();`
- `$table->foreignId('scrap_id') ->constrained('inventories_scraps') ->cascadeOnDelete();`

### Foreign-key links

- `tag_id` -> `inventories_tags` with `->cascadeOnDelete()`
- `scrap_id` -> `inventories_scraps` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Scrap.php`

## `inventories_scraps`

- Defined/altered by: `database/migrations/tenant/2025_01_14_133250_create_inventories_scraps_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('origin')->nullable();`
- `$table->string('state')->nullable();`
- `$table->decimal('qty', 15, 4)->default(0);`
- `$table->boolean('should_replenish')->default(0);`
- `$table->date('closed_at')->nullable();`
- `$table->foreignId('product_id') ->constrained('products_products') ->restrictOnDelete();`
- `$table->foreignId('uom_id') ->constrained('unit_of_measures') ->restrictOnDelete();`
- `$table->foreignId('lot_id') ->nullable() ->constrained('inventories_lots') ->nullOnDelete();`
- `$table->foreignId('package_id') ->nullable() ->constrained('inventories_packages') ->nullOnDelete();`
- `$table->foreignId('partner_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('operation_id') ->nullable() ->constrained('inventories_operations') ->nullOnDelete();`
- `$table->foreignId('source_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('destination_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('company_id') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `product_id` -> `products_products` with `->restrictOnDelete()`
- `uom_id` -> `unit_of_measures` with `->restrictOnDelete()`
- `lot_id` -> `inventories_lots` with `->nullOnDelete()`
- `package_id` -> `inventories_packages` with `->nullOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `operation_id` -> `inventories_operations` with `->nullOnDelete()`
- `source_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `destination_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Scrap.php`

## `inventories_storage_categories`

- Defined/altered by: `database/migrations/tenant/2025_01_06_072135_create_inventories_storage_categories_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->integer('sort')->nullable();`
- `$table->string('allow_new_products');`
- `$table->decimal('max_weight', 12, 4)->default(0);`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Http/Requests/LocationRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ProductQuantityRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/StorageCategory.php`

## `inventories_storage_category_capacities`

- Defined/altered by: `database/migrations/tenant/2025_01_10_111734_create_inventories_storage_category_capacities_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->decimal('qty', 15, 4)->default(0);`
- `$table->foreignId('product_id') ->nullable() ->constrained('products_products') ->cascadeOnDelete();`
- `$table->unsignedBigInteger('storage_category_id');`
- `$table->foreign('storage_category_id', 'fk_storage_category') ->references('id') ->on('inventories_storage_categories') ->cascadeOnDelete();`
- `$table->unsignedBigInteger('package_type_id')->nullable();`
- `$table->foreign('package_type_id', 'fk_package_type') ->references('id') ->on('inventories_package_types') ->cascadeOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->unique(['product_id', 'storage_category_id'], 'unique_product_storage_category');`
- `$table->unique(['package_type_id', 'storage_category_id'], 'unique_package_type_storage_category');`
- `$table->timestamps();`

### Foreign-key links

- `product_id` -> `products_products` with `->cascadeOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/OperationType.php`
- `plugins/webkul/inventories/src/Models/Product.php`
- `plugins/webkul/inventories/src/Models/StorageCategoryCapacity.php`

## `inventories_tags`

- Defined/altered by: `database/migrations/tenant/2025_01_06_072032_create_inventories_tags_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->unique();`
- `$table->string('color')->nullable();`
- `$table->integer('sort')->nullable();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Filament/Clusters/Operations/Resources/ScrapResource/Schemas/ScrapForm.php`
- `plugins/webkul/inventories/src/Http/Requests/ScrapRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/TagRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Tag.php`

## `inventories_warehouse_resupplies`

- Defined/altered by: `database/migrations/tenant/2025_01_07_095737_create_inventories_warehouse_resupplies_table.php`

### Column, key, and index definitions

- `$table->foreignId('supplied_warehouse_id') ->constrained('inventories_warehouses') ->cascadeOnDelete();`
- `$table->foreignId('supplier_warehouse_id') ->constrained('inventories_warehouses') ->cascadeOnDelete();`

### Foreign-key links

- `supplied_warehouse_id` -> `inventories_warehouses` with `->cascadeOnDelete()`
- `supplier_warehouse_id` -> `inventories_warehouses` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Warehouse.php`
- `plugins/webkul/manufacturing/src/Models/Warehouse.php`

## `inventories_warehouses`

- Defined/altered by: `database/migrations/tenant/2025_01_06_072130_create_inventories_warehouses_table.php`, `database/migrations/tenant/2025_01_07_083342_add_relationship_to_inventories_warehouses_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->index();`
- `$table->string('code')->nullable();`
- `$table->integer('sort')->nullable();`
- `$table->string('reception_steps');`
- `$table->string('delivery_steps');`
- `$table->foreignId('company_id') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('partner_address_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->unique(['company_id', 'name']);`
- `$table->unique(['company_id', 'code']);`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->foreignId('view_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('lot_stock_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('input_stock_location_id') ->nullable() ->constrained('inventories_locations') ->nullOnDelete();`
- `$table->foreignId('qc_stock_location_id') ->nullable() ->constrained('inventories_locations') ->nullOnDelete();`
- `$table->foreignId('output_stock_location_id') ->nullable() ->constrained('inventories_locations') ->nullOnDelete();`
- `$table->foreignId('pack_stock_location_id') ->nullable() ->constrained('inventories_locations') ->nullOnDelete();`
- `$table->foreignId('mto_pull_id') ->nullable() ->constrained('inventories_rules') ->nullOnDelete();`
- `$table->foreignId('buy_pull_id') ->nullable() ->constrained('inventories_rules') ->nullOnDelete();`
- `$table->foreignId('pick_type_id') ->nullable() ->constrained('inventories_operation_types') ->nullOnDelete();`
- `$table->foreignId('pack_type_id') ->nullable() ->constrained('inventories_operation_types') ->nullOnDelete();`
- `$table->foreignId('out_type_id') ->nullable() ->constrained('inventories_operation_types') ->nullOnDelete();`
- `$table->foreignId('in_type_id') ->nullable() ->constrained('inventories_operation_types') ->nullOnDelete();`
- `$table->foreignId('internal_type_id') ->nullable() ->constrained('inventories_operation_types') ->nullOnDelete();`
- `$table->foreignId('qc_type_id') ->nullable() ->constrained('inventories_operation_types') ->nullOnDelete();`
- `$table->foreignId('store_type_id') ->nullable() ->constrained('inventories_operation_types') ->nullOnDelete();`
- `$table->foreignId('xdock_type_id') ->nullable() ->constrained('inventories_operation_types') ->nullOnDelete();`
- `$table->foreignId('crossdock_route_id') ->nullable() ->constrained('inventories_routes') ->restrictOnDelete();`
- `$table->foreignId('reception_route_id') ->nullable() ->constrained('inventories_routes') ->restrictOnDelete();`
- `$table->foreignId('delivery_route_id') ->nullable() ->constrained('inventories_routes') ->restrictOnDelete();`

### Foreign-key links

- `company_id` -> `companies` with `->restrictOnDelete()`
- `partner_address_id` -> `partners_partners` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`
- `view_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `lot_stock_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `input_stock_location_id` -> `inventories_locations` with `->nullOnDelete()`
- `qc_stock_location_id` -> `inventories_locations` with `->nullOnDelete()`
- `output_stock_location_id` -> `inventories_locations` with `->nullOnDelete()`
- `pack_stock_location_id` -> `inventories_locations` with `->nullOnDelete()`
- `mto_pull_id` -> `inventories_rules` with `->nullOnDelete()`
- `buy_pull_id` -> `inventories_rules` with `->nullOnDelete()`
- `pick_type_id` -> `inventories_operation_types` with `->nullOnDelete()`
- `pack_type_id` -> `inventories_operation_types` with `->nullOnDelete()`
- `out_type_id` -> `inventories_operation_types` with `->nullOnDelete()`
- `in_type_id` -> `inventories_operation_types` with `->nullOnDelete()`
- `internal_type_id` -> `inventories_operation_types` with `->nullOnDelete()`
- `qc_type_id` -> `inventories_operation_types` with `->nullOnDelete()`
- `store_type_id` -> `inventories_operation_types` with `->nullOnDelete()`
- `xdock_type_id` -> `inventories_operation_types` with `->nullOnDelete()`
- `crossdock_route_id` -> `inventories_routes` with `->restrictOnDelete()`
- `reception_route_id` -> `inventories_routes` with `->restrictOnDelete()`
- `delivery_route_id` -> `inventories_routes` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Http/Requests/OperationTypeRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/RouteRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/WarehouseRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Warehouse.php`
- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/sales/src/Filament/Clusters/Orders/Resources/QuotationResource/Schemas/QuotationForm.php`

## `products_packagings`

- Defined/altered by: `database/migrations/tenant/2025_01_10_102716_add_package_type_id_column_in_products_packagings_table.php`

### Column, key, and index definitions

- `$table->foreignId('package_type_id') ->nullable() ->constrained('inventories_package_types') ->nullOnDelete();`

### Foreign-key links

- `package_type_id` -> `inventories_package_types` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Http/Requests/OperationRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/products/src/Models/Packaging.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseOrderRequest.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`

## `products_products`

- Defined/altered by: `database/migrations/tenant/2025_01_10_091035_alter_products_products_table.php`

### Column, key, and index definitions

- `$table->integer('sale_delay')->nullable();`
- `$table->string('tracking')->nullable()->default(ProductTracking::QTY);`
- `$table->text('description_picking')->nullable();`
- `$table->text('description_pickingout')->nullable();`
- `$table->text('description_pickingin')->nullable();`
- `$table->boolean('is_storable')->nullable()->default(0);`
- `$table->integer('expiration_time')->nullable()->default(0);`
- `$table->integer('use_time')->nullable()->default(0);`
- `$table->integer('removal_time')->nullable()->default(0);`
- `$table->integer('alert_time')->nullable()->default(0);`
- `$table->boolean('use_expiration_date')->nullable()->default(0);`
- `$table->foreignId('responsible_id') ->nullable() ->constrained('users') ->nullOnDelete();`

### Foreign-key links

- `responsible_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/accounts/src/AccountServiceProvider.php`
- `plugins/webkul/accounts/src/Http/Requests/InvoiceRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/LotRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ProductQuantityRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/ScrapRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/products/src/Http/Requests/PackagingRequest.php`
- `plugins/webkul/products/src/Models/Product.php`
- `plugins/webkul/products/src/ProductServiceProvider.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseAgreementRequest.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseOrderRequest.php`
- `plugins/webkul/purchases/src/Http/Requests/VendorPriceListRequest.php`
- `plugins/webkul/restaurant-kds/src/Actions/SaveStation.php`
- `plugins/webkul/restaurant-kds/src/Http/Requests/SaveStationRequest.php`
- `plugins/webkul/restaurant-pos/src/Http/Requests/SaveMenuRequest.php`
- `plugins/webkul/restaurant-pos/src/Http/Requests/SaveModifierGroupRequest.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`

## `purchases_order_line_moves`

- Defined/altered by: `database/migrations/tenant/2026_04_22_115707_create_purchases_order_line_moves_table_from_inventories.php`

### Column, key, and index definitions

- `$table->foreignId('purchase_order_line_id') ->constrained('purchases_order_lines') ->cascadeOnDelete();`
- `$table->foreignId('inventory_move_id') ->constrained('inventories_moves') ->cascadeOnDelete();`

### Foreign-key links

- `purchase_order_line_id` -> `purchases_order_lines` with `->cascadeOnDelete()`
- `inventory_move_id` -> `inventories_moves` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Move.php`
- `plugins/webkul/purchases/src/Models/OrderLine.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`

## `purchases_order_lines`

- Defined/altered by: `database/migrations/tenant/2025_03_17_101814_add_inventories_columns_to_purchases_order_lines_table_from_inventories.php`, `database/migrations/tenant/2026_04_23_043412_add_procurement_group_id_column_in_purchases_order_lines_table_from_inventories.php`

### Column, key, and index definitions

- `$table->foreignId('final_location_id') ->nullable() ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('order_point_id') ->nullable() ->constrained('inventories_order_points') ->restrictOnDelete();`
- `$table->foreignId('procurement_group_id') ->nullable() ->constrained('inventories_procurement_groups') ->nullOnDelete();`

### Foreign-key links

- `final_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `order_point_id` -> `inventories_order_points` with `->restrictOnDelete()`
- `procurement_group_id` -> `inventories_procurement_groups` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/purchases/src/Http/Requests/PurchaseOrderRequest.php`
- `plugins/webkul/purchases/src/Models/OrderLine.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`

## `purchases_order_operations`

- Defined/altered by: `database/migrations/tenant/2025_03_17_115707_create_purchases_order_operations_table_from_inventories.php`

### Column, key, and index definitions

- `$table->foreignId('purchase_order_id') ->constrained('purchases_orders') ->cascadeOnDelete();`
- `$table->foreignId('inventory_operation_id') ->constrained('inventories_operations') ->cascadeOnDelete();`

### Foreign-key links

- `purchase_order_id` -> `purchases_orders` with `->cascadeOnDelete()`
- `inventory_operation_id` -> `inventories_operations` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Operation.php`
- `plugins/webkul/purchases/src/Models/Order.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`

## `purchases_orders`

- Defined/altered by: `database/migrations/tenant/2025_03_17_101755_add_inventories_columns_to_purchases_orders_table_from_inventories.php`, `database/migrations/tenant/2026_04_23_043411_add_procurement_group_id_column_in_purchases_orders_table_from_inventories.php`

### Column, key, and index definitions

- `$table->foreignId('operation_type_id') ->nullable() ->constrained('inventories_operation_types') ->restrictOnDelete();`
- `$table->foreignId('procurement_group_id') ->nullable() ->constrained('inventories_procurement_groups') ->nullOnDelete();`

### Foreign-key links

- `operation_type_id` -> `inventories_operation_types` with `->restrictOnDelete()`
- `procurement_group_id` -> `inventories_procurement_groups` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/purchases/src/Models/Order.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`

## `sales_order_lines`

- Defined/altered by: `database/migrations/tenant/2025_04_09_101814_add_inventories_columns_to_sales_order_lines_table_from_inventories.php`

### Column, key, and index definitions

- `$table->foreignId('warehouse_id') ->nullable() ->constrained('inventories_warehouses') ->nullOnDelete();`
- `$table->foreignId('route_id') ->nullable() ->constrained('inventories_routes') ->restrictOnDelete();`

### Foreign-key links

- `warehouse_id` -> `inventories_warehouses` with `->nullOnDelete()`
- `route_id` -> `inventories_routes` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/sales/src/Http/Requests/OrderRequest.php`
- `plugins/webkul/sales/src/Models/OrderLine.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `sales_orders`

- Defined/altered by: `database/migrations/tenant/2025_04_09_101755_add_inventories_columns_to_sales_orders_table_from_inventories.php`, `database/migrations/tenant/2026_04_08_043411_add_procurement_group_id_column_in_sales_orders_table_from_inventories.php`

### Column, key, and index definitions

- `$table->foreignId('warehouse_id') ->nullable() ->constrained('inventories_warehouses') ->nullOnDelete();`
- `$table->foreignId('procurement_group_id') ->nullable() ->constrained('inventories_procurement_groups') ->nullOnDelete();`

### Foreign-key links

- `warehouse_id` -> `inventories_warehouses` with `->nullOnDelete()`
- `procurement_group_id` -> `inventories_procurement_groups` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/sales/src/Models/Order.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

# Model map

## `Attribute`

- File: `src/Models/Attribute.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Category`

- File: `src/Models/Category.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `routes()` - BelongsToMany -> Route
  - `products()` - HasMany -> Product

## `ChecksCrossCompanyTransfer`

- File: `src/Models/Concerns/ChecksCrossCompanyTransfer.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Delivery`

- File: `src/Models/Delivery.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Dropship`

- File: `src/Models/Dropship.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `InternalTransfer`

- File: `src/Models/InternalTransfer.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Location`

- File: `src/Models/Location.php`
- Explicit table: `inventories_locations`
- Relationships:
  - `parent()` - BelongsTo -> self
  - `children()` - HasMany -> self via `parent_id`
  - `putawayRules()` - HasMany -> PutawayRule via `in_location_id`
  - `quantities()` - HasMany -> ProductQuantity via `location_id`
  - `storageCategory()` - BelongsTo -> StorageCategory
  - `warehouse()` - BelongsTo -> Warehouse
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User

## `Lot`

- File: `src/Models/Lot.php`
- Explicit table: `inventories_lots`
- Relationships:
  - `product()` - BelongsTo -> Product
  - `uom()` - BelongsTo -> UOM
  - `location()` - BelongsTo -> Location
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User
  - `quantities()` - HasMany -> ProductQuantity

## `Move`

- File: `src/Models/Move.php`
- Explicit table: `inventories_moves`
- Relationships:
  - `product()` - BelongsTo -> Product
  - `uom()` - BelongsTo -> UOM
  - `sourceLocation()` - BelongsTo -> Location
  - `destinationLocation()` - BelongsTo -> Location
  - `finalLocation()` - BelongsTo -> Location
  - `partner()` - BelongsTo -> Partner
  - `operation()` - BelongsTo -> Operation
  - `scrap()` - BelongsTo -> Scrap
  - `rule()` - BelongsTo -> Rule
  - `operationType()` - BelongsTo -> OperationType
  - `originReturnedMove()` - BelongsTo -> self
  - `returnedMoves()` - HasMany -> self via `origin_returned_move_id`
  - `restrictPartner()` - BelongsTo -> Partner
  - `warehouse()` - BelongsTo -> Warehouse
  - `packageLevel()` - BelongsTo -> PackageLevel
  - `productPackaging()` - BelongsTo -> Packaging
  - `lines()` - HasMany -> MoveLine
  - `moveOrigins()` - BelongsToMany -> Move
  - `moveDestinations()` - BelongsToMany -> Move
  - `routes()` - BelongsToMany -> Route
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User
  - `procurementGroup()` - BelongsTo -> ProcurementGroup via `procurement_group_id`
  - `purchaseOrderLine()` - BelongsTo -> PurchaseOrderLine via `purchase_order_line_id`
  - `purchaseOrderLines()` - BelongsToMany -> PurchaseOrderLine
  - `saleOrderLine()` - BelongsTo -> SaleOrderLine via `sale_order_line_id`

## `MoveLine`

- File: `src/Models/MoveLine.php`
- Explicit table: `inventories_move_lines`
- Relationships:
  - `move()` - BelongsTo -> Move
  - `operation()` - BelongsTo -> Operation
  - `product()` - BelongsTo -> Product
  - `uom()` - BelongsTo -> UOM
  - `sourceLocation()` - BelongsTo -> Location
  - `destinationLocation()` - BelongsTo -> Location
  - `package()` - BelongsTo -> Package
  - `resultPackage()` - BelongsTo -> Package
  - `packageLevel()` - BelongsTo -> PackageLevel
  - `lot()` - BelongsTo -> Lot
  - `partner()` - BelongsTo -> Partner
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User

## `Operation`

- File: `src/Models/Operation.php`
- Explicit table: `inventories_operations`
- Relationships:
  - `return()` - BelongsTo -> self via `return_id`
  - `returns()` - HasMany -> self via `return_id`
  - `user()` - BelongsTo -> User
  - `owner()` - BelongsTo -> User
  - `operationType()` - BelongsTo -> OperationType
  - `sourceLocation()` - BelongsTo -> Location
  - `destinationLocation()` - BelongsTo -> Location
  - `backOrderOf()` - BelongsTo -> self
  - `returnOf()` - BelongsTo -> self
  - `partner()` - BelongsTo -> Partner
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User
  - `moves()` - HasMany -> Move via `operation_id`
  - `moveLines()` - HasMany -> MoveLine via `operation_id`
  - `packages()` - HasManyThrough
  - `packageLevels()` - HasMany -> PackageLevel via `operation_id`
  - `procurementGroup()` - BelongsTo -> ProcurementGroup via `procurement_group_id`
  - `purchaseOrders()` - BelongsToMany -> PurchaseOrder
  - `saleOrder()` - BelongsTo -> SaleOrder via `sale_order_id`

## `OperationType`

- File: `src/Models/OperationType.php`
- Explicit table: `inventories_operation_types`
- Relationships:
  - `returnOperationType()` - BelongsTo -> self
  - `storageCategory()` - BelongsTo -> StorageCategory
  - `sourceLocation()` - BelongsTo -> Location
  - `destinationLocation()` - BelongsTo -> Location
  - `warehouse()` - BelongsTo -> Warehouse
  - `moves()` - HasMany -> Move
  - `storageCategoryCapacities()` - BelongsToMany -> StorageCategoryCapacity
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User

## `OrderPoint`

- File: `src/Models/OrderPoint.php`
- Explicit table: `inventories_order_points`
- Relationships:
  - `product()` - BelongsTo -> Product
  - `productCategory()` - BelongsTo -> Category via `product_category_id`
  - `warehouse()` - BelongsTo -> Warehouse
  - `route()` - BelongsTo -> Route
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User

## `Package`

- File: `src/Models/Package.php`
- Explicit table: `inventories_packages`
- Relationships:
  - `packageType()` - BelongsTo -> PackageType
  - `location()` - BelongsTo -> Location
  - `quantities()` - HasMany -> ProductQuantity
  - `operations()` - HasManyThrough
  - `moves()` - HasManyThrough
  - `moveLines()` - HasMany -> MoveLine
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User

## `PackageDestination`

- File: `src/Models/PackageDestination.php`
- Explicit table: `inventories_package_destinations`
- Relationships:
  - `operation()` - BelongsTo -> Operation
  - `destinationLocation()` - BelongsTo -> Location
  - `creator()` - BelongsTo -> User

## `PackageLevel`

- File: `src/Models/PackageLevel.php`
- Explicit table: `inventories_package_levels`
- Relationships:
  - `package()` - BelongsTo -> Package
  - `operation()` - BelongsTo -> Operation
  - `moveLines()` - HasMany -> MoveLine via `package_level_id`
  - `destinationLocation()` - BelongsTo -> Location
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User

## `PackageType`

- File: `src/Models/PackageType.php`
- Explicit table: `inventories_package_types`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User

## `Packaging`

- File: `src/Models/Packaging.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `packageType()` - BelongsTo -> PackageType
  - `routes()` - BelongsToMany -> Route

## `ProcurementGroup`

- File: `src/Models/ProcurementGroup.php`
- Explicit table: `inventories_procurement_groups`
- Relationships:
  - `saleOrder()` - BelongsTo -> SaleOrder via `sale_order_id`
  - `partner()` - BelongsTo -> Partner via `partner_id`
  - `creator()` - BelongsTo -> User via `creator_id`

## `Product`

- File: `src/Models/Product.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `category()` - BelongsTo -> Category
  - `routes()` - BelongsToMany -> Route
  - `variants()` - HasMany -> self via `parent_id`
  - `quantities()` - HasMany -> ProductQuantity
  - `moves()` - HasMany -> Move
  - `moveLines()` - HasMany -> MoveLine
  - `storageCategoryCapacities()` - BelongsToMany -> StorageCategoryCapacity
  - `orderPoints()` - HasMany -> OrderPoint
  - `responsible()` - BelongsTo -> User

## `ProductQuantity`

- File: `src/Models/ProductQuantity.php`
- Explicit table: `inventories_product_quantities`
- Relationships:
  - `product()` - BelongsTo -> Product
  - `location()` - BelongsTo -> Location
  - `storageCategory()` - BelongsTo -> StorageCategory
  - `lot()` - BelongsTo -> Lot
  - `package()` - BelongsTo -> Package
  - `partner()` - BelongsTo -> Partner
  - `user()` - BelongsTo -> User
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User

## `ProductQuantityRelocation`

- File: `src/Models/ProductQuantityRelocation.php`
- Explicit table: `inventories_product_quantity_relocations`
- Relationships:
  - `destinationLocation()` - BelongsTo -> Location
  - `destinationPackage()` - BelongsTo -> Package
  - `creator()` - BelongsTo -> User

## `PutawayRule`

- File: `src/Models/PutawayRule.php`
- Explicit table: `inventories_putaway_rules`
- Relationships:
  - `product()` - BelongsTo -> Product
  - `category()` - BelongsTo -> Category
  - `storageCategory()` - BelongsTo -> StorageCategory via `storage_category_id`
  - `inLocation()` - BelongsTo -> Location via `in_location_id`
  - `outLocation()` - BelongsTo -> Location via `out_location_id`
  - `packageTypes()` - BelongsToMany -> PackageType
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User

## `Receipt`

- File: `src/Models/Receipt.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Route`

- File: `src/Models/Route.php`
- Explicit table: `inventories_routes`
- Relationships:
  - `suppliedWarehouse()` - BelongsTo -> Warehouse
  - `supplierWarehouse()` - BelongsTo -> Warehouse
  - `warehouses()` - BelongsToMany -> Warehouse
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User
  - `packagings()` - BelongsToMany -> Route
  - `rules()` - HasMany -> Rule

## `Rule`

- File: `src/Models/Rule.php`
- Explicit table: `inventories_rules`
- Relationships:
  - `sourceLocation()` - BelongsTo -> Location
  - `destinationLocation()` - BelongsTo -> Location
  - `route()` - BelongsTo -> Route
  - `operationType()` - BelongsTo -> OperationType
  - `warehouse()` - BelongsTo -> Warehouse
  - `propagateWarehouse()` - BelongsTo -> Warehouse
  - `partnerAddress()` - BelongsTo -> Partner
  - `procurementGroup()` - BelongsTo -> ProcurementGroup via `procurement_group_id`
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User

## `Scrap`

- File: `src/Models/Scrap.php`
- Explicit table: `inventories_scraps`
- Relationships:
  - `product()` - BelongsTo -> Product
  - `uom()` - BelongsTo -> UOM
  - `lot()` - BelongsTo -> Lot
  - `package()` - BelongsTo -> Package
  - `operation()` - BelongsTo -> Operation
  - `sourceLocation()` - BelongsTo -> Location
  - `destinationLocation()` - BelongsTo -> Location
  - `partner()` - BelongsTo -> Partner
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User
  - `tags()` - BelongsToMany -> Tag
  - `moves()` - HasMany -> Move
  - `moveLines()` - HasManyThrough

## `StorageCategory`

- File: `src/Models/StorageCategory.php`
- Explicit table: `inventories_storage_categories`
- Relationships:
  - `storageCategoryCapacities()` - HasMany -> StorageCategoryCapacity via `storage_category_id`
  - `storageCategoryCapacitiesByProduct()` - HasMany
  - `storageCategoryCapacitiesByPackageType()` - HasMany
  - `locations()` - HasMany -> Location
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User

## `StorageCategoryCapacity`

- File: `src/Models/StorageCategoryCapacity.php`
- Explicit table: `inventories_storage_category_capacities`
- Relationships:
  - `product()` - BelongsTo -> Product
  - `storageCategory()` - BelongsTo -> StorageCategory
  - `packageType()` - BelongsTo -> PackageType
  - `creator()` - BelongsTo -> User

## `Tag`

- File: `src/Models/Tag.php`
- Explicit table: `inventories_tags`
- Relationships:
  - `creator()` - BelongsTo -> User

## `UOMCategory`

- File: `src/Models/UOMCategory.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `Warehouse`

- File: `src/Models/Warehouse.php`
- Explicit table: `inventories_warehouses`
- Relationships:
  - `locations()` - HasMany -> Location via `warehouse_id`
  - `company()` - BelongsTo -> Company
  - `partnerAddress()` - BelongsTo -> Partner
  - `creator()` - BelongsTo -> User
  - `viewLocation()` - BelongsTo -> Location via `view_location_id`
  - `lotStockLocation()` - BelongsTo -> Location via `lot_stock_location_id`
  - `inputStockLocation()` - BelongsTo -> Location via `input_stock_location_id`
  - `qcStockLocation()` - BelongsTo -> Location via `qc_stock_location_id`
  - `outputStockLocation()` - BelongsTo -> Location via `output_stock_location_id`
  - `packStockLocation()` - BelongsTo -> Location via `pack_stock_location_id`
  - `mtoPull()` - BelongsTo -> Rule via `mto_pull_id`
  - `buyPull()` - BelongsTo -> Rule via `buy_pull_id`
  - `pickType()` - BelongsTo -> OperationType via `pick_type_id`
  - `packType()` - BelongsTo -> OperationType via `pack_type_id`
  - `outType()` - BelongsTo -> OperationType via `out_type_id`
  - `inType()` - BelongsTo -> OperationType via `in_type_id`
  - `internalType()` - BelongsTo -> OperationType via `internal_type_id`
  - `qcType()` - BelongsTo -> OperationType via `qc_type_id`
  - `storeType()` - BelongsTo -> OperationType via `store_type_id`
  - `xdockType()` - BelongsTo -> OperationType via `xdock_type_id`
  - `operationTypes()` - HasMany -> OperationType via `warehouse_id`
  - `crossdockRoute()` - BelongsTo -> Route via `crossdock_route_id`
  - `receptionRoute()` - BelongsTo -> Route via `reception_route_id`
  - `deliveryRoute()` - BelongsTo -> Route via `delivery_route_id`
  - `routes()` - BelongsToMany -> Route
  - `suppliedWarehouses()` - BelongsToMany -> Warehouse
  - `supplierWarehouses()` - BelongsToMany -> Warehouse

