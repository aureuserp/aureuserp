# restaurant-kds Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `StationResource`

- File: `src/Filament/Resources/StationResource.php`
- Model: `Station::class`
- Registered pages/routes:
  - `index` -> `ManageStations` at `/`
- Form/table/infolist fields discovered: `Select: profile_id`, `TextInput: name`, `TextInput: code`, `Select: display_mode`, `TextInput: target_seconds`, `TextInput: settings.printer_ip`, `TextInput: sort`, `Toggle: is_active`, `Repeater: routingRules`, `Select: product_category_id`, `Select: product_id`, `Select: order_type`, `TextInput: priority`, `TextColumn: name`, `TextColumn: code`, `TextColumn: profile.name`, `TextColumn: display_mode`, `TextColumn: routing_rules_count`, `TextColumn: settings.printer_ip`, `IconColumn: is_active`
- Actions discovered: `CreateAction`, `EditAction`, `DeleteAction`
- Action effects:
  - `CreateAction` - creates a model record through the resource form.
  - `EditAction` - updates the selected model record.
  - `DeleteAction` - soft/permanently deletes according to the model and action configuration.
- Supporting classes:
  - `src/Filament/Resources/StationResource/Pages/ManageStations.php` - Hosts a combined record table; mutations exist only when its header/table actions register them.
  - `src/Filament/Resources/StationResource/Schemas/StationForm.php`
  - `src/Filament/Resources/StationResource/Tables/StationsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

