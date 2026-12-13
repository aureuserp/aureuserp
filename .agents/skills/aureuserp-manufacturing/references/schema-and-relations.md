# manufacturing schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `inventories_move_lines`

- Defined/altered by: `database/migrations/tenant/2026_04_02_000004_alter_inventories_move_lines_table.php`

### Column, key, and index definitions

- `$table->foreignId('work_order_id') ->nullable() ->constrained('manufacturing_work_orders') ->nullOnDelete() ->noActionOnUpdate();`
- `$table->foreignId('order_id') ->nullable() ->constrained('manufacturing_orders') ->nullOnDelete() ->noActionOnUpdate();`

### Foreign-key links

- `work_order_id` -> `manufacturing_work_orders` with `->nullOnDelete() ->noActionOnUpdate()`
- `order_id` -> `manufacturing_orders` with `->nullOnDelete() ->noActionOnUpdate()`

### Code touching this table directly

- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/MoveLine.php`
- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`

## `inventories_moves`

- Defined/altered by: `database/migrations/tenant/2026_04_02_000003_alter_inventories_moves_table.php`

### Column, key, and index definitions

- `$table->foreignId('created_order_id') ->nullable() ->constrained('manufacturing_orders') ->nullOnDelete() ->noActionOnUpdate();`
- `$table->foreignId('order_id') ->nullable() ->constrained('manufacturing_orders') ->nullOnDelete() ->noActionOnUpdate();`
- `$table->foreignId('raw_material_order_id') ->nullable() ->constrained('manufacturing_orders') ->nullOnDelete() ->noActionOnUpdate();`
- `$table->foreignId('unbuild_order_id') ->nullable() ->constrained('manufacturing_unbuild_orders') ->nullOnDelete() ->noActionOnUpdate();`
- `$table->foreignId('consume_unbuild_order_id') ->nullable() ->constrained('manufacturing_unbuild_orders') ->nullOnDelete() ->noActionOnUpdate();`
- `$table->foreignId('mo_operation_id') ->nullable() ->constrained('manufacturing_operations') ->nullOnDelete() ->noActionOnUpdate();`
- `$table->foreignId('work_order_id') ->nullable() ->constrained('manufacturing_work_orders') ->nullOnDelete() ->noActionOnUpdate();`
- `$table->foreignId('bom_line_id') ->nullable() ->constrained('manufacturing_bill_of_material_lines') ->nullOnDelete() ->noActionOnUpdate();`
- `$table->foreignId('byproduct_id') ->nullable() ->constrained('manufacturing_bill_of_material_byproducts') ->nullOnDelete() ->noActionOnUpdate();`
- `$table->foreignId('order_finished_lot_id') ->nullable() ->constrained('inventories_lots') ->nullOnDelete() ->noActionOnUpdate();`
- `$table->decimal('cost_share', 15, 4) ->nullable();`
- `$table->boolean('manual_consumption') ->nullable();`

### Foreign-key links

- `created_order_id` -> `manufacturing_orders` with `->nullOnDelete() ->noActionOnUpdate()`
- `order_id` -> `manufacturing_orders` with `->nullOnDelete() ->noActionOnUpdate()`
- `raw_material_order_id` -> `manufacturing_orders` with `->nullOnDelete() ->noActionOnUpdate()`
- `unbuild_order_id` -> `manufacturing_unbuild_orders` with `->nullOnDelete() ->noActionOnUpdate()`
- `consume_unbuild_order_id` -> `manufacturing_unbuild_orders` with `->nullOnDelete() ->noActionOnUpdate()`
- `mo_operation_id` -> `manufacturing_operations` with `->nullOnDelete() ->noActionOnUpdate()`
- `work_order_id` -> `manufacturing_work_orders` with `->nullOnDelete() ->noActionOnUpdate()`
- `bom_line_id` -> `manufacturing_bill_of_material_lines` with `->nullOnDelete() ->noActionOnUpdate()`
- `byproduct_id` -> `manufacturing_bill_of_material_byproducts` with `->nullOnDelete() ->noActionOnUpdate()`
- `order_finished_lot_id` -> `inventories_lots` with `->nullOnDelete() ->noActionOnUpdate()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Filament/Clusters/Operations/Resources/OperationResource/Pages/ManageMoves.php`
- `plugins/webkul/inventories/src/Http/Requests/OperationRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Move.php`
- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/purchases/src/PurchaseServiceProvider.php`
- `plugins/webkul/sales/src/SaleServiceProvider.php`

## `inventories_warehouses`

- Defined/altered by: `database/migrations/tenant/2026_04_02_000002_alter_inventories_warehouses_table.php`

### Column, key, and index definitions

- `$table->foreignId('manufacture_pull_id') ->nullable() ->constrained('inventories_rules') ->nullOnDelete();`
- `$table->foreignId('manufacture_mto_pull_id') ->nullable() ->constrained('inventories_rules') ->nullOnDelete();`
- `$table->foreignId('pbm_mto_pull_id') ->nullable() ->constrained('inventories_rules') ->nullOnDelete();`
- `$table->foreignId('sam_rule_id') ->nullable() ->constrained('inventories_rules') ->nullOnDelete();`
- `$table->foreignId('manu_type_id') ->nullable() ->constrained('inventories_operation_types') ->nullOnDelete();`
- `$table->foreignId('pbm_type_id') ->nullable() ->constrained('inventories_operation_types') ->nullOnDelete();`
- `$table->foreignId('sam_type_id') ->nullable() ->constrained('inventories_operation_types') ->nullOnDelete();`
- `$table->foreignId('pbm_route_id') ->nullable() ->constrained('inventories_routes') ->restrictOnDelete();`
- `$table->foreignId('pbm_loc_id') ->nullable() ->constrained('inventories_locations') ->nullOnDelete();`
- `$table->foreignId('sam_loc_id') ->nullable() ->constrained('inventories_locations') ->nullOnDelete();`
- `$table->string('manufacture_steps') ->nullable() ->default('one_step');`
- `$table->boolean('manufacture_to_resupply') ->nullable();`

### Foreign-key links

- `manufacture_pull_id` -> `inventories_rules` with `->nullOnDelete()`
- `manufacture_mto_pull_id` -> `inventories_rules` with `->nullOnDelete()`
- `pbm_mto_pull_id` -> `inventories_rules` with `->nullOnDelete()`
- `sam_rule_id` -> `inventories_rules` with `->nullOnDelete()`
- `manu_type_id` -> `inventories_operation_types` with `->nullOnDelete()`
- `pbm_type_id` -> `inventories_operation_types` with `->nullOnDelete()`
- `sam_type_id` -> `inventories_operation_types` with `->nullOnDelete()`
- `pbm_route_id` -> `inventories_routes` with `->restrictOnDelete()`
- `pbm_loc_id` -> `inventories_locations` with `->nullOnDelete()`
- `sam_loc_id` -> `inventories_locations` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/inventories/src/Http/Requests/OperationTypeRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/RouteRequest.php`
- `plugins/webkul/inventories/src/Http/Requests/WarehouseRequest.php`
- `plugins/webkul/inventories/src/InventoryServiceProvider.php`
- `plugins/webkul/inventories/src/Models/Warehouse.php`
- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/sales/src/Filament/Clusters/Orders/Resources/QuotationResource/Schemas/QuotationForm.php`

## `manufacturing_batch_productions`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064250_create_manufacturing_batch_productions_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('reference')->nullable()->index();`
- `$table->timestamp('started_at')->nullable();`
- `$table->timestamp('finished_at')->nullable();`
- `$table->foreignId('manufacturing_order_id') ->nullable() ->constrained('manufacturing_orders') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `manufacturing_order_id` -> `manufacturing_orders` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`

## `manufacturing_bill_of_material_byproduct_attribute_values`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064263_create_manufacturing_bill_of_material_byproduct_attribute_values_table.php`

### Column, key, and index definitions

- `$table->foreignId('byproduct_id') ->constrained(table: 'manufacturing_bill_of_material_byproducts', indexName: 'mfg_bom_bypr_attr_bypr_fk') ->cascadeOnDelete();`
- `$table->foreignId('product_attribute_value_id') ->constrained(table: 'products_product_attribute_values', indexName: 'mfg_bom_bypr_attr_pav_fk') ->cascadeOnDelete();`
- `$table->unique(['byproduct_id', 'product_attribute_value_id'], 'mfg_bom_bypr_attr_uq');`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/BillOfMaterialByproduct.php`

## `manufacturing_bill_of_material_byproducts`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064246_create_manufacturing_bill_of_material_byproducts_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable();`
- `$table->decimal('quantity', 15, 4)->default(1);`
- `$table->decimal('cost_share', 5, 2)->nullable();`
- `$table->foreignId('bill_of_material_id') ->nullable() ->constrained(table: 'manufacturing_bills_of_materials', indexName: 'mfg_bom_byprod_bom_fk') ->cascadeOnDelete();`
- `$table->foreignId('product_id') ->constrained('products_products') ->restrictOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('uom_id') ->constrained('unit_of_measures') ->restrictOnDelete();`
- `$table->foreignId('operation_id') ->nullable() ->constrained('manufacturing_operations') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `product_id` -> `products_products` with `->restrictOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `uom_id` -> `unit_of_measures` with `->restrictOnDelete()`
- `operation_id` -> `manufacturing_operations` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/BillOfMaterialByproduct.php`

## `manufacturing_bill_of_material_line_attribute_values`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064264_create_manufacturing_bill_of_material_line_attribute_values_table.php`

### Column, key, and index definitions

- `$table->foreignId('bill_of_material_line_id') ->constrained(table: 'manufacturing_bill_of_material_lines', indexName: 'mfg_bom_line_attr_line_fk') ->cascadeOnDelete();`
- `$table->foreignId('product_attribute_value_id') ->constrained(table: 'products_product_attribute_values', indexName: 'mfg_bom_line_attr_pav_fk') ->cascadeOnDelete();`
- `$table->unique(['bill_of_material_line_id', 'product_attribute_value_id'], 'mfg_bom_line_attr_uq');`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/BillOfMaterialLine.php`

## `manufacturing_bill_of_material_lines`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064245_create_manufacturing_bill_of_material_lines_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable();`
- `$table->decimal('quantity', 15, 4)->default(1);`
- `$table->boolean('is_manual_consumption')->default(false);`
- `$table->foreignId('bill_of_material_id') ->constrained(table: 'manufacturing_bills_of_materials', indexName: 'mfg_bom_lines_bom_fk') ->cascadeOnDelete();`
- `$table->foreignId('product_id') ->constrained('products_products') ->restrictOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('uom_id') ->constrained('unit_of_measures') ->restrictOnDelete();`
- `$table->foreignId('operation_id') ->nullable() ->constrained('manufacturing_operations') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `product_id` -> `products_products` with `->restrictOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `uom_id` -> `unit_of_measures` with `->restrictOnDelete()`
- `operation_id` -> `manufacturing_operations` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/BillOfMaterialLine.php`

## `manufacturing_bills_of_materials`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064242_create_manufacturing_bills_of_materials_table.php`, `database/migrations/tenant/2026_04_01_000001_add_lead_time_fields_to_manufacturing_bills_of_materials_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('code')->nullable()->index();`
- `$table->string('type')->default('normal');`
- `$table->string('ready_to_produce');`
- `$table->string('consumption');`
- `$table->decimal('quantity', 15, 4)->default(1);`
- `$table->boolean('allow_operation_dependencies')->default(false);`
- `$table->foreignId('product_id') ->nullable() ->constrained('products_products') ->nullOnDelete();`
- `$table->foreignId('uom_id') ->constrained('unit_of_measures') ->restrictOnDelete();`
- `$table->foreignId('operation_type_id') ->nullable() ->constrained('inventories_operation_types') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->integer('produce_delay')->default(0)->after('allow_operation_dependencies');`
- `$table->integer('days_to_prepare_mo')->default(0)->after('produce_delay');`

### Foreign-key links

- `product_id` -> `products_products` with `->nullOnDelete()`
- `uom_id` -> `unit_of_measures` with `->restrictOnDelete()`
- `operation_type_id` -> `inventories_operation_types` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/BillOfMaterial.php`

## `manufacturing_consumption_warning_lines`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064252_create_manufacturing_consumption_warning_lines_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->decimal('product_consumed_quantity', 15, 4)->nullable();`
- `$table->decimal('product_expected_quantity', 15, 4)->nullable();`
- `$table->foreignId('consumption_warning_id') ->constrained(table: 'manufacturing_consumption_warnings', indexName: 'mfg_cwl_warn_fk') ->cascadeOnDelete();`
- `$table->foreignId('manufacturing_order_id') ->constrained(table: 'manufacturing_orders', indexName: 'mfg_cwl_order_fk') ->cascadeOnDelete();`
- `$table->foreignId('product_id') ->constrained('products_products') ->cascadeOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `product_id` -> `products_products` with `->cascadeOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`

## `manufacturing_consumption_warning_order`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064267_create_manufacturing_consumption_warning_order_table.php`

### Column, key, and index definitions

- `$table->foreignId('consumption_warning_id') ->constrained(table: 'manufacturing_consumption_warnings', indexName: 'mfg_cwo_warn_fk') ->cascadeOnDelete();`
- `$table->foreignId('manufacturing_order_id') ->constrained(table: 'manufacturing_orders', indexName: 'mfg_cwo_order_fk') ->cascadeOnDelete();`
- `$table->unique(['consumption_warning_id', 'manufacturing_order_id'], 'mfg_cwo_uq');`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`

## `manufacturing_consumption_warnings`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064251_create_manufacturing_consumption_warnings_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`

## `manufacturing_operation_attribute_values`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064266_create_manufacturing_operation_attribute_values_table.php`

### Column, key, and index definitions

- `$table->foreignId('operation_id') ->constrained(table: 'manufacturing_operations', indexName: 'mfg_op_attr_op_fk') ->cascadeOnDelete();`
- `$table->foreignId('product_attribute_value_id') ->constrained(table: 'products_product_attribute_values', indexName: 'mfg_op_attr_pav_fk') ->cascadeOnDelete();`
- `$table->unique(['operation_id', 'product_attribute_value_id'], 'mfg_op_attr_uq');`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/Operation.php`

## `manufacturing_operation_dependencies`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064265_create_manufacturing_operation_dependencies_table.php`

### Column, key, and index definitions

- `$table->foreignId('operation_id') ->constrained(table: 'manufacturing_operations', indexName: 'mfg_op_dep_op_fk') ->cascadeOnDelete();`
- `$table->foreignId('depends_on_operation_id') ->constrained(table: 'manufacturing_operations', indexName: 'mfg_op_dep_depends_fk') ->cascadeOnDelete();`
- `$table->unique(['operation_id', 'depends_on_operation_id'], 'mfg_op_dep_uq');`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/Operation.php`

## `manufacturing_operations`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064244_create_manufacturing_operations_table.php`, `database/migrations/tenant/2026_03_31_180000_add_worksheet_to_manufacturing_operations_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable();`
- `$table->integer('time_mode_batch')->nullable();`
- `$table->string('name');`
- `$table->string('worksheet_type')->nullable();`
- `$table->string('worksheet_google_slide_url')->nullable();`
- `$table->string('time_mode')->nullable();`
- `$table->text('note')->nullable();`
- `$table->decimal('manual_cycle_time', 15, 4)->nullable();`
- `$table->foreignId('work_center_id') ->constrained('manufacturing_work_centers') ->restrictOnDelete();`
- `$table->foreignId('bill_of_material_id') ->constrained('manufacturing_bills_of_materials') ->cascadeOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->string('worksheet')->nullable()->after('worksheet_type');`

### Foreign-key links

- `work_center_id` -> `manufacturing_work_centers` with `->restrictOnDelete()`
- `bill_of_material_id` -> `manufacturing_bills_of_materials` with `->cascadeOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/Operation.php`

## `manufacturing_order_backorder_lines`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064254_create_manufacturing_order_backorder_lines_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->boolean('to_backorder')->nullable();`
- `$table->foreignId('order_backorder_id') ->constrained(table: 'manufacturing_order_backorders', indexName: 'mfg_obl_backorder_fk') ->cascadeOnDelete();`
- `$table->foreignId('manufacturing_order_id') ->constrained(table: 'manufacturing_orders', indexName: 'mfg_obl_mo_fk') ->cascadeOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`

## `manufacturing_order_backorder_order`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064268_create_manufacturing_order_backorder_order_table.php`

### Column, key, and index definitions

- `$table->foreignId('order_backorder_id') ->constrained(table: 'manufacturing_order_backorders', indexName: 'mfg_obo_backorder_fk') ->cascadeOnDelete();`
- `$table->foreignId('manufacturing_order_id') ->constrained(table: 'manufacturing_orders', indexName: 'mfg_obo_order_fk') ->cascadeOnDelete();`
- `$table->unique(['order_backorder_id', 'manufacturing_order_id'], 'mfg_obo_uq');`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`

## `manufacturing_order_backorders`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064253_create_manufacturing_order_backorders_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`

## `manufacturing_order_label_types`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064269_create_manufacturing_order_label_types_table.php`

### Column, key, and index definitions

- `$table->foreignId('manufacturing_order_id') ->constrained('manufacturing_orders') ->cascadeOnDelete();`
- `$table->string('label_type');`
- `$table->unique(['manufacturing_order_id', 'label_type'], 'mfg_order_label_type_uq');`

### Foreign-key links

- `manufacturing_order_id` -> `manufacturing_orders` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`

## `manufacturing_order_split_batches`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064255_create_manufacturing_order_split_batches_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`

## `manufacturing_order_split_lines`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064257_create_manufacturing_order_split_lines_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->decimal('quantity', 15, 4);`
- `$table->timestamp('scheduled_at')->nullable();`
- `$table->foreignId('order_split_id') ->constrained('manufacturing_order_splits') ->cascadeOnDelete();`
- `$table->foreignId('assigned_user_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `order_split_id` -> `manufacturing_order_splits` with `->cascadeOnDelete()`
- `assigned_user_id` -> `users` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`

## `manufacturing_order_splits`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064256_create_manufacturing_order_splits_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('counter')->nullable();`
- `$table->foreignId('order_split_batch_id') ->nullable() ->constrained('manufacturing_order_split_batches') ->nullOnDelete();`
- `$table->foreignId('manufacturing_order_id') ->nullable() ->constrained('manufacturing_orders') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `order_split_batch_id` -> `manufacturing_order_split_batches` with `->nullOnDelete()`
- `manufacturing_order_id` -> `manufacturing_orders` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`

## `manufacturing_orders`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064247_create_manufacturing_orders_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->nullable()->index();`
- `$table->string('reference')->nullable()->index();`
- `$table->string('priority')->nullable()->default('0');`
- `$table->string('origin')->nullable();`
- `$table->string('state')->default('draft')->index();`
- `$table->string('reservation_state')->nullable();`
- `$table->string('consumption');`
- `$table->decimal('quantity', 15, 4)->default(1);`
- `$table->decimal('quantity_producing', 15, 4)->default(0);`
- `$table->decimal('product_uom_qty', 15, 4)->default(0);`
- `$table->timestamp('deadline_at')->nullable();`
- `$table->timestamp('started_at')->useCurrent();`
- `$table->timestamp('finished_at')->nullable();`
- `$table->boolean('is_planned')->default(0);`
- `$table->boolean('is_locked')->default(0);`
- `$table->foreignId('product_id') ->constrained('products_products') ->restrictOnDelete();`
- `$table->foreignId('uom_id') ->constrained('unit_of_measures') ->restrictOnDelete();`
- `$table->foreignId('producing_lot_id') ->nullable() ->constrained('inventories_lots') ->nullOnDelete();`
- `$table->foreignId('operation_type_id') ->constrained('inventories_operation_types') ->restrictOnDelete();`
- `$table->foreignId('source_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('destination_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('final_location_id') ->nullable() ->constrained('inventories_locations') ->nullOnDelete();`
- `$table->foreignId('production_location_id') ->nullable() ->constrained('inventories_locations') ->nullOnDelete();`
- `$table->foreignId('procurement_group_id') ->nullable() ->constrained('inventories_procurement_groups') ->nullOnDelete();`
- `$table->foreignId('bill_of_material_id') ->nullable() ->constrained('manufacturing_bills_of_materials') ->nullOnDelete();`
- `$table->foreignId('assigned_user_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('company_id') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('order_point_id') ->nullable() ->constrained('inventories_order_points') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `product_id` -> `products_products` with `->restrictOnDelete()`
- `uom_id` -> `unit_of_measures` with `->restrictOnDelete()`
- `producing_lot_id` -> `inventories_lots` with `->nullOnDelete()`
- `operation_type_id` -> `inventories_operation_types` with `->restrictOnDelete()`
- `source_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `destination_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `final_location_id` -> `inventories_locations` with `->nullOnDelete()`
- `production_location_id` -> `inventories_locations` with `->nullOnDelete()`
- `procurement_group_id` -> `inventories_procurement_groups` with `->nullOnDelete()`
- `bill_of_material_id` -> `manufacturing_bills_of_materials` with `->nullOnDelete()`
- `assigned_user_id` -> `users` with `->nullOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `order_point_id` -> `inventories_order_points` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/Order.php`

## `manufacturing_unbuild_orders`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064249_create_manufacturing_unbuild_orders_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('state')->default('draft')->index();`
- `$table->decimal('quantity', 15, 4)->default(1);`
- `$table->foreignId('product_id') ->constrained('products_products') ->restrictOnDelete();`
- `$table->foreignId('company_id') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('uom_id') ->constrained('unit_of_measures') ->restrictOnDelete();`
- `$table->foreignId('bill_of_material_id') ->nullable() ->constrained(table: 'manufacturing_bills_of_materials', indexName: 'mfg_unbuild_bom_fk') ->nullOnDelete();`
- `$table->foreignId('manufacturing_order_id') ->nullable() ->constrained(table: 'manufacturing_orders', indexName: 'mfg_unbuild_order_fk') ->nullOnDelete();`
- `$table->foreignId('lot_id') ->nullable() ->constrained('inventories_lots') ->nullOnDelete();`
- `$table->foreignId('location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('destination_location_id') ->constrained('inventories_locations') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `product_id` -> `products_products` with `->restrictOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `uom_id` -> `unit_of_measures` with `->restrictOnDelete()`
- `lot_id` -> `inventories_lots` with `->nullOnDelete()`
- `location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `destination_location_id` -> `inventories_locations` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/UnbuildOrder.php`

## `manufacturing_work_center_alternatives`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064270_create_manufacturing_work_center_alternatives_table.php`

### Column, key, and index definitions

- `$table->foreignId('work_center_id') ->constrained(table: 'manufacturing_work_centers', indexName: 'mfg_wc_alt_wc_fk') ->cascadeOnDelete();`
- `$table->foreignId('alternative_work_center_id') ->constrained(table: 'manufacturing_work_centers', indexName: 'mfg_wc_alt_alt_wc_fk') ->cascadeOnDelete();`
- `$table->unique(['work_center_id', 'alternative_work_center_id'], 'mfg_wc_alt_uq');`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/WorkCenter.php`

## `manufacturing_work_center_capacities`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064258_create_manufacturing_work_center_capacities_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->decimal('capacity', 15, 4)->nullable();`
- `$table->decimal('time_start', 15, 4)->nullable();`
- `$table->decimal('time_stop', 15, 4)->nullable();`
- `$table->foreignId('work_center_id') ->constrained('manufacturing_work_centers') ->restrictOnDelete();`
- `$table->foreignId('product_id') ->constrained('products_products') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`
- `$table->unique(['work_center_id', 'product_id'], 'mfg_wc_caps_wc_prod_uq');`

### Foreign-key links

- `work_center_id` -> `manufacturing_work_centers` with `->restrictOnDelete()`
- `product_id` -> `products_products` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/WorkCenterCapacity.php`

## `manufacturing_work_center_loss_types`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064259_create_manufacturing_work_center_loss_types_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('loss_type')->unique();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/WorkCenterLossType.php`

## `manufacturing_work_center_productivity_logs`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064261_create_manufacturing_work_center_productivity_logs_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('loss_type')->nullable();`
- `$table->text('description')->nullable();`
- `$table->timestamp('started_at');`
- `$table->timestamp('finished_at')->nullable();`
- `$table->decimal('duration', 15, 4)->nullable();`
- `$table->foreignId('work_center_id') ->constrained(table: 'manufacturing_work_centers', indexName: 'mfg_wc_prod_log_wc_fk') ->restrictOnDelete();`
- `$table->foreignId('company_id') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('work_order_id') ->nullable() ->constrained(table: 'manufacturing_work_orders', indexName: 'mfg_wc_prod_log_wo_fk') ->nullOnDelete();`
- `$table->foreignId('assigned_user_id') ->nullable() ->constrained(table: 'users', indexName: 'mfg_wc_prod_log_user_fk') ->nullOnDelete();`
- `$table->foreignId('loss_id') ->constrained(table: 'manufacturing_work_center_productivity_losses', indexName: 'mfg_wc_prod_log_loss_fk') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/WorkCenterProductivityLog.php`

## `manufacturing_work_center_productivity_losses`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064260_create_manufacturing_work_center_productivity_losses_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable();`
- `$table->string('loss_type')->nullable();`
- `$table->string('name');`
- `$table->boolean('manual')->nullable();`
- `$table->foreignId('loss_type_id') ->nullable() ->constrained(table: 'manufacturing_work_center_loss_types', indexName: 'mfg_wc_prod_loss_type_fk') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/WorkCenterProductivityLoss.php`

## `manufacturing_work_center_tag`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064271_create_manufacturing_work_center_tag_table.php`

### Column, key, and index definitions

- `$table->foreignId('work_center_id') ->constrained('manufacturing_work_centers') ->cascadeOnDelete();`
- `$table->foreignId('tag_id') ->constrained('manufacturing_work_center_tags') ->cascadeOnDelete();`
- `$table->unique(['work_center_id', 'tag_id']);`

### Foreign-key links

- `work_center_id` -> `manufacturing_work_centers` with `->cascadeOnDelete()`
- `tag_id` -> `manufacturing_work_center_tags` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/WorkCenter.php`
- `plugins/webkul/manufacturing/src/Models/WorkCenterTag.php`

## `manufacturing_work_center_tags`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064262_create_manufacturing_work_center_tags_table.php`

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

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/WorkCenterTag.php`

## `manufacturing_work_centers`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064243_create_manufacturing_work_centers_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort');`
- `$table->string('color')->nullable();`
- `$table->string('name');`
- `$table->string('code')->nullable()->index();`
- `$table->string('working_state')->nullable();`
- `$table->text('note')->nullable();`
- `$table->decimal('time_efficiency', 5, 2)->nullable();`
- `$table->unsignedInteger('default_capacity')->nullable();`
- `$table->decimal('costs_per_hour', 15, 4)->nullable();`
- `$table->decimal('setup_time', 15, 4)->nullable();`
- `$table->decimal('cleanup_time', 15, 4)->nullable();`
- `$table->decimal('oee_target', 5, 2)->nullable();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('calendar_id') ->nullable() ->constrained('calendars') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()`
- `calendar_id` -> `calendars` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/WorkCenter.php`

## `manufacturing_work_order_dependencies`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064272_create_manufacturing_work_order_dependencies_table.php`

### Column, key, and index definitions

- `$table->foreignId('work_order_id') ->constrained(table: 'manufacturing_work_orders', indexName: 'mfg_wo_dep_wo_fk') ->cascadeOnDelete();`
- `$table->foreignId('depends_on_work_order_id') ->constrained(table: 'manufacturing_work_orders', indexName: 'mfg_wo_dep_depends_fk') ->cascadeOnDelete();`
- `$table->unique(['work_order_id', 'depends_on_work_order_id'], 'mfg_wo_dep_uq');`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/WorkOrder.php`

## `manufacturing_work_orders`

- Defined/altered by: `database/migrations/tenant/2026_03_31_064248_create_manufacturing_work_orders_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->integer('sort')->nullable();`
- `$table->string('barcode')->nullable()->index();`
- `$table->string('production_availability')->nullable();`
- `$table->string('state')->default('pending')->index();`
- `$table->decimal('quantity_produced', 15, 4)->nullable();`
- `$table->decimal('expected_duration', 15, 4)->nullable();`
- `$table->timestamp('started_at')->nullable();`
- `$table->timestamp('finished_at')->nullable();`
- `$table->decimal('duration', 15, 4)->nullable();`
- `$table->decimal('duration_per_unit', 15, 4)->nullable();`
- `$table->integer('duration_percent')->nullable();`
- `$table->decimal('costs_per_hour', 15, 4)->nullable();`
- `$table->foreignId('work_center_id') ->constrained('manufacturing_work_centers') ->restrictOnDelete();`
- `$table->foreignId('product_id') ->nullable() ->constrained('products_products') ->nullOnDelete();`
- `$table->foreignId('uom_id') ->constrained('unit_of_measures') ->restrictOnDelete();`
- `$table->foreignId('manufacturing_order_id') ->constrained('manufacturing_orders') ->restrictOnDelete();`
- `$table->foreignId('calendar_leave_id') ->nullable() ->constrained('calendar_leaves') ->nullOnDelete();`
- `$table->foreignId('operation_id') ->nullable() ->constrained('manufacturing_operations') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `work_center_id` -> `manufacturing_work_centers` with `->restrictOnDelete()`
- `product_id` -> `products_products` with `->nullOnDelete()`
- `uom_id` -> `unit_of_measures` with `->restrictOnDelete()`
- `manufacturing_order_id` -> `manufacturing_orders` with `->restrictOnDelete()`
- `calendar_leave_id` -> `calendar_leaves` with `->nullOnDelete()`
- `operation_id` -> `manufacturing_operations` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/manufacturing/src/ManufacturingServiceProvider.php`
- `plugins/webkul/manufacturing/src/Models/WorkOrder.php`

# Model map

## `BillOfMaterial`

- File: `src/Models/BillOfMaterial.php`
- Explicit table: `manufacturing_bills_of_materials`
- Relationships:
  - `product()` - BelongsTo -> Product
  - `uom()` - BelongsTo -> UOM
  - `operationType()` - BelongsTo -> OperationType
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User
  - `lines()` - HasMany -> BillOfMaterialLine via `bill_of_material_id`
  - `byproducts()` - HasMany -> BillOfMaterialByproduct via `bill_of_material_id`
  - `operations()` - HasMany -> Operation via `bill_of_material_id`
  - `orders()` - HasMany -> Order via `bill_of_material_id`
  - `unbuildOrders()` - HasMany -> UnbuildOrder via `bill_of_material_id`

## `BillOfMaterialByproduct`

- File: `src/Models/BillOfMaterialByproduct.php`
- Explicit table: `manufacturing_bill_of_material_byproducts`
- Relationships:
  - `billOfMaterial()` - BelongsTo -> BillOfMaterial via `bill_of_material_id`
  - `product()` - BelongsTo -> Product
  - `company()` - BelongsTo -> Company
  - `uom()` - BelongsTo -> UOM
  - `operation()` - BelongsTo -> Operation via `operation_id`
  - `creator()` - BelongsTo -> User
  - `attributeValues()` - BelongsToMany -> ProductAttributeValue

## `BillOfMaterialLine`

- File: `src/Models/BillOfMaterialLine.php`
- Explicit table: `manufacturing_bill_of_material_lines`
- Relationships:
  - `billOfMaterial()` - BelongsTo -> BillOfMaterial via `bill_of_material_id`
  - `product()` - BelongsTo -> Product
  - `company()` - BelongsTo -> Company
  - `uom()` - BelongsTo -> UOM
  - `operation()` - BelongsTo -> Operation via `operation_id`
  - `creator()` - BelongsTo -> User
  - `attributeValues()` - BelongsToMany -> ProductAttributeValue

## `Lot`

- File: `src/Models/Lot.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `product()` - BelongsTo -> Product
  - `moveLines()` - HasMany -> MoveLine

## `Move`

- File: `src/Models/Move.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `createdOrder()` - BelongsTo -> Order via `created_order_id`
  - `order()` - BelongsTo -> Order via `order_id`
  - `rawMaterialOrder()` - BelongsTo -> Order via `raw_material_order_id`
  - `unbuildOrder()` - BelongsTo -> UnbuildOrder via `unbuild_order_id`
  - `consumeUnbuildOrder()` - BelongsTo -> UnbuildOrder via `consume_unbuild_order_id`
  - `moOperation()` - BelongsTo -> Operation via `mo_operation_id`
  - `workOrder()` - BelongsTo -> WorkOrder via `work_order_id`
  - `bomLine()` - BelongsTo -> BillOfMaterialLine via `bom_line_id`
  - `byproduct()` - BelongsTo -> BillOfMaterialByproduct via `byproduct_id`
  - `orderFinishedLot()` - BelongsTo -> Lot via `order_finished_lot_id`
  - `product()` - BelongsTo -> Product
  - `warehouse()` - BelongsTo -> Warehouse
  - `originReturnedMove()` - BelongsTo -> self
  - `lines()` - HasMany -> MoveLine via `move_id`
  - `moveDestinations()` - BelongsToMany -> self

## `MoveLine`

- File: `src/Models/MoveLine.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `workOrder()` - BelongsTo -> WorkOrder via `work_order_id`
  - `move()` - BelongsTo -> Move
  - `order()` - BelongsTo -> Order via `order_id`
  - `product()` - BelongsTo -> Product
  - `lot()` - BelongsTo -> Lot

## `Operation`

- File: `src/Models/Operation.php`
- Explicit table: `manufacturing_operations`
- Relationships:
  - `workCenter()` - BelongsTo -> WorkCenter via `work_center_id`
  - `billOfMaterial()` - BelongsTo -> BillOfMaterial via `bill_of_material_id`
  - `creator()` - BelongsTo -> User
  - `lines()` - HasMany -> BillOfMaterialLine via `operation_id`
  - `byproducts()` - HasMany -> BillOfMaterialByproduct via `operation_id`
  - `workOrders()` - HasMany -> WorkOrder via `operation_id`
  - `attributeValues()` - BelongsToMany -> ProductAttributeValue
  - `blockedByOperations()` - BelongsToMany -> self
  - `dependentOperations()` - BelongsToMany -> self

## `Order`

- File: `src/Models/Order.php`
- Explicit table: `manufacturing_orders`
- Relationships:
  - `product()` - BelongsTo -> Product
  - `uom()` - BelongsTo -> UOM
  - `producingLot()` - BelongsTo -> Lot via `producing_lot_id`
  - `operationType()` - BelongsTo -> OperationType via `operation_type_id`
  - `sourceLocation()` - BelongsTo -> Location via `source_location_id`
  - `destinationLocation()` - BelongsTo -> Location via `destination_location_id`
  - `finalLocation()` - BelongsTo -> Location via `final_location_id`
  - `productionLocation()` - BelongsTo -> Location via `production_location_id`
  - `billOfMaterial()` - BelongsTo -> BillOfMaterial via `bill_of_material_id`
  - `assignedUser()` - BelongsTo -> User via `assigned_user_id`
  - `company()` - BelongsTo -> Company
  - `orderPoint()` - BelongsTo -> OrderPoint via `order_point_id`
  - `procurementGroup()` - BelongsTo -> ProcurementGroup via `procurement_group_id`
  - `creator()` - BelongsTo -> User
  - `workOrders()` - HasMany -> WorkOrder via `manufacturing_order_id`
  - `rawMaterialMoves()` - HasMany -> Move via `raw_material_order_id`
  - `finishedMoves()` - HasMany -> Move via `order_id`
  - `moveDestinations()` - HasMany -> Move via `created_order_id`
  - `unbuildOrders()` - HasMany -> UnbuildOrder via `manufacturing_order_id`
  - `inventoryOperations()` - HasManyThrough

## `ProcurementGroup`

- File: `src/Models/ProcurementGroup.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `orders()` - HasMany -> Order via `procurement_group_id`

## `Product`

- File: `src/Models/Product.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `variants()` - HasMany -> self via `parent_id`
  - `billsOfMaterials()` - HasMany -> BillOfMaterial via `product_id`
  - `billOfMaterialLines()` - HasMany -> BillOfMaterialLine via `product_id`
  - `moves()` - HasMany -> Move
  - `moveLines()` - HasMany -> MoveLine

## `UnbuildOrder`

- File: `src/Models/UnbuildOrder.php`
- Explicit table: `manufacturing_unbuild_orders`
- Relationships:
  - `product()` - BelongsTo -> Product
  - `company()` - BelongsTo -> Company
  - `uom()` - BelongsTo -> UOM
  - `billOfMaterial()` - BelongsTo -> BillOfMaterial via `bill_of_material_id`
  - `manufacturingOrder()` - BelongsTo -> Order via `manufacturing_order_id`
  - `lot()` - BelongsTo -> Lot via `lot_id`
  - `location()` - BelongsTo -> Location via `location_id`
  - `destinationLocation()` - BelongsTo -> Location via `destination_location_id`
  - `creator()` - BelongsTo -> User

## `Warehouse`

- File: `src/Models/Warehouse.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `manufacturePull()` - BelongsTo -> Rule via `manufacture_pull_id`
  - `manufactureMtoPull()` - BelongsTo -> Rule via `manufacture_mto_pull_id`
  - `pbmMtoPull()` - BelongsTo -> Rule via `pbm_mto_pull_id`
  - `samRule()` - BelongsTo -> Rule via `sam_rule_id`
  - `manuType()` - BelongsTo -> OperationType via `manu_type_id`
  - `pbmType()` - BelongsTo -> OperationType via `pbm_type_id`
  - `samType()` - BelongsTo -> OperationType via `sam_type_id`
  - `manufactureRoute()` - BelongsTo -> Route via `pbm_route_id`
  - `pbmLocation()` - BelongsTo -> Location via `pbm_loc_id`
  - `samLocation()` - BelongsTo -> Location via `sam_loc_id`
  - `suppliedWarehouses()` - BelongsToMany -> self
  - `supplierWarehouses()` - BelongsToMany -> self

## `WorkCenter`

- File: `src/Models/WorkCenter.php`
- Explicit table: `manufacturing_work_centers`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `calendar()` - BelongsTo -> Calendar via `calendar_id`
  - `creator()` - BelongsTo -> User
  - `operations()` - HasMany -> Operation via `work_center_id`
  - `capacities()` - HasMany -> WorkCenterCapacity via `work_center_id`
  - `workOrders()` - HasMany -> WorkOrder via `work_center_id`
  - `productivityLogs()` - HasMany -> WorkCenterProductivityLog via `work_center_id`
  - `alternativeWorkCenters()` - BelongsToMany -> self
  - `tags()` - BelongsToMany -> WorkCenterTag

## `WorkCenterCapacity`

- File: `src/Models/WorkCenterCapacity.php`
- Explicit table: `manufacturing_work_center_capacities`
- Relationships:
  - `workCenter()` - BelongsTo -> WorkCenter via `work_center_id`
  - `product()` - BelongsTo -> Product
  - `creator()` - BelongsTo -> User

## `WorkCenterLossType`

- File: `src/Models/WorkCenterLossType.php`
- Explicit table: `manufacturing_work_center_loss_types`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`
  - `productivityLosses()` - HasMany -> WorkCenterProductivityLoss via `loss_type_id`

## `WorkCenterProductivityLog`

- File: `src/Models/WorkCenterProductivityLog.php`
- Explicit table: `manufacturing_work_center_productivity_logs`
- Relationships:
  - `workCenter()` - BelongsTo -> WorkCenter via `work_center_id`
  - `company()` - BelongsTo -> Company
  - `workOrder()` - BelongsTo -> WorkOrder via `work_order_id`
  - `assignedUser()` - BelongsTo -> User via `assigned_user_id`
  - `loss()` - BelongsTo -> WorkCenterProductivityLoss via `loss_id`
  - `creator()` - BelongsTo -> User via `creator_id`

## `WorkCenterProductivityLoss`

- File: `src/Models/WorkCenterProductivityLoss.php`
- Explicit table: `manufacturing_work_center_productivity_losses`
- Relationships:
  - `lossType()` - BelongsTo -> WorkCenterLossType via `loss_type_id`
  - `creator()` - BelongsTo -> User via `creator_id`
  - `productivityLogs()` - HasMany -> WorkCenterProductivityLog via `loss_id`

## `WorkCenterTag`

- File: `src/Models/WorkCenterTag.php`
- Explicit table: `manufacturing_work_center_tags`
- Relationships:
  - `creator()` - BelongsTo -> User
  - `workCenters()` - BelongsToMany -> WorkCenter

## `WorkOrder`

- File: `src/Models/WorkOrder.php`
- Explicit table: `manufacturing_work_orders`
- Relationships:
  - `workCenter()` - BelongsTo -> WorkCenter via `work_center_id`
  - `product()` - BelongsTo -> Product
  - `uom()` - BelongsTo -> UOM
  - `manufacturingOrder()` - BelongsTo -> Order via `manufacturing_order_id`
  - `calendarLeave()` - BelongsTo -> CalendarLeave via `calendar_leave_id`
  - `operation()` - BelongsTo -> Operation via `operation_id`
  - `creator()` - BelongsTo -> User
  - `rawMaterialMoves()` - HasMany -> Move via `work_order_id`
  - `finishedMoves()` - HasMany -> Move via `work_order_id`
  - `blockedByWorkOrders()` - BelongsToMany -> self
  - `dependentWorkOrders()` - BelongsToMany -> self
  - `productivityLogs()` - HasMany -> WorkCenterProductivityLog via `work_order_id`

