# plugin-manager schema and relationships

> Generated from the current migrations and models. Read the named migration/model before changing a column because later migrations may modify earlier definitions.

## `plugins`

- Defined/altered by: `database/migrations/tenant/2024_11_05_105102_create_plugins_table.php`

### Column, key, and index definitions

- `$table->id();`
- `$table->string('name')->unique();`
- `$table->string('author')->nullable();`
- `$table->text('summary')->nullable();`
- `$table->text('description')->nullable();`
- `$table->string('latest_version')->nullable();`
- `$table->string('license')->nullable();`
- `$table->boolean('is_active')->default(0);`
- `$table->boolean('is_installed')->default(0);`
- `$table->integer('sort')->nullable();`
- `$table->timestamps();`

### Foreign-key links

- No explicit foreign key was found in this plugin's migrations. Check later migrations and inherited tables.

### Code touching this table directly

- `app/Actions/Tenancy/InstallTenantPlugins.php`
- `app/Actions/Tenancy/ProvisionTenant.php`
- `app/Actions/Tenancy/RenewTenantSubscription.php`
- `app/Actions/Tenancy/SyncTenantPlugins.php`
- `app/Http/Controllers/Api/Platform/RenewTenantSubscriptionController.php`
- `app/Http/Controllers/Api/Platform/SyncTenantPluginsController.php`
- `app/Http/Requests/Platform/CreateTenantRequest.php`
- `app/Http/Requests/Platform/RenewTenantSubscriptionRequest.php`
- `app/Http/Requests/Platform/SyncTenantPluginsRequest.php`
- `app/Jobs/ProvisionTenantDatabase.php`
- `app/Providers/Filament/AdminPanelProvider.php`
- `plugins/webkul/delivery/src/Filament/Resources/DriverResource.php`
- `plugins/webkul/delivery/src/Filament/Resources/ZoneResource.php`
- `plugins/webkul/fields/src/Filament/Resources/FieldResource.php`
- `plugins/webkul/full-calendar/src/FullCalendarPlugin.php`
- `plugins/webkul/full-calendar/src/FullCalendarServiceProvider.php`
- `plugins/webkul/plugin-manager/src/Console/Commands/FindMissingTranslations.php`
- `plugins/webkul/plugin-manager/src/Console/Commands/InstallERP.php`
- `plugins/webkul/plugin-manager/src/Filament/Resources/PluginResource/Pages/ListPlugins.php`
- `plugins/webkul/plugin-manager/src/Package.php`
- `plugins/webkul/plugin-manager/src/PluginManagerServiceProvider.php`
- `plugins/webkul/qr-ordering/src/Filament/Resources/OrderIntentResource.php`
- `plugins/webkul/qr-ordering/src/Filament/Resources/QrChannelResource.php`
- `plugins/webkul/restaurant-kds/src/Filament/Resources/StationResource.php`
- `plugins/webkul/restaurant-pos/src/Filament/Resources/BranchSyncCenterResource.php`
- `plugins/webkul/restaurant-pos/src/Filament/Resources/EdgeDevices/EdgeDeviceResource.php`
- `plugins/webkul/restaurant-pos/src/Filament/Resources/EdgeDevices/Pages/ManageEdgeDevices.php`
- `plugins/webkul/restaurant-pos/src/Filament/Resources/OrderTypeAssignmentResource.php`
- `plugins/webkul/restaurant-pos/src/Filament/Resources/OrderTypeResource.php`
- `plugins/webkul/restaurant-pos/src/Filament/Resources/TerminalResource.php`

# Model map

## `Plugin`

- File: `src/Models/Plugin.php`
- Explicit table: Eloquent convention / inherited
- Relationships:
  - `dependencies()` - BelongsToMany -> Plugin
  - `dependents()` - BelongsToMany -> Plugin

