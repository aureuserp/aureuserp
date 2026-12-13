# shifts schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `cash_movements`

- Defined/altered by: `database/migrations/tenant/2026_09_25_100003_create_cash_movements_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->uuid('public_id')->unique();`
- `$table->unsignedBigInteger('company_id')->nullable()->index();`
- `$table->unsignedBigInteger('shift_id')->index();`
- `$table->unsignedBigInteger('vault_id')->index();`
- `$table->string('type', 32)->index();`
- `$table->decimal('amount', 18, 4);`
- `$table->string('reason_category', 100)->nullable();`
- `$table->text('description')->nullable();`
- `$table->unsignedBigInteger('user_id')->index();`
- `$table->unsignedBigInteger('authorized_by_id')->nullable();`
- `$table->timestamps();`
- `$table->foreign('shift_id')->references('id')->on('shifts')->cascadeOnDelete();`
- `$table->foreign('vault_id')->references('id')->on('shifts_vaults')->cascadeOnDelete();`

### Foreign-key links

- `shift_id` -> `shifts.id` with `->cascadeOnDelete()`
- `vault_id` -> `shifts_vaults.id` with `->cascadeOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`
- `plugins/webkul/shifts/src/Models/CashMovement.php`
- `plugins/webkul/shifts/src/ShiftsServiceProvider.php`

## `shift_reconciliations`

- Defined/altered by: `database/migrations/tenant/2026_09_25_100002_create_shift_reconciliations_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->unsignedBigInteger('shift_id')->unique();`
- `$table->decimal('opening_float', 18, 4)->default(0.0000);`
- `$table->decimal('cash_sales_total', 18, 4)->default(0.0000);`
- `$table->decimal('cash_returns_total', 18, 4)->default(0.0000);`
- `$table->decimal('cash_in_total', 18, 4)->default(0.0000);`
- `$table->decimal('cash_out_total', 18, 4)->default(0.0000);`
- `$table->decimal('expected_cash_in_drawer', 18, 4)->default(0.0000);`
- `$table->decimal('actual_counted_cash', 18, 4)->default(0.0000);`
- `$table->decimal('cash_variance', 18, 4)->default(0.0000);`
- `$table->decimal('card_sales_total', 18, 4)->default(0.0000);`
- `$table->decimal('other_sales_total', 18, 4)->default(0.0000);`
- `$table->decimal('gross_sales_total', 18, 4)->default(0.0000);`
- `$table->decimal('net_sales_total', 18, 4)->default(0.0000);`
- `$table->decimal('total_tax_collected', 18, 4)->default(0.0000);`
- `$table->decimal('total_discounts_given', 18, 4)->default(0.0000);`
- `$table->integer('total_orders_count')->default(0);`
- `$table->integer('voided_orders_count')->default(0);`
- `$table->json('cash_denominations')->nullable();`
- `$table->text('variance_reason')->nullable();`
- `$table->unsignedBigInteger('approved_by_user_id')->nullable();`
- `$table->timestamps();`
- `$table->foreign('shift_id')->references('id')->on('shifts')->cascadeOnDelete();`

### Foreign-key links

- `shift_id` -> `shifts.id` with `->cascadeOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `plugins/webkul/restaurant-reports/src/Filament/Pages/ShiftAuditReport.php`
- `plugins/webkul/restaurant-reports/src/Filament/Widgets/ShiftVariancesTableWidget.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`
- `plugins/webkul/shifts/src/Models/ShiftReconciliation.php`
- `plugins/webkul/shifts/src/ShiftsServiceProvider.php`

## `shifts`

- Defined/altered by: `database/migrations/tenant/2026_09_25_100001_create_shifts_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->uuid('public_id')->unique();`
- `$table->unsignedBigInteger('company_id')->nullable()->index();`
- `$table->string('shift_number', 100)->unique();`
- `$table->unsignedBigInteger('user_id')->index();`
- `$table->unsignedBigInteger('vault_id')->index();`
- `$table->decimal('opening_float', 18, 4)->default(0.0000);`
- `$table->string('status', 32)->default('OPEN')->index();`
- `$table->timestamp('opened_at')->useCurrent();`
- `$table->timestamp('closed_at')->nullable();`
- `$table->unsignedBigInteger('closed_by_user_id')->nullable();`
- `$table->text('notes')->nullable();`
- `$table->timestamps();`
- `$table->foreign('vault_id')->references('id')->on('shifts_vaults')->cascadeOnDelete();`
- `$table->index(['user_id', 'status']);`

### Foreign-key links

- `vault_id` -> `shifts_vaults.id` with `->cascadeOnDelete()`

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `plugins/webkul/restaurant-reports/src/Filament/Widgets/RestaurantStatsOverviewWidget.php`
- `plugins/webkul/restaurant-reports/src/Services/RestaurantOperationalReport.php`
- `plugins/webkul/shifts/src/Filament/Resources/ShiftResource.php`
- `plugins/webkul/shifts/src/Filament/Resources/ShiftResource/Tables/ShiftsTable.php`
- `plugins/webkul/shifts/src/Filament/Resources/VaultResource.php`
- `plugins/webkul/shifts/src/Filament/Resources/VaultResource/Schemas/VaultForm.php`
- `plugins/webkul/shifts/src/Filament/Resources/VaultResource/Tables/VaultsTable.php`
- `plugins/webkul/shifts/src/Models/Shift.php`
- `plugins/webkul/shifts/src/Models/Vault.php`
- `plugins/webkul/shifts/src/Policies/ShiftPolicy.php`
- `plugins/webkul/shifts/src/Policies/VaultPolicy.php`
- `plugins/webkul/shifts/src/ShiftsPlugin.php`
- `plugins/webkul/shifts/src/ShiftsServiceProvider.php`
- `plugins/webkul/support/src/Enums/NavigationGroup.php`

## `shifts_vaults`

- Defined/altered by: `database/migrations/tenant/2026_09_25_100000_create_shifts_vaults_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->uuid('public_id')->unique();`
- `$table->unsignedBigInteger('company_id')->nullable()->index();`
- `$table->string('name');`
- `$table->string('code', 50)->nullable()->index();`
- `$table->string('type', 32)->default('CASH_DRAWER')->index();`
- `$table->boolean('is_active')->default(true);`
- `$table->text('description')->nullable();`
- `$table->timestamps();`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `app/Actions/Edge/ProcessSyncInboxEvents.php`
- `plugins/webkul/shifts/src/Models/Vault.php`
- `plugins/webkul/shifts/src/ShiftsServiceProvider.php`

# Model map

## `CashMovement`

- File: `src/Models/CashMovement.php`
- Explicit table: `cash_movements`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `shift()` - BelongsTo -> Shift
  - `vault()` - BelongsTo -> Vault
  - `user()` - BelongsTo -> User
  - `authorizedBy()` - BelongsTo -> User via `authorized_by_id`

## `Shift`

- File: `src/Models/Shift.php`
- Explicit table: `shifts`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `user()` - BelongsTo -> User
  - `closedByUser()` - BelongsTo -> User via `closed_by_user_id`
  - `vault()` - BelongsTo -> Vault
  - `movements()` - HasMany -> CashMovement
  - `reconciliation()` - HasOne -> ShiftReconciliation

## `ShiftReconciliation`

- File: `src/Models/ShiftReconciliation.php`
- Explicit table: `shift_reconciliations`
- Relationships:
  - `shift()` - BelongsTo -> Shift
  - `approvedByUser()` - BelongsTo -> User via `approved_by_user_id`

## `Vault`

- File: `src/Models/Vault.php`
- Explicit table: `shifts_vaults`
- Relationships:
  - `company()` - BelongsTo -> Company
  - `shifts()` - HasMany -> Shift
  - `cashMovements()` - HasMany -> CashMovement

