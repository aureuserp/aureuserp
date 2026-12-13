# restaurant-kds schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `restaurant_kds_routing_rules`

- Defined/altered by: `database/migrations/tenant/2026_09_23_130001_create_restaurant_kds_routing_rules_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('station_id')->constrained('restaurant_kds_stations')->cascadeOnDelete();`
- `$table->foreignId('product_id')->nullable()->constrained('products_products')->cascadeOnDelete();`
- `$table->foreignId('product_category_id')->nullable()->constrained('products_categories')->cascadeOnDelete();`
- `$table->string('order_type')->nullable();`
- `$table->unsignedInteger('priority')->default(0);`
- `$table->boolean('is_active')->default(true);`
- `$table->timestamps();`

### Foreign-key links

- `station_id` -> `restaurant_kds_stations` with `->cascadeOnDelete()`
- `product_id` -> `products_products` with `->cascadeOnDelete()`
- `product_category_id` -> `products_categories` with `->cascadeOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/restaurant-kds/src/Actions/SaveStation.php`
- `plugins/webkul/restaurant-kds/src/Models/RoutingRule.php`
- `plugins/webkul/restaurant-kds/src/RestaurantKdsServiceProvider.php`

## `restaurant_kds_stations`

- Defined/altered by: `database/migrations/tenant/2026_09_23_130000_create_restaurant_kds_stations_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('profile_id')->constrained('restaurant_pos_profiles')->cascadeOnDelete();`
- `$table->string('code');`
- `$table->string('name');`
- `$table->string('display_mode')->default('station');`
- `$table->unsignedInteger('target_seconds')->default(600);`
- `$table->json('settings')->nullable();`
- `$table->boolean('is_active')->default(true);`
- `$table->unsignedInteger('sort')->default(0);`
- `$table->timestamps();`
- `$table->unique(['profile_id', 'code']);`

### Foreign-key links

- `profile_id` -> `restaurant_pos_profiles` with `->cascadeOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/restaurant-kds/src/Actions/SaveStation.php`
- `plugins/webkul/restaurant-kds/src/Http/Requests/SaveStationRequest.php`
- `plugins/webkul/restaurant-kds/src/Http/Requests/SyncTicketsRequest.php`
- `plugins/webkul/restaurant-kds/src/Models/Station.php`
- `plugins/webkul/restaurant-kds/src/RestaurantKdsServiceProvider.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`

## `restaurant_kds_ticket_projections`

- Defined/altered by: `database/migrations/tenant/2026_09_23_130002_create_restaurant_kds_ticket_projections_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->uuid('edge_ticket_id')->unique();`
- `$table->uuid('edge_order_id');`
- `$table->foreignId('station_id')->constrained('restaurant_kds_stations')->cascadeOnDelete();`
- `$table->string('status');`
- `$table->unsignedSmallInteger('priority')->default(0);`
- `$table->unsignedBigInteger('version');`
- `$table->json('payload')->nullable();`
- `$table->timestamp('source_created_at');`
- `$table->timestamp('source_updated_at');`
- `$table->timestamp('last_synced_at');`
- `$table->timestamps();`
- `$table->index(['station_id', 'status', 'source_updated_at'], 'restaurant_kds_live_board');`

### Foreign-key links

- `station_id` -> `restaurant_kds_stations` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-kds/src/Models/TicketProjection.php`
- `plugins/webkul/restaurant-kds/src/RestaurantKdsServiceProvider.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`

# Model map

## `RoutingRule`

- File: `src/Models/RoutingRule.php`
- Explicit table: `restaurant_kds_routing_rules`
- Relationships:
  - `station()` - BelongsTo -> Station
  - `product()` - BelongsTo -> Product
  - `productCategory()` - BelongsTo -> Category via `product_category_id`

## `Station`

- File: `src/Models/Station.php`
- Explicit table: `restaurant_kds_stations`
- Relationships:
  - `profile()` - BelongsTo -> Profile
  - `routingRules()` - HasMany -> RoutingRule
  - `tickets()` - HasMany -> TicketProjection

## `TicketProjection`

- File: `src/Models/TicketProjection.php`
- Explicit table: `restaurant_kds_ticket_projections`
- Relationships:
  - `station()` - BelongsTo -> Station

