# restaurant-tables HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::middleware([InitializeTenancyByDomain::class, PreventAccessFromCentralDomains::class, 'tenant.plugin:restaurant-tables', 'auth:sanctum'])->group(function (): void { Route::apiResource('admin/api/v1/restaurant-tables/floors', FloorController::class);`
- `Route::apiResource('admin/api/v1/restaurant-tables/floors.tables', RestaurantTableController::class);`
- `Route::apiResource('admin/api/v1/restaurant-tables/reservations', ReservationController::class);`
- `Route::get('admin/api/v1/restaurant-tables/session-projections', [TableSessionProjectionController::class, 'index']);`
- `Route::post('api/v1/edge/restaurant-tables/session-projections', [TableSessionProjectionController::class, 'store']) ->middleware(['edge.device:restaurant-tables:sync', 'edge.signature']);`

## Controllers and endpoint effects

### `FloorController`

- File: `src/Http/Controllers/FloorController.php`
- Public methods:
  - `index(): AnonymousResourceCollection`
  - `store(SaveFloorRequest $request): FloorResource`
  - `show(Floor $floor): FloorResource`
  - `update(SaveFloorRequest $request, Floor $floor): FloorResource`
  - `destroy(Floor $floor): Response`
- Action/model targets detected: `Floor`

### `ReservationController`

- File: `src/Http/Controllers/ReservationController.php`
- Public methods:
  - `index(): AnonymousResourceCollection`
  - `store(SaveReservationRequest $request, SaveReservation $saveReservation): ReservationResource`
  - `show(Reservation $reservation): ReservationResource`
  - `update(SaveReservationRequest $request, Reservation $reservation, SaveReservation $saveReservation): ReservationResource`
  - `destroy(Reservation $reservation): Response`
- Action/model targets detected: `Reservation`

### `RestaurantTableController`

- File: `src/Http/Controllers/RestaurantTableController.php`
- Public methods:
  - `index(Floor $floor): AnonymousResourceCollection`
  - `store(SaveTableRequest $request, Floor $floor): TableResource`
  - `show(Floor $floor, RestaurantTable $table): TableResource`
  - `update(SaveTableRequest $request, Floor $floor, RestaurantTable $table): TableResource`
  - `destroy(Floor $floor, RestaurantTable $table): Response`

### `TableSessionProjectionController`

- File: `src/Http/Controllers/TableSessionProjectionController.php`
- Public methods:
  - `index(): JsonResponse`
  - `store(SyncTableSessionsRequest $request, SyncTableSessionProjections $sync): JsonResponse`
- Action/model targets detected: `TableSessionProjection`

## Form Request writable fields

- `src/Http/Requests/SaveFloorRequest.php`: `company_id`, `code`, `name`, `sort`, `is_active`
- `src/Http/Requests/SaveReservationRequest.php`: `company_id`, `table_id`, `guest_name`, `guest_phone`, `party_size`, `starts_at`, `ends_at`, `status`, `deposit_amount`, `notes`
- `src/Http/Requests/SaveTableRequest.php`: `code`, `name`, `capacity`, `shape`, `position`, `is_active`
- `src/Http/Requests/SyncTableSessionsRequest.php`: `sessions`, `sessions.*.edge_session_id`, `sessions.*.table_id`, `sessions.*.edge_order_id`, `sessions.*.waiter_reference`, `sessions.*.guest_count`, `sessions.*.status`, `sessions.*.version`, `sessions.*.payload`, `sessions.*.source_updated_at`

## JSON Resource fields

- `src/Http/Resources/FloorResource.php`: `id`, `company_id`, `code`, `name`, `sort`, `is_active`, `tables`
- `src/Http/Resources/ReservationResource.php`: `id`, `company_id`, `table_id`, `guest_name`, `guest_phone`, `party_size`, `starts_at`, `ends_at`, `status`, `deposit_amount`, `notes`
- `src/Http/Resources/TableResource.php`: `id`, `floor_id`, `locator`, `code`, `name`, `capacity`, `shape`, `position`, `is_active`
