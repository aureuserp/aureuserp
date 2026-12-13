# analytics code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/analytics`
- Namespace mappings: `Webkul\Analytic\ => src/`, `Webkul\Analytic\Database\Factories\ => database/factories/`, `Webkul\Analytic\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Analytic\AnalyticServiceProvider`
- Declared plugin dependencies: none
- Route files: none

## Persistence

### Tables created

- `analytic_records`

### Existing tables altered

- None found

### Models

- `src/Models/Record.php`

### Model relationship methods

- `Record::company() -> BelongsTo`
- `Record::creator() -> BelongsTo`
- `Record::partner() -> BelongsTo`
- `Record::user() -> BelongsTo`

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

- `src/Http/Resources/V1/RecordResource.php`

### Policies

- None found

## Filament surface

- None found

## Cross-plugin namespaces imported

- `Partner`
- `PluginManager`
- `Security`
- `Support`

## Existing tests

- None found
