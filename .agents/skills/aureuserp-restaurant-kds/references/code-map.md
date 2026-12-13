# restaurant-kds code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/restaurant-kds`
- Namespace mappings: `Webkul\RestaurantKds\ => src/`
- Laravel providers: none declared in composer
- Declared plugin dependencies: `restaurant-pos`
- Route files: `routes/api.php`

## Persistence

### Tables created

- `restaurant_kds_routing_rules`
- `restaurant_kds_stations`
- `restaurant_kds_ticket_projections`

### Existing tables altered

- None found

### Models

- `src/Models/RoutingRule.php`
- `src/Models/Station.php`
- `src/Models/TicketProjection.php`

### Model relationship methods

- `RoutingRule::product() -> BelongsTo`
- `RoutingRule::productCategory() -> BelongsTo`
- `RoutingRule::station() -> BelongsTo`
- `Station::profile() -> BelongsTo`
- `Station::routingRules() -> HasMany`
- `Station::tickets() -> HasMany`
- `TicketProjection::station() -> BelongsTo`

## Application entry points

### Actions

- `src/Actions/SaveStation.php`
- `src/Actions/SyncTicketProjections.php`

### Services

- None found

### Enums

- None found

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- `src/Http/Controllers/StationController.php`
- `src/Http/Controllers/TicketProjectionController.php`

### Form requests

- `src/Http/Requests/SaveStationRequest.php`
- `src/Http/Requests/SyncTicketsRequest.php`

### API resources

- `src/Http/Resources/StationResource.php`

### Policies

- `src/Policies/StationPolicy.php`

## Filament surface

- `src/Filament/Resources/StationResource.php`
- `src/Filament/Resources/StationResource/Pages/ManageStations.php`
- `src/Filament/Resources/StationResource/Schemas/StationForm.php`
- `src/Filament/Resources/StationResource/Tables/StationsTable.php`

## Cross-plugin namespaces imported

- `PluginManager`
- `Product`
- `RestaurantPos`
- `Security`
- `Support`

## Existing tests

- None found
