# table-views code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/table-views`
- Namespace mappings: `Webkul\TableViews\ => src/`, `Webkul\TableViews\Database\Factories\ => database/factories/`, `Webkul\TableViews\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\TableViews\TableViewsServiceProvider`
- Declared plugin dependencies: none
- Route files: none

## Persistence

### Tables created

- `table_view_favorites`
- `table_views`

### Existing tables altered

- None found

### Models

- `src/Models/TableView.php`
- `src/Models/TableViewFavorite.php`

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

- None found

### Policies

- `src/Policies/TableViewPolicy.php`

## Filament surface

- `src/Filament/Actions/CreateViewAction.php`
- `src/Filament/Actions/EditViewAction.php`
- `src/Filament/Components/PresetView.php`
- `src/Filament/Components/SavedView.php`
- `src/Filament/Concerns/HasTableViews.php`

## Cross-plugin namespaces imported

- `PluginManager`
- `Security`

## Existing tests

- None found
