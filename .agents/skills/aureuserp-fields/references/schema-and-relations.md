# fields schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `custom_fields`

- Defined/altered by: `database/migrations/tenant/2024_11_13_052541_create_custom_fields_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('code');`
- `$table->string('name');`
- `$table->string('type');`
- `$table->string('input_type')->nullable();`
- `$table->boolean('is_multiselect')->default(0);`
- `$table->json('datalist')->nullable();`
- `$table->json('options')->nullable();`
- `$table->json('form_settings')->nullable();`
- `$table->boolean('use_in_table')->default(0);`
- `$table->json('table_settings')->nullable();`
- `$table->json('infolist_settings')->nullable();`
- `$table->integer('sort')->nullable();`
- `$table->string('customizable_type');`
- `$table->unique(['code', 'customizable_type']);`
- `$table->softDeletes();`
- `$table->timestamps();`
- `$table->index('code');`
- `$table->index('sort');`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `plugins/webkul/fields/src/FieldServiceProvider.php`
- `plugins/webkul/fields/src/Models/Field.php`

# Model map

## `Field`

- File: `src/Models/Field.php`
- Explicit table: `custom_fields`
- Relationships: none declared in this class.

