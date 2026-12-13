# restaurant-pos schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `restaurant_pos_catalog_publications`

- Defined/altered by: `database/migrations/tenant/2026_09_23_100001_create_restaurant_pos_catalog_publications_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('profile_id')->constrained('restaurant_pos_profiles')->cascadeOnDelete();`
- `$table->unsignedBigInteger('version');`
- `$table->char('checksum', 64);`
- `$table->json('payload');`
- `$table->timestamp('published_at');`
- `$table->timestamps();`
- `$table->unique(['profile_id', 'version']);`

### Foreign-key links

- `profile_id` -> `restaurant_pos_profiles` with `->cascadeOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/PairEdgeDevice.php`
- `app/Actions/Edge/PullSyncUpdates.php`
- `app/Http/Controllers/TenantHomeController.php`
- `plugins/webkul/restaurant-pos/src/Models/CatalogPublication.php`
- `plugins/webkul/restaurant-pos/src/RestaurantPosServiceProvider.php`

## `restaurant_pos_combo_choices`

- Defined/altered by: `database/migrations/tenant/2026_09_23_100004_create_restaurant_pos_menu_pricing_and_combos_tables.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('combo_group_id')->constrained('restaurant_pos_combo_groups')->cascadeOnDelete();`
- `$table->foreignId('product_id')->constrained('products_products')->restrictOnDelete();`
- `$table->string('display_name')->nullable();`
- `$table->decimal('price_delta', 15, 4)->default(0);`
- `$table->boolean('is_default')->default(false);`
- `$table->boolean('is_active')->default(true);`
- `$table->unsignedInteger('sort')->default(0);`
- `$table->timestamps();`
- `$table->unique(['combo_group_id', 'product_id']);`

### Foreign-key links

- `combo_group_id` -> `restaurant_pos_combo_groups` with `->cascadeOnDelete()`
- `product_id` -> `products_products` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-pos/src/Models/ComboChoice.php`

## `restaurant_pos_combo_groups`

- Defined/altered by: `database/migrations/tenant/2026_09_23_100004_create_restaurant_pos_menu_pricing_and_combos_tables.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('menu_item_id')->constrained('restaurant_pos_menu_items')->cascadeOnDelete();`
- `$table->string('code');`
- `$table->string('name');`
- `$table->unsignedSmallInteger('minimum_selections')->default(1);`
- `$table->unsignedSmallInteger('maximum_selections')->default(1);`
- `$table->unsignedInteger('sort')->default(0);`
- `$table->timestamps();`
- `$table->unique(['menu_item_id', 'code']);`

### Foreign-key links

- `menu_item_id` -> `restaurant_pos_menu_items` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-pos/src/Models/ComboGroup.php`

## `restaurant_pos_inventory_consumptions`

- Defined/altered by: `database/migrations/tenant/2026_09_25_120000_create_restaurant_pos_recipes_tables.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();`
- `$table->string('order_number');`
- `$table->string('reference')->index();`
- `$table->foreignId('product_id')->nullable()->constrained('products_products')->nullOnDelete();`
- `$table->foreignId('raw_product_id')->constrained('products_products')->restrictOnDelete();`
- `$table->decimal('quantity_consumed', 12, 4);`
- `$table->decimal('unit_cost', 15, 4)->default(0);`
- `$table->decimal('total_cost', 15, 4)->default(0);`
- `$table->string('state')->default('consumed');`
- `$table->timestamps();`
- `$table->unique(['reference', 'raw_product_id'], 'pos_consume_ref_raw_unique');`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()`
- `product_id` -> `products_products` with `->nullOnDelete()`
- `raw_product_id` -> `products_products` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-pos/src/Actions/ProcessInventoryConsumption.php`
- `plugins/webkul/restaurant-pos/src/Models/RestaurantInventoryConsumption.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`

## `restaurant_pos_inventory_wastes`

- Defined/altered by: `database/migrations/tenant/2026_09_25_120000_create_restaurant_pos_recipes_tables.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();`
- `$table->foreignId('product_id')->constrained('products_products')->restrictOnDelete();`
- `$table->decimal('quantity', 12, 4);`
- `$table->string('reason');`
- `$table->decimal('cost_amount', 15, 4)->default(0);`
- `$table->string('logged_by')->nullable();`
- `$table->string('approved_by')->nullable();`
- `$table->string('reference')->nullable()->unique();`
- `$table->text('notes')->nullable();`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()`
- `product_id` -> `products_products` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-pos/src/Actions/ProcessInventoryConsumption.php`
- `plugins/webkul/restaurant-pos/src/Models/RestaurantInventoryWaste.php`
- `plugins/webkul/restaurant-reports/src/Filament/Pages/FoodCostWasteReport.php`
- `plugins/webkul/restaurant-reports/src/Filament/Widgets/FoodCostWasteSummaryWidget.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`

## `restaurant_pos_menu_categories`

- Defined/altered by: `database/migrations/tenant/2026_09_23_100002_create_restaurant_pos_menus_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('menu_id')->constrained('restaurant_pos_menus')->cascadeOnDelete();`
- `$table->foreignId('product_category_id')->nullable()->constrained('products_categories')->nullOnDelete();`
- `$table->string('name');`
- `$table->text('description')->nullable();`
- `$table->string('image')->nullable();`
- `$table->json('availability')->nullable();`
- `$table->boolean('is_active')->default(true);`
- `$table->unsignedInteger('sort')->default(0);`
- `$table->timestamps();`

### Foreign-key links

- `menu_id` -> `restaurant_pos_menus` with `->cascadeOnDelete()`
- `product_category_id` -> `products_categories` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-pos/src/Models/MenuCategory.php`

## `restaurant_pos_menu_item_modifier_groups`

- Defined/altered by: `database/migrations/tenant/2026_09_23_100003_create_restaurant_pos_modifier_groups_table.php`

### Column, key, and index definitions

- `$table->foreignId('menu_item_id');`
- `$table->foreignId('modifier_group_id');`
- `$table->unsignedInteger('sort')->default(0);`
- `$table->primary(['menu_item_id', 'modifier_group_id']);`
- `$table->foreign('menu_item_id', 'pos_item_modifier_group_item_fk') ->references('id') ->on('restaurant_pos_menu_items') ->cascadeOnDelete();`
- `$table->foreign('modifier_group_id', 'pos_item_modifier_group_group_fk') ->references('id') ->on('restaurant_pos_modifier_groups') ->restrictOnDelete();`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/restaurant-pos/src/Models/MenuItem.php`
- `plugins/webkul/restaurant-pos/src/Models/ModifierGroup.php`

## `restaurant_pos_menu_item_prices`

- Defined/altered by: `database/migrations/tenant/2026_09_23_100004_create_restaurant_pos_menu_pricing_and_combos_tables.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('menu_item_id')->constrained('restaurant_pos_menu_items')->cascadeOnDelete();`
- `$table->string('channel')->nullable();`
- `$table->string('order_type')->nullable();`
- `$table->decimal('amount', 15, 4);`
- `$table->timestamp('starts_at')->nullable();`
- `$table->timestamp('ends_at')->nullable();`
- `$table->unsignedInteger('priority')->default(0);`
- `$table->boolean('is_active')->default(true);`
- `$table->timestamps();`
- `$table->index(['menu_item_id', 'channel', 'order_type', 'is_active'], 'restaurant_pos_item_price_lookup');`

### Foreign-key links

- `menu_item_id` -> `restaurant_pos_menu_items` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-pos/src/Models/MenuItemPrice.php`

## `restaurant_pos_menu_items`

- Defined/altered by: `database/migrations/tenant/2026_09_23_100002_create_restaurant_pos_menus_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('menu_category_id')->constrained('restaurant_pos_menu_categories')->cascadeOnDelete();`
- `$table->foreignId('product_id')->constrained('products_products')->restrictOnDelete();`
- `$table->string('display_name')->nullable();`
- `$table->text('description')->nullable();`
- `$table->string('image')->nullable();`
- `$table->decimal('price_override', 15, 4)->nullable();`
- `$table->json('availability')->nullable();`
- `$table->boolean('is_active')->default(true);`
- `$table->unsignedInteger('sort')->default(0);`
- `$table->timestamps();`
- `$table->unique(['menu_category_id', 'product_id']);`

### Foreign-key links

- `menu_category_id` -> `restaurant_pos_menu_categories` with `->cascadeOnDelete()`
- `product_id` -> `products_products` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-pos/src/Models/MenuItem.php`

## `restaurant_pos_menus`

- Defined/altered by: `database/migrations/tenant/2026_09_23_100002_create_restaurant_pos_menus_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('profile_id')->constrained('restaurant_pos_profiles')->cascadeOnDelete();`
- `$table->string('code');`
- `$table->string('name');`
- `$table->json('channels');`
- `$table->json('availability')->nullable();`
- `$table->boolean('is_active')->default(true);`
- `$table->unsignedInteger('sort')->default(0);`
- `$table->timestamps();`
- `$table->unique(['profile_id', 'code']);`

### Foreign-key links

- `profile_id` -> `restaurant_pos_profiles` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-pos/src/Http/Requests/SaveMenuRequest.php`
- `plugins/webkul/restaurant-pos/src/Models/Menu.php`
- `plugins/webkul/restaurant-pos/src/RestaurantPosServiceProvider.php`

## `restaurant_pos_modifier_groups`

- Defined/altered by: `database/migrations/tenant/2026_09_23_100003_create_restaurant_pos_modifier_groups_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('profile_id')->constrained('restaurant_pos_profiles')->cascadeOnDelete();`
- `$table->string('code');`
- `$table->string('name');`
- `$table->unsignedSmallInteger('minimum_selections')->default(0);`
- `$table->unsignedSmallInteger('maximum_selections')->default(1);`
- `$table->unsignedSmallInteger('free_allowance')->default(0);`
- `$table->boolean('is_required')->default(false);`
- `$table->boolean('is_active')->default(true);`
- `$table->unsignedInteger('sort')->default(0);`
- `$table->timestamps();`
- `$table->unique(['profile_id', 'code']);`

### Foreign-key links

- `profile_id` -> `restaurant_pos_profiles` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-pos/src/Http/Requests/SaveMenuRequest.php`
- `plugins/webkul/restaurant-pos/src/Http/Requests/SaveModifierGroupRequest.php`
- `plugins/webkul/restaurant-pos/src/Models/ModifierGroup.php`
- `plugins/webkul/restaurant-pos/src/RestaurantPosServiceProvider.php`

## `restaurant_pos_modifier_options`

- Defined/altered by: `database/migrations/tenant/2026_09_23_100003_create_restaurant_pos_modifier_groups_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('modifier_group_id')->constrained('restaurant_pos_modifier_groups')->cascadeOnDelete();`
- `$table->foreignId('product_id')->nullable()->constrained('products_products')->restrictOnDelete();`
- `$table->foreignId('nested_modifier_group_id')->nullable()->constrained('restaurant_pos_modifier_groups')->restrictOnDelete();`
- `$table->string('name');`
- `$table->decimal('price_delta', 15, 4)->default(0);`
- `$table->boolean('is_active')->default(true);`
- `$table->unsignedInteger('sort')->default(0);`
- `$table->timestamps();`

### Foreign-key links

- `modifier_group_id` -> `restaurant_pos_modifier_groups` with `->cascadeOnDelete()`
- `product_id` -> `products_products` with `->restrictOnDelete()`
- `nested_modifier_group_id` -> `restaurant_pos_modifier_groups` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-pos/src/Models/ModifierOption.php`

## `restaurant_pos_order_tracking_events`

- Defined/altered by: `database/migrations/tenant/2026_11_02_181043_create_restaurant_pos_order_tracking_tables.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('tracking_id')->constrained('restaurant_pos_order_trackings')->cascadeOnDelete();`
- `$table->uuid('event_id')->unique();`
- `$table->string('status', 32);`
- `$table->unsignedBigInteger('version');`
- `$table->timestamp('occurred_at');`
- `$table->json('metadata')->nullable();`
- `$table->timestamp('notified_at')->nullable();`
- `$table->string('provider_message_id')->nullable();`
- `$table->text('notification_error')->nullable();`
- `$table->timestamps();`
- `$table->unique(['tracking_id', 'version'], 'pos_tracking_event_version_unique');`

### Foreign-key links

- `tracking_id` -> `restaurant_pos_order_trackings` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-pos/src/Models/OrderTrackingEvent.php`

## `restaurant_pos_order_trackings`

- Defined/altered by: `database/migrations/tenant/2026_11_02_181043_create_restaurant_pos_order_tracking_tables.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->uuid('public_id')->unique();`
- `$table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();`
- `$table->foreignId('order_type_id')->nullable()->constrained('restaurant_pos_order_types')->nullOnDelete();`
- `$table->uuid('order_uuid')->unique();`
- `$table->string('order_number', 64);`
- `$table->string('order_type_code', 32);`
- `$table->string('status', 32);`
- `$table->unsignedBigInteger('version')->default(1);`
- `$table->char('token_hash', 64)->unique();`
- `$table->string('customer_name')->nullable();`
- `$table->string('customer_phone', 32)->nullable();`
- `$table->timestamp('source_created_at');`
- `$table->timestamp('source_updated_at');`
- `$table->timestamp('expires_at')->nullable();`
- `$table->timestamp('last_notified_at')->nullable();`
- `$table->json('metadata')->nullable();`
- `$table->timestamps();`
- `$table->index(['company_id', 'status', 'source_updated_at'], 'pos_tracking_company_status_idx');`
- `$table->index(['order_number', 'source_created_at'], 'pos_tracking_order_number_idx');`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()`
- `order_type_id` -> `restaurant_pos_order_types` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-pos/src/Models/OrderTracking.php`

## `restaurant_pos_order_type_assignments`

- Defined/altered by: `database/migrations/tenant/2026_09_25_110001_create_restaurant_pos_order_type_assignments_table.php`, `database/migrations/tenant/2026_10_20_000000_create_restaurant_pos_terminals_table.php`, `database/migrations/tenant/2026_11_05_154222_add_shift_display_number_to_restaurant_pos_order_type_assignments_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('order_number')->unique();`
- `$table->uuid('order_uuid')->nullable()->index();`
- `$table->foreignId('order_type_id')->constrained('restaurant_pos_order_types')->cascadeOnDelete();`
- `$table->unsignedBigInteger('table_id')->nullable()->index();`
- `$table->string('table_name')->nullable();`
- `$table->unsignedSmallInteger('covers_count')->nullable();`
- `$table->string('guest_name')->nullable();`
- `$table->text('notes')->nullable();`
- `$table->json('metadata')->nullable();`
- `$table->timestamps();`
- `$table->foreignId('company_id')->nullable()->after('id')->constrained('companies')->nullOnDelete();`
- `$table->foreignId('terminal_id')->nullable()->after('order_type_id')->constrained('restaurant_pos_terminals')->nullOnDelete();`
- `$table->foreignId('edge_device_id')->nullable()->after('terminal_id')->constrained('edge_devices')->nullOnDelete();`
- `$table->foreignId('created_by_user_id')->nullable()->after('edge_device_id')->constrained('users')->nullOnDelete();`
- `$table->string('source_channel', 32)->default('pos')->after('created_by_user_id');`
- `$table->string('terminal_code')->nullable()->after('source_channel');`
- `$table->string('terminal_name')->nullable()->after('terminal_code');`
- `$table->string('created_by_user_name')->nullable()->after('terminal_name');`
- `$table->timestamp('source_created_at')->nullable()->after('created_by_user_name');`
- `$table->unique('order_uuid');`
- `$table->unique(['company_id', 'order_number'], 'pos_order_company_num_unique');`
- `$table->index(['company_id', 'terminal_id', 'created_at'], 'restaurant_pos_order_terminal_report');`
- `$table->index(['company_id', 'source_channel', 'created_at'], 'restaurant_pos_order_channel_report');`
- `$table->index(['company_id', 'created_by_user_id', 'created_at'], 'restaurant_pos_order_user_report');`
- `$table->unique('order_number');`
- `$table->string('display_number', 16)->nullable()->after('order_number');`
- `$table->uuid('shift_public_id')->nullable()->after('display_number');`
- `$table->string('shift_number', 100)->nullable()->after('shift_public_id');`
- `$table->char('source_code', 1)->nullable()->after('shift_number');`
- `$table->unsignedInteger('shift_sequence')->nullable()->after('source_code');`
- `$table->unique( ['company_id', 'shift_public_id', 'source_code', 'shift_sequence'], 'pos_order_shift_source_sequence_unique', );`
- `$table->index(['company_id', 'display_number', 'created_at'], 'pos_order_display_number_lookup');`

### Foreign-key links

- `order_type_id` -> `restaurant_pos_order_types` with `->cascadeOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `terminal_id` -> `restaurant_pos_terminals` with `->nullOnDelete()`
- `edge_device_id` -> `edge_devices` with `->nullOnDelete()`
- `created_by_user_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `plugins/webkul/restaurant-pos/src/Actions/AssignOrderType.php`
- `plugins/webkul/restaurant-pos/src/Models/OrderTypeAssignment.php`
- `plugins/webkul/restaurant-pos/src/RestaurantPosServiceProvider.php`
- `plugins/webkul/restaurant-reports/src/Filament/Widgets/OrderTypesChartWidget.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`

## `restaurant_pos_order_types`

- Defined/altered by: `database/migrations/tenant/2026_09_25_110000_create_restaurant_pos_order_types_table.php`, `database/migrations/tenant/2026_11_02_181043_create_restaurant_pos_order_tracking_tables.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();`
- `$table->string('code')->unique();`
- `$table->string('name');`
- `$table->string('name_ar')->nullable();`
- `$table->string('name_en')->nullable();`
- `$table->boolean('is_active')->default(true);`
- `$table->boolean('requires_table')->default(false);`
- `$table->boolean('requires_customer')->default(false);`
- `$table->boolean('requires_delivery_address')->default(false);`
- `$table->unsignedSmallInteger('sort_order')->default(0);`
- `$table->string('color')->nullable();`
- `$table->string('icon')->nullable();`
- `$table->timestamps();`
- `$table->boolean('customer_tracking_enabled')->default(false)->after('is_active');`
- `$table->boolean('customer_whatsapp_enabled')->default(false)->after('customer_tracking_enabled');`
- `$table->json('customer_notification_statuses')->nullable()->after('customer_whatsapp_enabled');`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/restaurant-pos/src/Models/OrderType.php`
- `plugins/webkul/restaurant-pos/src/RestaurantPosServiceProvider.php`
- `plugins/webkul/restaurant-reports/src/Filament/Widgets/OrderTypesChartWidget.php`
- `plugins/webkul/restaurant-reports/src/Http/Requests/ReportPeriodRequest.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`

## `restaurant_pos_profiles`

- Defined/altered by: `database/migrations/tenant/2026_09_23_100000_create_restaurant_pos_profiles_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();`
- `$table->string('code')->unique();`
- `$table->string('name');`
- `$table->string('default_order_type')->default('takeaway');`
- `$table->json('enabled_order_types');`
- `$table->json('settings')->nullable();`
- `$table->boolean('is_active')->default(true);`
- `$table->timestamp('published_at')->nullable();`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->cascadeOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/PairEdgeDevice.php`
- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `app/Actions/Edge/PullSyncUpdates.php`
- `app/Http/Controllers/TenantHomeController.php`
- `plugins/webkul/qr-ordering/src/Http/Requests/SaveChannelRequest.php`
- `plugins/webkul/restaurant-kds/src/Http/Requests/SaveStationRequest.php`
- `plugins/webkul/restaurant-pos/src/Http/Requests/SaveProfileRequest.php`
- `plugins/webkul/restaurant-pos/src/Http/Requests/SaveTerminalRequest.php`
- `plugins/webkul/restaurant-pos/src/Models/Profile.php`
- `plugins/webkul/restaurant-pos/src/RestaurantPosServiceProvider.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`

## `restaurant_pos_recipe_items`

- Defined/altered by: `database/migrations/tenant/2026_09_25_120000_create_restaurant_pos_recipes_tables.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('recipe_id')->constrained('restaurant_pos_recipes')->cascadeOnDelete();`
- `$table->foreignId('raw_product_id')->constrained('products_products')->restrictOnDelete();`
- `$table->decimal('quantity', 12, 4)->default(1.0000);`
- `$table->foreignId('uom_id')->nullable();`
- `$table->decimal('waste_percent', 5, 2)->default(0.00);`
- `$table->decimal('unit_cost', 15, 4)->default(0);`
- `$table->boolean('is_optional')->default(false);`
- `$table->timestamps();`

### Foreign-key links

- `recipe_id` -> `restaurant_pos_recipes` with `->cascadeOnDelete()`
- `raw_product_id` -> `products_products` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-pos/src/Models/RestaurantRecipeItem.php`

## `restaurant_pos_recipes`

- Defined/altered by: `database/migrations/tenant/2026_09_25_120000_create_restaurant_pos_recipes_tables.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();`
- `$table->foreignId('product_id')->constrained('products_products')->cascadeOnDelete();`
- `$table->string('code')->nullable();`
- `$table->string('name');`
- `$table->string('type')->default('standard');`
- `$table->decimal('yield_quantity', 12, 4)->default(1.0000);`
- `$table->foreignId('uom_id')->nullable();`
- `$table->decimal('estimated_cost', 15, 4)->default(0);`
- `$table->boolean('is_active')->default(true);`
- `$table->text('instructions')->nullable();`
- `$table->timestamps();`
- `$table->unique(['company_id', 'product_id'], 'pos_recipes_comp_prod_unique');`

### Foreign-key links

- `company_id` -> `companies` with `->nullOnDelete()`
- `product_id` -> `products_products` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-pos/src/Actions/ProcessInventoryConsumption.php`
- `plugins/webkul/restaurant-pos/src/Actions/PublishCatalog.php`
- `plugins/webkul/restaurant-pos/src/Models/RestaurantRecipe.php`
- `plugins/webkul/restaurant-pos/src/RestaurantPosServiceProvider.php`

## `restaurant_pos_scheduled_order_reminders`

- Defined/altered by: `database/migrations/tenant/2026_11_02_000000_create_restaurant_pos_scheduled_orders_tables.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('scheduled_order_id');`
- `$table->string('channel')->default('in_app');`
- `$table->timestamp('remind_at');`
- `$table->string('status')->default('pending');`
- `$table->unsignedSmallInteger('attempts')->default(0);`
- `$table->timestamp('claimed_at')->nullable();`
- `$table->timestamp('sent_at')->nullable();`
- `$table->string('provider_message_id')->nullable()->index();`
- `$table->text('last_error')->nullable();`
- `$table->timestamps();`
- `$table->unique(['scheduled_order_id', 'channel', 'remind_at'], 'pos_scheduled_reminder_unique');`
- `$table->index(['status', 'remind_at'], 'pos_scheduled_reminder_due_idx');`
- `$table->foreign('scheduled_order_id', 'pos_sched_reminder_order_fk')->references('id')->on('restaurant_pos_scheduled_orders')->cascadeOnDelete();`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `app/Console/Commands/DispatchScheduledOrderReminders.php`
- `plugins/webkul/restaurant-pos/src/Models/ScheduledOrderReminder.php`

## `restaurant_pos_scheduled_orders`

- Defined/altered by: `database/migrations/tenant/2026_11_02_000000_create_restaurant_pos_scheduled_orders_tables.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->uuid('public_id')->unique();`
- `$table->foreignId('company_id')->constrained('companies')->restrictOnDelete();`
- `$table->foreignId('profile_id')->nullable()->constrained('restaurant_pos_profiles')->nullOnDelete();`
- `$table->foreignId('order_type_id')->constrained('restaurant_pos_order_types')->restrictOnDelete();`
- `$table->string('source_channel')->default('call_center');`
- `$table->string('customer_name');`
- `$table->string('customer_phone')->nullable();`
- `$table->unsignedBigInteger('table_id')->nullable();`
- `$table->string('table_name')->nullable();`
- `$table->unsignedSmallInteger('covers_count')->nullable();`
- `$table->timestamp('scheduled_at');`
- `$table->timestamp('release_at');`
- `$table->string('status')->default('scheduled');`
- `$table->json('payload');`
- `$table->decimal('total', 15, 4)->default(0);`
- `$table->unsignedBigInteger('version')->default(1);`
- `$table->uuid('edge_order_id')->nullable()->index();`
- `$table->text('rejection_reason')->nullable();`
- `$table->timestamp('released_at')->nullable();`
- `$table->timestamp('acknowledged_at')->nullable();`
- `$table->timestamp('cancelled_at')->nullable();`
- `$table->timestamps();`
- `$table->index(['company_id', 'status', 'release_at'], 'pos_scheduled_due_idx');`
- `$table->index(['company_id', 'scheduled_at'], 'pos_scheduled_calendar_idx');`

### Foreign-key links

- `company_id` -> `companies` with `->restrictOnDelete()`
- `profile_id` -> `restaurant_pos_profiles` with `->nullOnDelete()`
- `order_type_id` -> `restaurant_pos_order_types` with `->restrictOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/restaurant-pos/src/Models/ScheduledOrder.php`
- `plugins/webkul/restaurant-pos/src/RestaurantPosServiceProvider.php`

## `restaurant_pos_terminal_user_assignments`

- Defined/altered by: `database/migrations/tenant/2026_10_20_000000_create_restaurant_pos_terminals_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('terminal_id')->constrained('restaurant_pos_terminals')->cascadeOnDelete();`
- `$table->foreignId('user_id')->constrained('users')->cascadeOnDelete();`
- `$table->json('order_type_codes')->nullable();`
- `$table->json('source_channels')->nullable();`
- `$table->boolean('can_view_all')->default(false);`
- `$table->timestamps();`
- `$table->unique(['terminal_id', 'user_id'], 'pos_term_user_unique');`
- `$table->index(['user_id', 'terminal_id'], 'pos_user_term_index');`

### Foreign-key links

- `terminal_id` -> `restaurant_pos_terminals` with `->cascadeOnDelete()`
- `user_id` -> `users` with `->cascadeOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/restaurant-pos/src/Models/Terminal.php`
- `plugins/webkul/restaurant-pos/src/Models/TerminalUserAssignment.php`

## `restaurant_pos_terminals`

- Defined/altered by: `database/migrations/tenant/2026_10_20_000000_create_restaurant_pos_terminals_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->uuid('public_id')->unique();`
- `$table->foreignId('company_id')->constrained('companies')->restrictOnDelete();`
- `$table->foreignId('profile_id')->nullable()->constrained('restaurant_pos_profiles')->nullOnDelete();`
- `$table->foreignId('edge_device_id')->nullable()->constrained('edge_devices')->nullOnDelete();`
- `$table->string('code', 50);`
- `$table->string('name');`
- `$table->json('order_type_codes');`
- `$table->json('source_channels');`
- `$table->boolean('requires_user_assignment')->default(false);`
- `$table->boolean('is_active')->default(true);`
- `$table->json('settings')->nullable();`
- `$table->timestamps();`
- `$table->unique(['company_id', 'code']);`
- `$table->index(['company_id', 'is_active']);`

### Foreign-key links

- `company_id` -> `companies` with `->restrictOnDelete()`
- `profile_id` -> `restaurant_pos_profiles` with `->nullOnDelete()`
- `edge_device_id` -> `edge_devices` with `->nullOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/restaurant-pos/src/Http/Requests/SaveTerminalRequest.php`
- `plugins/webkul/restaurant-pos/src/Models/Terminal.php`
- `plugins/webkul/restaurant-pos/src/RestaurantPosServiceProvider.php`
- `plugins/webkul/restaurant-reports/src/Http/Requests/ReportPeriodRequest.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`

## `whatsapp_instances`

- Defined/altered by: `database/migrations/tenant/2026_11_02_000001_create_whatsapp_evolution_tables.php`

### Column, key, and index definitions

- `$table->uuid('id')->primary();`
- `$table->string('name')->index();`
- `$table->string('number');`
- `$table->string('instance_id')->nullable();`
- `$table->string('profile_picture_url')->nullable();`
- `$table->string('status')->nullable()->index();`
- `$table->boolean('reject_call')->default(false);`
- `$table->string('msg_call')->nullable();`
- `$table->boolean('groups_ignore')->default(false);`
- `$table->boolean('always_online')->default(false);`
- `$table->boolean('read_messages')->default(false);`
- `$table->boolean('read_status')->default(false);`
- `$table->boolean('sync_full_history')->default(false);`
- `$table->string('count')->nullable();`
- `$table->string('pairing_code')->nullable();`
- `$table->longText('qr_code')->nullable();`
- `$table->timestamp('qr_code_updated_at')->nullable();`
- `$table->timestamps();`
- `$table->softDeletes();`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly


## `whatsapp_messages`

- Defined/altered by: `database/migrations/tenant/2026_11_02_000001_create_whatsapp_evolution_tables.php`

### Column, key, and index definitions

- `$table->uuid('id')->primary();`
- `$table->foreignUuid('instance_id')->constrained('whatsapp_instances')->cascadeOnDelete();`
- `$table->string('message_id')->index();`
- `$table->string('remote_jid');`
- `$table->string('phone');`
- `$table->string('direction');`
- `$table->string('type')->default('text');`
- `$table->text('content')->nullable();`
- `$table->json('media')->nullable();`
- `$table->string('status')->default('pending')->index();`
- `$table->json('raw_payload')->nullable();`
- `$table->timestamp('sent_at')->nullable();`
- `$table->timestamp('delivered_at')->nullable();`
- `$table->timestamp('read_at')->nullable();`
- `$table->timestamps();`
- `$table->index(['instance_id', 'phone']);`
- `$table->index(['instance_id', 'created_at']);`
- `$table->index('direction');`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly


## `whatsapp_webhooks`

- Defined/altered by: `database/migrations/tenant/2026_11_02_000001_create_whatsapp_evolution_tables.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignUuid('instance_id')->nullable()->constrained('whatsapp_instances')->nullOnDelete();`
- `$table->string('event');`
- `$table->json('payload');`
- `$table->boolean('processed')->default(false);`
- `$table->text('error')->nullable();`
- `$table->integer('processing_time_ms')->nullable();`
- `$table->timestamps();`
- `$table->index(['event', 'processed']);`
- `$table->index('created_at');`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly


# Model map

## `CatalogPublication`

- File: `src/Models/CatalogPublication.php`
- Explicit table: `restaurant_pos_catalog_publications`
- Relationships:
  - `profile()` - BelongsTo -> Profile

## `ComboChoice`

- File: `src/Models/ComboChoice.php`
- Explicit table: `restaurant_pos_combo_choices`
- Relationships:
  - `group()` - BelongsTo -> ComboGroup via `combo_group_id`
  - `product()` - BelongsTo -> Product

## `ComboGroup`

- File: `src/Models/ComboGroup.php`
- Explicit table: `restaurant_pos_combo_groups`
- Relationships:
  - `menuItem()` - BelongsTo -> MenuItem
  - `choices()` - HasMany -> ComboChoice

## `Menu`

- File: `src/Models/Menu.php`
- Explicit table: `restaurant_pos_menus`
- Relationships:
  - `profile()` - BelongsTo -> Profile
  - `categories()` - HasMany -> MenuCategory

## `MenuCategory`

- File: `src/Models/MenuCategory.php`
- Explicit table: `restaurant_pos_menu_categories`
- Relationships:
  - `menu()` - BelongsTo -> Menu
  - `productCategory()` - BelongsTo -> Category via `product_category_id`
  - `items()` - HasMany -> MenuItem

## `MenuItem`

- File: `src/Models/MenuItem.php`
- Explicit table: `restaurant_pos_menu_items`
- Relationships:
  - `category()` - BelongsTo -> MenuCategory via `menu_category_id`
  - `product()` - BelongsTo -> Product
  - `modifierGroups()` - BelongsToMany -> ModifierGroup
  - `prices()` - HasMany -> MenuItemPrice
  - `comboGroups()` - HasMany -> ComboGroup

## `MenuItemPrice`

- File: `src/Models/MenuItemPrice.php`
- Explicit table: `restaurant_pos_menu_item_prices`
- Relationships:
  - `menuItem()` - BelongsTo -> MenuItem

## `ModifierGroup`

- File: `src/Models/ModifierGroup.php`
- Explicit table: `restaurant_pos_modifier_groups`
- Relationships:
  - `profile()` - BelongsTo -> Profile
  - `options()` - HasMany -> ModifierOption
  - `menuItems()` - BelongsToMany -> MenuItem

## `ModifierOption`

- File: `src/Models/ModifierOption.php`
- Explicit table: `restaurant_pos_modifier_options`
- Relationships:
  - `group()` - BelongsTo -> ModifierGroup via `modifier_group_id`
  - `product()` - BelongsTo -> Product
  - `nestedGroup()` - BelongsTo -> ModifierGroup via `nested_modifier_group_id`

## `OrderTracking`

- File: `src/Models/OrderTracking.php`
- Explicit table: `restaurant_pos_order_trackings`
- Relationships:
  - `orderType()` - BelongsTo -> OrderType
  - `events()` - HasMany -> OrderTrackingEvent via `tracking_id`

## `OrderTrackingEvent`

- File: `src/Models/OrderTrackingEvent.php`
- Explicit table: `restaurant_pos_order_tracking_events`
- Relationships:
  - `tracking()` - BelongsTo -> OrderTracking via `tracking_id`

## `OrderType`

- File: `src/Models/OrderType.php`
- Explicit table: `restaurant_pos_order_types`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `assignments()` - HasMany -> OrderTypeAssignment via `order_type_id`

## `OrderTypeAssignment`

- File: `src/Models/OrderTypeAssignment.php`
- Explicit table: `restaurant_pos_order_type_assignments`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `orderType()` - BelongsTo -> OrderType via `order_type_id`
  - `terminal()` - BelongsTo -> Terminal
  - `edgeDevice()` - BelongsTo -> EdgeDevice
  - `createdByUser()` - BelongsTo -> User via `created_by_user_id`

## `Profile`

- File: `src/Models/Profile.php`
- Explicit table: `restaurant_pos_profiles`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `publications()` - HasMany -> CatalogPublication
  - `menus()` - HasMany -> Menu
  - `modifierGroups()` - HasMany -> ModifierGroup

## `RestaurantInventoryConsumption`

- File: `src/Models/RestaurantInventoryConsumption.php`
- Explicit table: `restaurant_pos_inventory_consumptions`
- Relationships:
  - `product()` - BelongsTo -> Product via `product_id`
  - `rawProduct()` - BelongsTo -> Product via `raw_product_id`

## `RestaurantInventoryWaste`

- File: `src/Models/RestaurantInventoryWaste.php`
- Explicit table: `restaurant_pos_inventory_wastes`
- Relationships:
  - `product()` - BelongsTo -> Product

## `RestaurantRecipe`

- File: `src/Models/RestaurantRecipe.php`
- Explicit table: `restaurant_pos_recipes`
- Relationships:
  - `product()` - BelongsTo -> Product
  - `company()` - BelongsTo -> Company
  - `uom()` - BelongsTo -> UOM
  - `items()` - HasMany -> RestaurantRecipeItem via `recipe_id`

## `RestaurantRecipeItem`

- File: `src/Models/RestaurantRecipeItem.php`
- Explicit table: `restaurant_pos_recipe_items`
- Relationships:
  - `recipe()` - BelongsTo -> RestaurantRecipe via `recipe_id`
  - `rawProduct()` - BelongsTo -> Product via `raw_product_id`
  - `uom()` - BelongsTo -> UOM

## `ScheduledOrder`

- File: `src/Models/ScheduledOrder.php`
- Explicit table: `restaurant_pos_scheduled_orders`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `profile()` - BelongsTo -> Profile
  - `orderType()` - BelongsTo -> OrderType
  - `reminders()` - HasMany -> ScheduledOrderReminder

## `ScheduledOrderReminder`

- File: `src/Models/ScheduledOrderReminder.php`
- Explicit table: `restaurant_pos_scheduled_order_reminders`
- Relationships:
  - `scheduledOrder()` - BelongsTo -> ScheduledOrder

## `Terminal`

- File: `src/Models/Terminal.php`
- Explicit table: `restaurant_pos_terminals`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `profile()` - BelongsTo -> Profile
  - `edgeDevice()` - BelongsTo -> EdgeDevice
  - `users()` - BelongsToMany -> User
  - `userAssignments()` - HasMany -> TerminalUserAssignment
  - `orders()` - HasMany -> OrderTypeAssignment

## `TerminalUserAssignment`

- File: `src/Models/TerminalUserAssignment.php`
- Explicit table: `restaurant_pos_terminal_user_assignments`
- Relationships:
  - `terminal()` - BelongsTo -> Terminal
  - `user()` - BelongsTo -> User

