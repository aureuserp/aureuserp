# delivery schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `delivery_channels`

- Defined/altered by: `database/migrations/tenant/2026_09_23_120002_create_delivery_channels_table.php`, `database/migrations/tenant/2026_09_23_120005_encrypt_delivery_channel_configuration.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();`
- `$table->string('provider');`
- `$table->string('external_store_id');`
- `$table->json('configuration')->nullable();`
- `$table->boolean('is_active')->default(true);`
- `$table->timestamps();`
- `$table->unique(['provider', 'external_store_id']);`
- `$table->text('configuration')->nullable()->change();`
- `$table->json('configuration')->nullable()->change();`

### Foreign-key links

- `company_id` -> `companies` with `->cascadeOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `plugins/webkul/delivery/src/DeliveryServiceProvider.php`
- `plugins/webkul/delivery/src/Http/Requests/SaveChannelRequest.php`
- `plugins/webkul/delivery/src/Models/Channel.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`

## `delivery_drivers`

- Defined/altered by: `database/migrations/tenant/2026_09_23_120001_create_delivery_drivers_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();`
- `$table->string('name');`
- `$table->string('phone')->nullable();`
- `$table->string('external_reference')->nullable();`
- `$table->string('status')->default('available');`
- `$table->boolean('is_active')->default(true);`
- `$table->timestamps();`
- `$table->unique(['company_id', 'external_reference']);`

### Foreign-key links

- `company_id` -> `companies` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/delivery/src/DeliveryServiceProvider.php`
- `plugins/webkul/delivery/src/Http/Requests/SaveDriverRequest.php`
- `plugins/webkul/delivery/src/Http/Requests/SyncTasksRequest.php`
- `plugins/webkul/delivery/src/Models/Driver.php`
- `plugins/webkul/delivery/src/Services/DeliveryReport.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`

## `delivery_external_orders`

- Defined/altered by: `database/migrations/tenant/2026_09_23_120003_create_delivery_external_orders_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('channel_id')->constrained('delivery_channels')->cascadeOnDelete();`
- `$table->string('external_order_id');`
- `$table->uuid('edge_order_id')->nullable();`
- `$table->string('status')->default('pending_review');`
- `$table->json('payload');`
- `$table->json('mapping_errors')->nullable();`
- `$table->timestamp('received_at');`
- `$table->timestamp('acknowledged_at')->nullable();`
- `$table->timestamps();`
- `$table->unique(['channel_id', 'external_order_id']);`

### Foreign-key links

- `channel_id` -> `delivery_channels` with `->cascadeOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `plugins/webkul/delivery/src/DeliveryServiceProvider.php`
- `plugins/webkul/delivery/src/Models/ExternalOrder.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`

## `delivery_runs`

- Defined/altered by: `database/migrations/tenant/2026_11_02_214525_create_delivery_runs_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->uuid('edge_run_id')->nullable()->unique();`
- `$table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();`
- `$table->foreignId('driver_id')->constrained('delivery_drivers')->restrictOnDelete();`
- `$table->string('status')->default('preparing');`
- `$table->timestamp('departed_at')->nullable();`
- `$table->timestamp('completed_at')->nullable();`
- `$table->timestamps();`
- `$table->index(['company_id', 'status', 'departed_at'], 'delivery_runs_company_status_date_idx');`

### Foreign-key links

- `company_id` -> `companies` with `->cascadeOnDelete()`
- `driver_id` -> `delivery_drivers` with `->restrictOnDelete()`

### Code touching this table directly

- `plugins/webkul/delivery/src/DeliveryServiceProvider.php`
- `plugins/webkul/delivery/src/Models/DeliveryRun.php`

## `delivery_task_projections`

- Defined/altered by: `database/migrations/tenant/2026_09_23_120004_create_delivery_task_projections_table.php`, `database/migrations/tenant/2026_11_02_212637_add_operational_fields_to_delivery_task_projections_table.php`, `database/migrations/tenant/2026_11_02_214525_create_delivery_runs_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->uuid('edge_task_id')->unique();`
- `$table->uuid('edge_order_id')->index();`
- `$table->foreignId('driver_id')->nullable()->constrained('delivery_drivers')->nullOnDelete();`
- `$table->string('status');`
- `$table->unsignedBigInteger('version');`
- `$table->decimal('latitude', 10, 7)->nullable();`
- `$table->decimal('longitude', 10, 7)->nullable();`
- `$table->json('payload')->nullable();`
- `$table->timestamp('source_updated_at');`
- `$table->timestamp('last_synced_at');`
- `$table->timestamps();`
- `$table->foreignId('company_id')->nullable()->after('edge_order_id')->constrained('companies')->nullOnDelete();`
- `$table->foreignId('zone_id')->nullable()->after('company_id')->constrained('delivery_zones')->nullOnDelete();`
- `$table->string('order_number')->nullable()->after('edge_order_id')->index();`
- `$table->decimal('delivery_fee', 12, 4)->default(0)->after('status');`
- `$table->decimal('cod_amount', 12, 4)->default(0)->after('delivery_fee');`
- `$table->timestamp('assigned_at')->nullable()->after('source_updated_at');`
- `$table->timestamp('dispatched_at')->nullable()->after('assigned_at');`
- `$table->timestamp('delivered_at')->nullable()->after('dispatched_at');`
- `$table->timestamp('failed_at')->nullable()->after('delivered_at');`
- `$table->timestamp('cancelled_at')->nullable()->after('failed_at');`
- `$table->timestamp('cod_settled_at')->nullable()->after('cancelled_at');`
- `$table->index(['company_id', 'status', 'source_updated_at'], 'delivery_tasks_company_status_date_idx');`
- `$table->foreignId('run_id')->nullable()->after('zone_id')->constrained('delivery_runs')->nullOnDelete();`

### Foreign-key links

- `driver_id` -> `delivery_drivers` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `zone_id` -> `delivery_zones` with `->nullOnDelete()`
- `run_id` -> `delivery_runs` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/delivery/src/DeliveryServiceProvider.php`
- `plugins/webkul/delivery/src/Models/TaskProjection.php`
- `plugins/webkul/delivery/src/Services/DeliveryReport.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`

## `delivery_zones`

- Defined/altered by: `database/migrations/tenant/2026_09_23_120000_create_delivery_zones_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();`
- `$table->string('name');`
- `$table->json('geometry')->nullable();`
- `$table->decimal('delivery_fee', 15, 4)->default(0);`
- `$table->decimal('minimum_order', 15, 4)->default(0);`
- `$table->boolean('is_active')->default(true);`
- `$table->timestamps();`

### Foreign-key links

- `company_id` -> `companies` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/delivery/src/DeliveryServiceProvider.php`
- `plugins/webkul/delivery/src/Http/Requests/SyncTasksRequest.php`
- `plugins/webkul/delivery/src/Models/Zone.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`

# Model map

## `Channel`

- File: `src/Models/Channel.php`
- Explicit table: `delivery_channels`
- Relationships:
  - `externalOrders()` - HasMany -> ExternalOrder

## `DeliveryRun`

- File: `src/Models/DeliveryRun.php`
- Explicit table: `delivery_runs`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `driver()` - BelongsTo -> Driver
  - `tasks()` - HasMany -> TaskProjection via `run_id`

## `Driver`

- File: `src/Models/Driver.php`
- Explicit table: `delivery_drivers`
- Relationships:
  - `company()` - BelongsTo -> Company

## `ExternalOrder`

- File: `src/Models/ExternalOrder.php`
- Explicit table: `delivery_external_orders`
- Relationships:
  - `channel()` - BelongsTo -> Channel

## `TaskProjection`

- File: `src/Models/TaskProjection.php`
- Explicit table: `delivery_task_projections`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `zone()` - BelongsTo -> Zone
  - `driver()` - BelongsTo -> Driver
  - `run()` - BelongsTo -> DeliveryRun via `run_id`

## `Zone`

- File: `src/Models/Zone.php`
- Explicit table: `delivery_zones`
- Relationships:
  - `company()` - BelongsTo -> Company

