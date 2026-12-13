# delivery HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::middleware([InitializeTenancyByDomain::class, PreventAccessFromCentralDomains::class, 'tenant.plugin:delivery', 'auth:sanctum'])->group(function (): void { Route::apiResource('admin/api/v1/delivery/zones', ZoneController::class);`
- `Route::apiResource('admin/api/v1/delivery/drivers', DriverController::class);`
- `Route::apiResource('admin/api/v1/delivery/channels', ChannelController::class);`
- `Route::post('api/v1/integrations/delivery/channels/{channel}/orders', [ExternalOrderController::class, 'ingest']) ->middleware(['edge.device:delivery:ingest', 'edge.signature']);`
- `Route::get('api/v1/edge/delivery/external-orders', [ExternalOrderController::class, 'pending']) ->middleware(['edge.device:delivery:sync', 'edge.signature']);`
- `Route::patch('api/v1/edge/delivery/external-orders/{externalOrder}', [ExternalOrderController::class, 'acknowledge']) ->middleware(['edge.device:delivery:sync', 'edge.signature']);`
- `Route::get('admin/api/v1/delivery/task-projections', [TaskProjectionController::class, 'index']);`
- `Route::post('api/v1/edge/delivery/task-projections', [TaskProjectionController::class, 'store']) ->middleware(['edge.device:delivery:sync', 'edge.signature']);`

## Controllers and endpoint effects

### `ChannelController`

- File: `src/Http/Controllers/ChannelController.php`
- Public methods:
  - `index(): AnonymousResourceCollection`
  - `store(SaveChannelRequest $request): ChannelResource`
  - `show(Channel $channel): ChannelResource`
  - `update(SaveChannelRequest $request, Channel $channel): ChannelResource`
  - `destroy(Channel $channel): Response`
- Action/model targets detected: `Channel`

### `DriverController`

- File: `src/Http/Controllers/DriverController.php`
- Public methods:
  - `index(): AnonymousResourceCollection`
  - `store(SaveDriverRequest $request): DriverResource`
  - `show(Driver $driver): DriverResource`
  - `update(SaveDriverRequest $request, Driver $driver): DriverResource`
  - `destroy(Driver $driver): Response`
- Action/model targets detected: `Driver`

### `ExternalOrderController`

- File: `src/Http/Controllers/ExternalOrderController.php`
- Public methods:
  - `ingest(IngestExternalOrderRequest $request, Channel $channel, IngestExternalOrder $ingestExternalOrder): ExternalOrderResource`
  - `pending(): AnonymousResourceCollection`
  - `acknowledge(AcknowledgeExternalOrderRequest $request, ExternalOrder $externalOrder): ExternalOrderResource`
- Action/model targets detected: `ExternalOrder`

### `TaskProjectionController`

- File: `src/Http/Controllers/TaskProjectionController.php`
- Public methods:
  - `index(): JsonResponse`
  - `store(SyncTasksRequest $request, SyncTaskProjections $sync): JsonResponse`
- Action/model targets detected: `TaskProjection`

### `ZoneController`

- File: `src/Http/Controllers/ZoneController.php`
- Public methods:
  - `index(): AnonymousResourceCollection`
  - `store(SaveZoneRequest $request): ZoneResource`
  - `show(Zone $zone): ZoneResource`
  - `update(SaveZoneRequest $request, Zone $zone): ZoneResource`
  - `destroy(Zone $zone): Response`
- Action/model targets detected: `Zone`

## Form Request writable fields

- `src/Http/Requests/AcknowledgeExternalOrderRequest.php`: `status`, `edge_order_id`, `mapping_errors`
- `src/Http/Requests/IngestExternalOrderRequest.php`: `external_order_id`, `payload`, `received_at`
- `src/Http/Requests/SaveChannelRequest.php`: `company_id`, `provider`, `external_store_id`, `configuration`, `is_active`
- `src/Http/Requests/SaveDriverRequest.php`: `company_id`, `name`, `phone`, `external_reference`, `status`, `is_active`
- `src/Http/Requests/SaveZoneRequest.php`: `company_id`, `name`, `geometry`, `delivery_fee`, `minimum_order`, `is_active`
- `src/Http/Requests/SyncTasksRequest.php`: `tasks`, `tasks.*.edge_task_id`, `tasks.*.edge_order_id`, `tasks.*.edge_run_id`, `tasks.*.order_number`, `tasks.*.company_id`, `tasks.*.zone_id`, `tasks.*.driver_id`, `tasks.*.status`, `tasks.*.version`, `tasks.*.delivery_fee`, `tasks.*.cod_amount`, `tasks.*.cod_settled_at`, `tasks.*.latitude`, `tasks.*.longitude`, `tasks.*.payload`, `tasks.*.source_updated_at`

## JSON Resource fields

- `src/Http/Resources/ChannelResource.php`: `id`, `company_id`, `provider`, `external_store_id`, `configuration`, `is_active`
- `src/Http/Resources/DriverResource.php`: `id`, `company_id`, `name`, `phone`, `external_reference`, `status`, `is_active`
- `src/Http/Resources/ExternalOrderResource.php`: `id`, `channel_id`, `external_order_id`, `edge_order_id`, `status`, `payload`, `mapping_errors`, `received_at`, `acknowledged_at`
- `src/Http/Resources/ZoneResource.php`: `id`, `company_id`, `name`, `geometry`, `delivery_fee`, `minimum_order`, `is_active`
