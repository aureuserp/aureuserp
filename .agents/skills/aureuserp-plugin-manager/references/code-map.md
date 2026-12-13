# plugin-manager code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/plugin-manager`
- Namespace mappings: `Webkul\PluginManager\ => src/`, `Webkul\PluginManager\Database\Factories\ => database/factories/`, `Webkul\PluginManager\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\PluginManager\PluginManagerServiceProvider`
- Declared plugin dependencies: none
- Route files: none

## Persistence

### Tables created

- `plugins`

### Existing tables altered

- None found

### Models

- `src/Models/Plugin.php`

### Model relationship methods

- `Plugin::dependencies() -> BelongsTo`
- `Plugin::dependents() -> BelongsTo`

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

- `src/Listeners/Installer.php`

### Controllers

- None found

### Form requests

- None found

### API resources

- None found

### Policies

- `src/Policies/PluginPolicy.php`

## Filament surface

- `src/Filament/Resources/PluginResource.php`
- `src/Filament/Resources/PluginResource/Pages/ListPlugins.php`
- `src/Filament/Resources/PluginResource/Schemas/PluginInfolist.php`
- `src/Filament/Resources/PluginResource/Tables/PluginsTable.php`

## Cross-plugin namespaces imported

- `Security`
- `Support`

## Existing tests

- None found
