# analytics schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `analytic_records`

- Defined/altered by: `database/migrations/tenant/2024_12_18_131844_create_analytic_records_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('type');`
- `$table->string('name')->nullable();`
- `$table->date('date');`
- `$table->decimal('amount', 12, 4)->default(0);`
- `$table->decimal('unit_amount', 12, 4)->default(0);`
- `$table->foreignId('user_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->foreignId('partner_id') ->nullable() ->constrained('partners_partners') ->nullOnDelete();`
- `$table->foreignId('company_id') ->nullable() ->constrained('companies') ->nullOnDelete();`
- `$table->foreignId('creator_id') ->nullable() ->constrained('users') ->nullOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `user_id` -> `users` with `->nullOnDelete()`
- `partner_id` -> `partners_partners` with `->nullOnDelete()`
- `company_id` -> `companies` with `->nullOnDelete()`
- `creator_id` -> `users` with `->nullOnDelete()`

### Code touching this table directly

- `plugins/webkul/analytics/src/AnalyticServiceProvider.php`
- `plugins/webkul/analytics/src/Models/Record.php`
- `plugins/webkul/projects/src/Filament/Widgets/TopAssigneesWidget.php`
- `plugins/webkul/projects/src/Filament/Widgets/TopProjectsWidget.php`
- `plugins/webkul/projects/src/ProjectServiceProvider.php`

# Model map

## `Record`

- File: `src/Models/Record.php`
- Explicit table: `analytic_records`
- Relationships:
  - `partner()` - BelongsTo -> Partner
  - `creator()` - BelongsTo -> User
  - `user()` - BelongsTo -> User
  - `company()` - BelongsTo -> Company

