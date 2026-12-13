# qr-ordering schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `qr_ordering_channels`

- Defined/altered by: `database/migrations/tenant/2026_09_23_140000_create_qr_ordering_channels_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('profile_id')->constrained('restaurant_pos_profiles')->cascadeOnDelete();`
- `$table->string('slug')->unique();`
- `$table->string('name');`
- `$table->string('mode')->default('browse_and_order');`
- `$table->boolean('requires_table_token')->default(false);`
- `$table->boolean('is_active')->default(true);`
- `$table->json('settings')->nullable();`
- `$table->timestamps();`

### Foreign-key links

- `profile_id` -> `restaurant_pos_profiles` with `->cascadeOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/qr-ordering/src/Http/Requests/SaveChannelRequest.php`
- `plugins/webkul/qr-ordering/src/Models/Channel.php`
- `plugins/webkul/qr-ordering/src/QrOrderingServiceProvider.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`

## `qr_ordering_guest_sessions`

- Defined/altered by: `database/migrations/tenant/2026_09_23_140001_create_qr_ordering_guest_sessions_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->uuid('public_id')->unique();`
- `$table->foreignId('channel_id')->constrained('qr_ordering_channels')->cascadeOnDelete();`
- `$table->char('token_hash', 64)->unique();`
- `$table->string('table_reference')->nullable();`
- `$table->timestamp('expires_at');`
- `$table->timestamp('last_seen_at')->nullable();`
- `$table->timestamp('revoked_at')->nullable();`
- `$table->json('metadata')->nullable();`
- `$table->timestamps();`
- `$table->index(['channel_id', 'expires_at']);`

### Foreign-key links

- `channel_id` -> `qr_ordering_channels` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/qr-ordering/src/Models/GuestSession.php`
- `plugins/webkul/qr-ordering/src/QrOrderingServiceProvider.php`

## `qr_ordering_order_intents`

- Defined/altered by: `database/migrations/tenant/2026_09_23_140002_create_qr_ordering_order_intents_table.php`, `database/migrations/tenant/2026_10_20_184640_add_payment_lifecycle_to_qr_ordering_order_intents_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->uuid('public_id')->unique();`
- `$table->foreignId('channel_id')->constrained('qr_ordering_channels')->cascadeOnDelete();`
- `$table->foreignId('guest_session_id')->nullable()->constrained('qr_ordering_guest_sessions')->nullOnDelete();`
- `$table->string('idempotency_key');`
- `$table->char('request_hash', 64);`
- `$table->string('status')->default('pending_edge');`
- `$table->unsignedBigInteger('catalog_version');`
- `$table->decimal('total', 15, 4);`
- `$table->json('payload');`
- `$table->uuid('edge_order_id')->nullable()->index();`
- `$table->unsignedBigInteger('version')->default(1);`
- `$table->text('rejection_reason')->nullable();`
- `$table->timestamp('submitted_at');`
- `$table->timestamp('acknowledged_at')->nullable();`
- `$table->timestamps();`
- `$table->unique(['channel_id', 'idempotency_key']);`
- `$table->index(['status', 'submitted_at']);`
- `$table->string('source_channel')->default('online_qr')->after('status');`
- `$table->string('payment_status')->default('unpaid')->after('source_channel');`
- `$table->string('payment_method')->nullable()->after('payment_status');`
- `$table->string('payment_reference')->nullable()->unique()->after('payment_method');`
- `$table->timestamp('paid_at')->nullable()->after('payment_reference');`
- `$table->index(['payment_status', 'status', 'submitted_at'], 'qr_intents_payment_dispatch_idx');`

### Foreign-key links

- `channel_id` -> `qr_ordering_channels` with `->cascadeOnDelete()`
- `guest_session_id` -> `qr_ordering_guest_sessions` with `->nullOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `app/Actions/Edge/PullSyncUpdates.php`
- `plugins/webkul/qr-ordering/src/Models/OrderIntent.php`
- `plugins/webkul/qr-ordering/src/QrOrderingServiceProvider.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`

# Model map

## `Channel`

- File: `src/Models/Channel.php`
- Explicit table: `qr_ordering_channels`
- Relationships:
  - `profile()` - BelongsTo -> Profile
  - `guestSessions()` - HasMany -> GuestSession
  - `orderIntents()` - HasMany -> OrderIntent

## `GuestSession`

- File: `src/Models/GuestSession.php`
- Explicit table: `qr_ordering_guest_sessions`
- Relationships:
  - `channel()` - BelongsTo -> Channel
  - `orderIntents()` - HasMany -> OrderIntent

## `OrderIntent`

- File: `src/Models/OrderIntent.php`
- Explicit table: `qr_ordering_order_intents`
- Relationships:
  - `channel()` - BelongsTo -> Channel
  - `guestSession()` - BelongsTo -> GuestSession

