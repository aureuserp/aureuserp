# plugin-manager Filament resources and pages

> Generated from the current Filament PHP classes. Field/action lists show the editable and visible surface; inspect callbacks, policies, and services for conditional effects.

## `PluginResource`

- File: `src/Filament/Resources/PluginResource.php`
- Model: `Plugin::class`
- Registered pages/routes:
  - `index` -> `ListPlugins` at `/`
- Form/table/infolist fields discovered: `TextEntry: name`, `TextEntry: latest_version`, `IconEntry: is_installed`, `TextEntry: author`, `TextEntry: license`, `TextEntry: summary`, `IconColumn: package_icon`, `ImageColumn: package_image`, `TextColumn: name`, `TextColumn: latest_version`, `TextColumn: summary`, `TextColumn: is_installed`, `TextColumn: dependencies_count`
- Actions discovered: `Action: sync_plugins`, `ViewAction`, `Action: install`, `Action: uninstall`
- Action effects:
  - `Action: sync_plugins` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `ViewAction` - opens a read-only record view.
  - `Action: install` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
  - `Action: uninstall` - runs a custom callback/service; inspect authorization, transaction boundaries, and downstream effects.
- Supporting classes:
  - `src/Filament/Resources/PluginResource/Pages/ListPlugins.php` - Lists records with filters, bulk actions, saved views, and navigation to CRUD pages.
  - `src/Filament/Resources/PluginResource/Schemas/PluginInfolist.php`
  - `src/Filament/Resources/PluginResource/Tables/PluginsTable.php`

### Impact checklist

- Confirm which listed fields are writable, computed, hidden, disabled, relationship-backed, or conditionally required.
- Trace create/edit/delete/custom actions to model events, actions/services, notifications, jobs, and downstream plugins.
- Verify policy and Shield permission for navigation visibility and every mutation.

