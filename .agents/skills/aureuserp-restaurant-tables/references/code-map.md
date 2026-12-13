# restaurant-tables code map

> Generated from the current repository by `aureuserp-plugin-builder/scripts/refresh_plugin_maps.php`. Regenerate after structural changes; add business invariants to `SKILL.md`, not here.

## Package wiring

- Root: `plugins/webkul/restaurant-tables`
- Namespace mappings: `Webkul\RestaurantTables\ => src/`
- Laravel providers: none declared in composer
- Declared plugin dependencies: `restaurant-pos`
- Route files: `routes/api.php`

## Persistence

### Tables created

- `restaurant_floors`
- `restaurant_reservations`
- `restaurant_table_session_projections`
- `restaurant_tables`
- `restaurant_waitlist_entries`

### Existing tables altered

- `restaurant_table_session_projections`
- `restaurant_waitlist_entries`

### Models

- `src/Models/Floor.php`
- `src/Models/Reservation.php`
- `src/Models/RestaurantTable.php`
- `src/Models/TableSessionProjection.php`
- `src/Models/WaitlistEntry.php`

### Model relationship methods

- `Floor::company() -> BelongsTo`
- `Floor::tables() -> HasMany`
- `Reservation::company() -> BelongsTo`
- `Reservation::table() -> BelongsTo`
- `RestaurantTable::floor() -> BelongsTo`
- `RestaurantTable::reservations() -> HasMany`
- `TableSessionProjection::table() -> BelongsTo`
- `WaitlistEntry::company() -> BelongsTo`
- `WaitlistEntry::table() -> BelongsTo`

## Application entry points

### Actions

- `src/Actions/SaveReservation.php`
- `src/Actions/SyncTableSessionProjections.php`

### Services

- None found

### Enums

- None found

### Jobs

- None found

### Events and listeners

- None found

### Controllers

- `src/Http/Controllers/FloorController.php`
- `src/Http/Controllers/ReservationController.php`
- `src/Http/Controllers/RestaurantTableController.php`
- `src/Http/Controllers/TableSessionProjectionController.php`

### Form requests

- `src/Http/Requests/SaveFloorRequest.php`
- `src/Http/Requests/SaveReservationRequest.php`
- `src/Http/Requests/SaveTableRequest.php`
- `src/Http/Requests/SyncTableSessionsRequest.php`

### API resources

- `src/Http/Resources/FloorResource.php`
- `src/Http/Resources/ReservationResource.php`
- `src/Http/Resources/TableResource.php`

### Policies

- `src/Policies/FloorPolicy.php`
- `src/Policies/ReservationPolicy.php`
- `src/Policies/RestaurantTablePolicy.php`
- `src/Policies/TableSessionProjectionPolicy.php`
- `src/Policies/WaitlistEntryPolicy.php`

## Filament surface

- `src/Filament/Resources/FloorResource.php`
- `src/Filament/Resources/FloorResource/Pages/ManageFloors.php`
- `src/Filament/Resources/FloorResource/Schemas/FloorForm.php`
- `src/Filament/Resources/FloorResource/Tables/FloorsTable.php`
- `src/Filament/Resources/ReservationResource.php`
- `src/Filament/Resources/ReservationResource/Pages/ManageReservations.php`
- `src/Filament/Resources/ReservationResource/Schemas/ReservationForm.php`
- `src/Filament/Resources/ReservationResource/Tables/ReservationsTable.php`
- `src/Filament/Resources/RestaurantTableResource.php`
- `src/Filament/Resources/RestaurantTableResource/Pages/ManageRestaurantTables.php`
- `src/Filament/Resources/RestaurantTableResource/Schemas/RestaurantTableForm.php`
- `src/Filament/Resources/RestaurantTableResource/Tables/RestaurantTablesTable.php`
- `src/Filament/Resources/TableSessionResource.php`
- `src/Filament/Resources/TableSessionResource/Pages/ListTableSessions.php`
- `src/Filament/Resources/WaitlistEntryResource.php`
- `src/Filament/Resources/WaitlistEntryResource/Pages/ManageWaitlistEntries.php`

## Cross-plugin namespaces imported

- `PluginManager`
- `Security`
- `Support`

## Existing tests

- None found
