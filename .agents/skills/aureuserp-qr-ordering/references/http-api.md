# qr-ordering HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::prefix('admin/api/v1/qr-ordering') ->name('admin.api.v1.qr-ordering.') ->middleware([...$tenantMiddleware, 'auth:sanctum']) ->group(function (): void { Route::apiResource('channels', ChannelController::class);`
- `Route::post('channels/{channel}/guest-sessions', [GuestSessionController::class, 'store'])->name('channels.guest-sessions.store');`
- `Route::delete('channels/{channel}/guest-sessions/{guestSession}', [GuestSessionController::class, 'destroy'])->name('channels.guest-sessions.destroy');`
- `Route::prefix('api/v1/public/qr/{channel:slug}') ->name('api.v1.public.qr.') ->middleware([...$tenantMiddleware, 'throttle:60,1']) ->group(function (): void { Route::get('menu', PublicMenuController::class)->name('menu');`
- `Route::post('orders', [PublicOrderIntentController::class, 'store'])->name('orders.store');`
- `Route::get('orders/{orderIntent:public_id}', [PublicOrderIntentController::class, 'show'])->name('orders.show');`
- `Route::prefix('api/v1/edge/qr-ordering') ->name('api.v1.edge.qr-ordering.') ->middleware([...$tenantMiddleware, 'auth:sanctum', 'edge.device:qr-ordering:sync', 'edge.signature']) ->group(function (): void { Route::get('order-intents', [EdgeOrderIntentController::class, 'index'])->name('order-intents.index');`
- `Route::patch('order-intents/{orderIntent:public_id}', [EdgeOrderIntentController::class, 'update'])->name('order-intents.update');`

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

### `EdgeOrderIntentController`

- File: `src/Http/Controllers/EdgeOrderIntentController.php`
- Public methods:
  - `index(): AnonymousResourceCollection`
  - `update(AcknowledgeOrderIntentRequest $request, OrderIntent $orderIntent, AcknowledgeOrderIntent $acknowledgeOrderIntent,): JsonResponse`
- Action/model targets detected: `OrderIntent`

### `GuestSessionController`

- File: `src/Http/Controllers/GuestSessionController.php`
- Public methods:
  - `store(CreateGuestSessionRequest $request, Channel $channel): JsonResponse`
  - `destroy(Channel $channel, GuestSession $guestSession): JsonResponse`

### `PublicMenuController`

- File: `src/Http/Controllers/PublicMenuController.php`
- Public methods:
  - `__invoke(Request $request, Channel $channel, ResolveGuestSession $resolveGuestSession, ResolveBranchPreOrderAvailability $resolveBranchPreOrderAvailability,): JsonResponse`

### `PublicOrderIntentController`

- File: `src/Http/Controllers/PublicOrderIntentController.php`
- Public methods:
  - `store(CreateOrderIntentRequest $request, Channel $channel, ResolveGuestSession $resolveGuestSession, SubmitOrderIntent $submitOrderIntent,): OrderIntentResource`
  - `show(Request $request, Channel $channel, OrderIntent $orderIntent, ResolveGuestSession $resolveGuestSession): OrderIntentResource`

## Form Request writable fields

- `src/Http/Requests/AcknowledgeOrderIntentRequest.php`: `status`, `edge_order_id`, `version`, `rejection_reason`
- `src/Http/Requests/CreateGuestSessionRequest.php`: `table_reference`, `expires_in_minutes`, `metadata`
- `src/Http/Requests/CreateOrderIntentRequest.php`: `idempotency_key`, `catalog_version`, `order_type`, `payment_method`, `customer`, `customer.name`, `customer.phone`, `notes`, `items`, `items.*.menu_item_id`, `items.*.quantity`, `items.*.modifier_option_ids`, `items.*.modifier_option_ids.*`
- `src/Http/Requests/SaveChannelRequest.php`: `profile_id`, `slug`, `name`, `mode`, `requires_table_token`, `is_active`, `settings`

## JSON Resource fields

- `src/Http/Resources/ChannelResource.php`: `id`, `profile_id`, `slug`, `name`, `mode`, `requires_table_token`, `is_active`, `settings`
- `src/Http/Resources/OrderIntentResource.php`: `id`, `channel_id`, `status`, `source_channel`, `payment_status`, `payment_method`, `payment_reference`, `paid_at`, `catalog_version`, `total`, `payload`, `edge_order_id`, `version`, `rejection_reason`, `submitted_at`, `acknowledged_at`
