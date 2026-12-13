# maintenance schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `maintenance_equipment_categories`

- Defined/altered by: `database/migrations/tenant/2026_05_18_000001_create_maintenance_equipment_categories_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->text('note')->nullable();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('technician_user_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`
- `technician_user_id` -> `users` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/maintenance/src/MaintenanceServiceProvider.php`
- `plugins/webkul/maintenance/src/Models/EquipmentCategory.php`

## `maintenance_equipments`

- Defined/altered by: `database/migrations/tenant/2026_05_18_000004_create_maintenance_equipments_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('partner_ref')->nullable();`
- `$table->string('location')->nullable();`
- `$table->string('model')->nullable();`
- `$table->string('serial_no')->nullable();`
- `$table->date('effective_date');`
- `$table->date('warranty_date')->nullable();`
- `$table->date('assigned_at')->nullable();`
- `$table->date('scraped_at')->nullable();`
- `$table->string('name');`
- `$table->text('note')->nullable();`
- `$table->double('cost')->nullable();`
- `$table->integer('maintenance_count')->nullable();`
- `$table->integer('maintenance_open_count')->nullable();`
- `$table->integer('expected_mtbf')->nullable();`
- `$table->foreignId('category_id') ->nullable() ->constrained('maintenance_equipment_categories') ->nullOnDelete();`
- `$table->foreignId('partner_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('owner_user_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('maintenance_team_id') ->nullable() ->constrained('maintenance_teams') ->nullOnDelete();`
- `$table->foreignId('technician_user_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `category_id` -> `maintenance_equipment_categories` with `->nullOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `owner_user_id` -> `users` with `->nullOnDelete()`
- `maintenance_team_id` -> `maintenance_teams` with `->nullOnDelete()`
- `technician_user_id` -> `users` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/maintenance/src/MaintenanceServiceProvider.php`
- `plugins/webkul/maintenance/src/Models/Equipment.php`

## `maintenance_requests`

- Defined/altered by: `database/migrations/tenant/2026_05_18_000005_create_maintenance_requests_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('priority')->nullable();`
- `$table->string('maintenance_type')->nullable();`
- `$table->boolean('recurring_maintenance')->nullable();`
- `$table->integer('repeat_interval')->nullable();`
- `$table->string('repeat_unit')->nullable();`
- `$table->string('repeat_type')->nullable();`
- `$table->date('repeat_until')->nullable();`
- `$table->double('duration')->nullable();`
- `$table->date('requested_at')->nullable();`
- `$table->date('closed_at')->nullable();`
- `$table->timestamp('scheduled_at')->nullable();`
- `$table->text('description')->nullable();`
- `$table->string('instruction_type')->nullable();`
- `$table->string('instruction_pdf')->nullable();`
- `$table->string('instruction_google_slide')->nullable();`
- `$table->text('instruction_text')->nullable();`
- `$table->foreignId('equipment_id') ->nullable() ->constrained('maintenance_equipments') ->restrictOnDelete();`
- `$table->foreignId('stage_id') ->nullable() ->constrained('maintenance_stages') ->restrictOnDelete();`
- `$table->foreignId('category_id') ->nullable() ->constrained('maintenance_equipment_categories') ->nullOnDelete();`
- `$table->foreignId('user_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('maintenance_team_id') ->constrained('maintenance_teams') ->restrictOnDelete();`
- `$table->foreignId('company_id') ->comment('Company') ->constrained('companies') ->restrictOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `equipment_id` -> `maintenance_equipments` with `->restrictOnDelete()`
- `stage_id` -> `maintenance_stages` with `->restrictOnDelete()`
- `category_id` -> `maintenance_equipment_categories` with `->nullOnDelete()`
- `user_id` -> `users` with `->nullOnDelete()`
- `maintenance_team_id` -> `maintenance_teams` with `->restrictOnDelete()`
- `company_id` -> `companies` with `->restrictOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/maintenance/src/MaintenanceServiceProvider.php`
- `plugins/webkul/maintenance/src/Models/MaintenanceRequest.php`

## `maintenance_stages`

- Defined/altered by: `database/migrations/tenant/2026_05_18_000002_create_maintenance_stages_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->integer('sort')->nullable();`
- `$table->string('name');`
- `$table->boolean('done')->nullable();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/maintenance/src/MaintenanceServiceProvider.php`
- `plugins/webkul/maintenance/src/Models/Stage.php`

## `maintenance_team_users`

- Defined/altered by: `database/migrations/tenant/2026_05_18_000006_create_maintenance_team_users_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->foreignId('team_id') ->constrained('maintenance_teams') ->cascadeOnDelete();`
- `$table->foreignId('user_id') ->constrained('users') ->cascadeOnDelete();`
- `$table->unique(['team_id', 'user_id']);`
- `$table->timestamps();`

### Foreign-key links

- `team_id` -> `maintenance_teams` with `->cascadeOnDelete()`
- `user_id` -> `users` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/maintenance/src/MaintenanceServiceProvider.php`
- `plugins/webkul/maintenance/src/Models/Team.php`

## `maintenance_teams`

- Defined/altered by: `database/migrations/tenant/2026_05_18_000003_create_maintenance_teams_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->softDeletes();`
- `$table->timestamps();`

### Foreign-key links

- `creator_id` -> `users` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/maintenance/src/MaintenanceServiceProvider.php`
- `plugins/webkul/maintenance/src/Models/Team.php`

# Model map

## `Equipment`

- File: `src/Models/Equipment.php`
- Explicit table: `maintenance_equipments`
- Relationships:
  - `category()` - BelongsTo -> EquipmentCategory via `category_id`
  - `partner()` - BelongsTo -> Partner
  - `owner()` - BelongsTo -> User via `owner_user_id`
  - `team()` - BelongsTo -> Team via `maintenance_team_id`
  - `technician()` - BelongsTo -> User via `technician_user_id`
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User via `creator_id`
  - `requests()` - HasMany -> MaintenanceRequest via `equipment_id`

## `EquipmentCategory`

- File: `src/Models/EquipmentCategory.php`
- Explicit table: `maintenance_equipment_categories`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`
  - `technician()` - BelongsTo -> User via `technician_user_id`
  - `company()` - BelongsTo -> Company
  - `equipments()` - HasMany -> Equipment via `category_id`
  - `requests()` - HasMany -> MaintenanceRequest via `category_id`

## `MaintenanceRequest`

- File: `src/Models/MaintenanceRequest.php`
- Explicit table: `maintenance_requests`
- Relationships:
  - `equipment()` - BelongsTo -> Equipment via `equipment_id`
  - `stage()` - BelongsTo -> Stage via `stage_id`
  - `category()` - BelongsTo -> EquipmentCategory via `category_id`
  - `user()` - BelongsTo -> User
  - `team()` - BelongsTo -> Team via `maintenance_team_id`
  - `company()` - BelongsTo -> Company
  - `creator()` - BelongsTo -> User via `creator_id`

## `Stage`

- File: `src/Models/Stage.php`
- Explicit table: `maintenance_stages`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`
  - `requests()` - HasMany -> MaintenanceRequest via `stage_id`

## `Team`

- File: `src/Models/Team.php`
- Explicit table: `maintenance_teams`
- Relationships:
  - `creator()` - BelongsTo -> User via `creator_id`
  - `company()` - BelongsTo -> Company
  - `equipments()` - HasMany -> Equipment via `maintenance_team_id`
  - `requests()` - HasMany -> MaintenanceRequest via `maintenance_team_id`
  - `users()` - BelongsToMany -> User

