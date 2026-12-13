# timesheets code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/timesheets`
- Namespace mappings: `Webkul\Timesheet\ => src/`, `Webkul\Timesheet\Database\Factories\ => database/factories/`, `Webkul\Timesheet\Database\Seeders\ => database/seeders/`
- Laravel providers: `Webkul\Timesheet\TimesheetServiceProvider`
- Declared plugin dependencies: `projects`
- Route files: none

## Persistence

### Tables created

- None found

### Existing tables altered

- None found

### Models

- `src/Models/Timesheet.php`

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

- `src/Policies/TimesheetPolicy.php`

## Filament surface

- `src/Filament/Resources/TimesheetResource.php`
- `src/Filament/Resources/TimesheetResource/Pages/ManageTimesheets.php`
- `src/Filament/Resources/TimesheetResource/Schemas/TimesheetForm.php`
- `src/Filament/Resources/TimesheetResource/Tables/TimesheetsTable.php`

## Cross-plugin namespaces imported

- `Field`
- `PluginManager`
- `Project`
- `Security`
- `Support`
- `TableViews`

## Existing tests

- None found
