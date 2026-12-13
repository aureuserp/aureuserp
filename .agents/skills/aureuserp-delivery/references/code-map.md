# delivery code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/delivery`
- Namespace mappings: `Webkul\Delivery\ => src/`
- Laravel providers: none declared in composer
- Declared plugin dependencies: `restaurant-pos`
- Route files: `routes/api.php`

## Persistence

### Tables created

- `delivery_channels`
- `delivery_drivers`
- `delivery_external_orders`
- `delivery_run_remittances`
- `delivery_runs`
- `delivery_task_projections`
- `delivery_zones`

### Existing tables altered

- `delivery_channels`
- `delivery_task_projections`

### Models

- `src/Models/Channel.php`
- `src/Models/DeliveryRun.php`
- `src/Models/Driver.php`
- `src/Models/ExternalOrder.php`
- `src/Models/TaskProjection.php`
- `src/Models/Zone.php`

### Model relationship methods

- `Channel::externalOrders() -> HasMany`
- `DeliveryRun::company() -> BelongsTo`
- `DeliveryRun::driver() -> BelongsTo`
- `DeliveryRun::tasks() -> HasMany`
- `Driver::company() -> BelongsTo`
- `ExternalOrder::channel() -> BelongsTo`
- `TaskProjection::company() -> BelongsTo`
- `TaskProjection::driver() -> BelongsTo`
- `TaskProjection::run() -> BelongsTo`
- `TaskProjection::zone() -> BelongsTo`
- `Zone::company() -> BelongsTo`

## Application entry points

### Actions

- `src/Actions/IngestExternalOrder.php`
- `src/Actions/SyncTaskProjections.php`

### Services

- `src/Services/DeliveryReport.php`

### Enums

- None found

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- `src/Http/Controllers/ChannelController.php`
- `src/Http/Controllers/DriverController.php`
- `src/Http/Controllers/ExternalOrderController.php`
- `src/Http/Controllers/TaskProjectionController.php`
- `src/Http/Controllers/ZoneController.php`

### Form requests

- `src/Http/Requests/AcknowledgeExternalOrderRequest.php`
- `src/Http/Requests/IngestExternalOrderRequest.php`
- `src/Http/Requests/SaveChannelRequest.php`
- `src/Http/Requests/SaveDriverRequest.php`
- `src/Http/Requests/SaveZoneRequest.php`
- `src/Http/Requests/SyncTasksRequest.php`

### API resources

- `src/Http/Resources/ChannelResource.php`
- `src/Http/Resources/DriverResource.php`
- `src/Http/Resources/ExternalOrderResource.php`
- `src/Http/Resources/ZoneResource.php`

### Policies

- `src/Policies/DriverPolicy.php`
- `src/Policies/ZonePolicy.php`

## Filament surface

- `src/Filament/Pages/DeliveryBoard.php`
- `src/Filament/Pages/DeliveryReport.php`
- `src/Filament/Resources/DriverResource.php`
- `src/Filament/Resources/DriverResource/Pages/ManageDrivers.php`
- `src/Filament/Resources/DriverResource/Schemas/DriverForm.php`
- `src/Filament/Resources/DriverResource/Tables/DriversTable.php`
- `src/Filament/Resources/ExternalOrderResource.php`
- `src/Filament/Resources/ExternalOrderResource/Pages/ManageExternalOrders.php`
- `src/Filament/Resources/TaskProjectionResource.php`
- `src/Filament/Resources/TaskProjectionResource/Pages/ManageTaskProjections.php`
- `src/Filament/Resources/ZoneResource.php`
- `src/Filament/Resources/ZoneResource/Pages/ManageZones.php`
- `src/Filament/Resources/ZoneResource/Schemas/ZoneForm.php`
- `src/Filament/Resources/ZoneResource/Tables/ZonesTable.php`

## Cross-plugin namespaces imported

- `PluginManager`
- `Security`
- `Support`

## Existing tests

- None found
