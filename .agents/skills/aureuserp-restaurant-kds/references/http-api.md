# restaurant-kds HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::middleware([InitializeTenancyByDomain::class, PreventAccessFromCentralDomains::class, 'tenant.plugin:restaurant-kds', 'auth:sanctum'])->group(function (): void { Route::apiResource('admin/api/v1/restaurant-kds/stations', StationController::class);`
- `Route::get('admin/api/v1/restaurant-kds/ticket-projections', [TicketProjectionController::class, 'index']);`
- `Route::post('api/v1/edge/restaurant-kds/ticket-projections', [TicketProjectionController::class, 'store']) ->middleware(['edge.device:restaurant-kds:sync', 'edge.signature']);`

## Controllers and endpoint effects

### `StationController`

- File: `src/Http/Controllers/StationController.php`
- Public methods:
  - `index(): AnonymousResourceCollection`
  - `store(SaveStationRequest $request, SaveStation $saveStation): StationResource`
  - `show(Station $station): StationResource`
  - `update(SaveStationRequest $request, Station $station, SaveStation $saveStation): StationResource`
  - `destroy(Station $station): Response|JsonResponse`
- Action/model targets detected: `Station`

### `TicketProjectionController`

- File: `src/Http/Controllers/TicketProjectionController.php`
- Public methods:
  - `index(): JsonResponse`
  - `store(SyncTicketsRequest $request, SyncTicketProjections $sync): JsonResponse`
- Action/model targets detected: `TicketProjection`

## Form Request writable fields

- `src/Http/Requests/SaveStationRequest.php`: `profile_id`, `code`, `name`, `display_mode`, `target_seconds`, `settings`, `is_active`, `sort`, `routing_rules`, `routing_rules.*.id`, `routing_rules.*.product_id`, `routing_rules.*.product_category_id`, `routing_rules.*.order_type`, `routing_rules.*.priority`, `routing_rules.*.is_active`
- `src/Http/Requests/SyncTicketsRequest.php`: `tickets`, `tickets.*.edge_ticket_id`, `tickets.*.edge_order_id`, `tickets.*.station_id`, `tickets.*.status`, `tickets.*.priority`, `tickets.*.version`, `tickets.*.payload`, `tickets.*.source_created_at`, `tickets.*.source_updated_at`

## JSON Resource fields

- `src/Http/Resources/StationResource.php`: `id`, `profile_id`, `code`, `name`, `display_mode`, `target_seconds`, `settings`, `is_active`, `sort`, `routing_rules`, `product_id`, `product_category_id`, `order_type`, `priority`
