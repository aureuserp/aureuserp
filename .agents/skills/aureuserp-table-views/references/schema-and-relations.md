# table-views schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `table_view_favorites`

- Defined/altered by: `database/migrations/tenant/2024_11_21_142134_create_table_view_favorites_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->boolean('is_favorite')->default(1);`
- `$table->string('view_type');`
- `$table->string('view_key');`
- `$table->string('filterable_type');`
- `$table->unsignedBigInteger('user_id');`
- `$table->timestamps();`
- `$table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();`
- `$table->unique(['view_type', 'view_key', 'filterable_type', 'user_id'], 'tbl_view_fav_unique');`

### Foreign-key links

- `user_id` -> `users.id` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/table-views/src/TableViewsServiceProvider.php`

## `table_views`

- Defined/altered by: `database/migrations/tenant/2024_11_19_142134_create_table_views_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name');`
- `$table->string('icon')->nullable();`
- `$table->string('color')->nullable();`
- `$table->boolean('is_public')->default(0);`
- `$table->json('filters')->nullable();`
- `$table->string('filterable_type');`
- `$table->unsignedBigInteger('user_id');`
- `$table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();`
- `$table->timestamps();`

### Foreign-key links

- `user_id` -> `users.id` with `->cascadeOnDelete()`

### Code touching this table directly

- `plugins/webkul/table-views/src/Filament/Actions/CreateViewAction.php`
- `plugins/webkul/table-views/src/Filament/Actions/EditViewAction.php`
- `plugins/webkul/table-views/src/TableViewsServiceProvider.php`

# Model map

## `TableView`

- File: `src/Models/TableView.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

## `TableViewFavorite`

- File: `src/Models/TableViewFavorite.php`
- Explicit table: Eloquent convention / inherited
- Relationships: none declared in this class.

