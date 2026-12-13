# fields code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/fields`
- Namespace mappings: `Webkul\Field\ => src/`, `Webkul\Field\Database\Factories\ => database/factories/`, `Webkul\Field\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Field\FieldServiceProvider`
- Declared plugin dependencies: none
- Route files: none

## Persistence

### Tables created

- `custom_fields`

### Existing tables altered

- None found

### Models

- `src/Models/Field.php`

### Model relationship methods

- None found

## Application entry points

### Actions

- None found

### Services

- None found

### Enums

- None found

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- None found

### Form requests

- None found

### API resources

- `src/Http/Resources/V1/FieldResource.php`

### Policies

- `src/Policies/FieldPolicy.php`

## Filament surface

- `src/Filament/Forms/Components/CustomFields.php`
- `src/Filament/Forms/Components/ProgressStepper.php`
- `src/Filament/Forms/Components/TimeToFloatPicker.php`
- `src/Filament/Infolists/Components/CustomEntries.php`
- `src/Filament/Infolists/Components/ProgressStepper.php`
- `src/Filament/Resources/FieldResource.php`
- `src/Filament/Resources/FieldResource/Pages/CreateField.php`
- `src/Filament/Resources/FieldResource/Pages/EditField.php`
- `src/Filament/Resources/FieldResource/Pages/ListFields.php`
- `src/Filament/Resources/FieldResource/Schemas/FieldForm.php`
- `src/Filament/Resources/FieldResource/Tables/FieldsTable.php`
- `src/Filament/Tables/Columns/CustomColumns.php`
- `src/Filament/Tables/Filters/CustomFilters.php`
- `src/Filament/Traits/HasCustomFields.php`

## Cross-plugin namespaces imported

- `PluginManager`
- `Security`
- `Support`

## Existing tests

- None found
