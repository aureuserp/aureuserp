# restaurant-tables schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `restaurant_floors`

- Defined/altered by: `database/migrations/tenant/2026_09_23_110000_create_restaurant_floors_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();`
- `$table->string('code');`
- `$table->string('name');`
- `$table->unsignedInteger('sort')->default(0);`
- `$table->boolean('is_active')->default(true);`
- `$table->timestamps();`
- `$table->unique(['company_id', 'code']);`

### Foreign-key links

- `company_id` -> `companies` with `->cascadeOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`
- `plugins/webkul/restaurant-tables/src/Http/Requests/SaveFloorRequest.php`
- `plugins/webkul/restaurant-tables/src/Models/Floor.php`
- `plugins/webkul/restaurant-tables/src/RestaurantTablesServiceProvider.php`

## `restaurant_reservations`

- Defined/altered by: `database/migrations/tenant/2026_09_23_110002_create_restaurant_reservations_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->uuid('uuid')->unique();`
- `$table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();`
- `$table->foreignId('table_id')->nullable()->constrained('restaurant_tables')->nullOnDelete();`
- `$table->string('guest_name');`
- `$table->string('guest_phone')->nullable();`
- `$table->unsignedSmallInteger('party_size');`
- `$table->timestamp('starts_at');`
- `$table->timestamp('ends_at');`
- `$table->string('status')->default('pending');`
- `$table->decimal('deposit_amount', 15, 4)->default(0);`
- `$table->text('notes')->nullable();`
- `$table->timestamps();`
- `$table->index(['company_id', 'starts_at', 'ends_at']);`

### Foreign-key links

- `company_id` -> `companies` with `->cascadeOnDelete()`
- `table_id` -> `restaurant_tables` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`
- `plugins/webkul/restaurant-tables/src/Models/Reservation.php`
- `plugins/webkul/restaurant-tables/src/RestaurantTablesServiceProvider.php`

## `restaurant_table_session_projections`

- Defined/altered by: `database/migrations/tenant/2026_09_23_110003_create_restaurant_table_session_projections_table.php`, `database/migrations/tenant/2026_10_30_081121_add_operational_indexes_to_restaurant_table_session_projections.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->uuid('edge_session_id')->unique();`
- `$table->foreignId('table_id')->constrained('restaurant_tables')->cascadeOnDelete();`
- `$table->uuid('edge_order_id')->nullable()->index();`
- `$table->string('waiter_reference')->nullable();`
- `$table->unsignedSmallInteger('guest_count')->default(1);`
- `$table->string('status');`
- `$table->unsignedBigInteger('version');`
- `$table->json('payload')->nullable();`
- `$table->timestamp('source_updated_at');`
- `$table->timestamp('last_synced_at');`
- `$table->timestamps();`
- `$table->index(['table_id', 'status'], 'table_sessions_table_status_index');`
- `$table->index(['status', 'source_updated_at'], 'table_sessions_status_updated_index');`
- `$table->index('last_synced_at', 'table_sessions_last_synced_index');`

### Foreign-key links

- `table_id` -> `restaurant_tables` with `->cascadeOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`
- `plugins/webkul/restaurant-tables/src/Models/TableSessionProjection.php`
- `plugins/webkul/restaurant-tables/src/RestaurantTablesServiceProvider.php`

## `restaurant_tables`

- Defined/altered by: `database/migrations/tenant/2026_09_23_110001_create_restaurant_tables_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('floor_id')->constrained('restaurant_floors')->cascadeOnDelete();`
- `$table->uuid('locator')->unique();`
- `$table->string('code');`
- `$table->string('name');`
- `$table->unsignedSmallInteger('capacity')->default(1);`
- `$table->string('shape')->default('square');`
- `$table->json('position')->nullable();`
- `$table->boolean('is_active')->default(true);`
- `$table->timestamps();`
- `$table->unique(['floor_id', 'code']);`

### Foreign-key links

- `floor_id` -> `restaurant_floors` with `->cascadeOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`
- `plugins/webkul/restaurant-tables/src/Http/Requests/SaveReservationRequest.php`
- `plugins/webkul/restaurant-tables/src/Http/Requests/SaveTableRequest.php`
- `plugins/webkul/restaurant-tables/src/Http/Requests/SyncTableSessionsRequest.php`
- `plugins/webkul/restaurant-tables/src/Models/RestaurantTable.php`
- `plugins/webkul/restaurant-tables/src/Policies/FloorPolicy.php`
- `plugins/webkul/restaurant-tables/src/Policies/ReservationPolicy.php`
- `plugins/webkul/restaurant-tables/src/Policies/RestaurantTablePolicy.php`
- `plugins/webkul/restaurant-tables/src/Policies/TableSessionProjectionPolicy.php`
- `plugins/webkul/restaurant-tables/src/Policies/WaitlistEntryPolicy.php`
- `plugins/webkul/restaurant-tables/src/RestaurantTablesServiceProvider.php`

## `restaurant_waitlist_entries`

- Defined/altered by: `database/migrations/tenant/2026_10_30_101933_create_restaurant_waitlist_entries_table.php`, `database/migrations/tenant/2026_10_30_101939_create_restaurant_waitlist_entries_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->timestamps();`
- `$table->uuid('public_id')->unique()->after('id');`
- `$table->foreignId('company_id')->after('public_id')->constrained('companies')->cascadeOnDelete();`
- `$table->foreignId('table_id')->nullable()->after('company_id')->constrained('restaurant_tables')->nullOnDelete();`
- `$table->string('guest_name')->after('table_id');`
- `$table->string('guest_phone', 50)->nullable()->after('guest_name');`
- `$table->unsignedSmallInteger('party_size')->after('guest_phone');`
- `$table->timestamp('requested_at')->after('party_size');`
- `$table->unsignedSmallInteger('estimated_wait_minutes')->nullable()->after('requested_at');`
- `$table->string('status')->default('waiting')->after('estimated_wait_minutes');`
- `$table->text('notes')->nullable()->after('status');`
- `$table->unsignedBigInteger('version')->default(1)->after('notes');`
- `$table->timestamp('notified_at')->nullable()->after('version');`
- `$table->timestamp('seated_at')->nullable()->after('notified_at');`
- `$table->timestamp('cancelled_at')->nullable()->after('seated_at');`
- `$table->index(['company_id', 'status', 'requested_at'], 'waitlist_company_status_requested_index');`
- `$table->index(['table_id', 'status'], 'waitlist_table_status_index');`
- `$table->id();`
- `$table->uuid('public_id')->unique();`
- `$table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();`
- `$table->foreignId('table_id')->nullable()->constrained('restaurant_tables')->nullOnDelete();`
- `$table->string('guest_name');`
- `$table->string('guest_phone', 50)->nullable();`
- `$table->unsignedSmallInteger('party_size');`
- `$table->timestamp('requested_at');`
- `$table->unsignedSmallInteger('estimated_wait_minutes')->nullable();`
- `$table->string('status')->default('waiting');`
- `$table->text('notes')->nullable();`
- `$table->unsignedBigInteger('version')->default(1);`
- `$table->timestamp('notified_at')->nullable();`
- `$table->timestamp('seated_at')->nullable();`
- `$table->timestamp('cancelled_at')->nullable();`
- `$table->timestamps();`
- `$table->index(['company_id', 'status', 'requested_at'], 'waitlist_company_status_requested_index');`
- `$table->index(['table_id', 'status'], 'waitlist_table_status_index');`

### Foreign-key links

- `company_id` -> `companies` with `->cascadeOnDelete()`
- `table_id` -> `restaurant_tables` with `->nullOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/restaurant-tables/src/Models/WaitlistEntry.php`
- `plugins/webkul/restaurant-tables/src/RestaurantTablesServiceProvider.php`

# Model map

## `Floor`

- File: `src/Models/Floor.php`
- Explicit table: `restaurant_floors`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `tables()` - HasMany -> RestaurantTable

## `Reservation`

- File: `src/Models/Reservation.php`
- Explicit table: `restaurant_reservations`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `table()` - BelongsTo -> RestaurantTable

## `RestaurantTable`

- File: `src/Models/RestaurantTable.php`
- Explicit table: `restaurant_tables`
- Relationships:
  - `floor()` - BelongsTo -> Floor
  - `reservations()` - HasMany -> Reservation via `table_id`

## `TableSessionProjection`

- File: `src/Models/TableSessionProjection.php`
- Explicit table: `restaurant_table_session_projections`
- Relationships:
  - `table()` - BelongsTo -> RestaurantTable via `table_id`

## `WaitlistEntry`

- File: `src/Models/WaitlistEntry.php`
- Explicit table: `restaurant_waitlist_entries`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `table()` - BelongsTo -> RestaurantTable via `table_id`

