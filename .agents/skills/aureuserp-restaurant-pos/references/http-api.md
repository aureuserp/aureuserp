# restaurant-pos HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::prefix('admin/api/v1/restaurant-pos') ->name('admin.api.v1.restaurant-pos.') ->middleware([ InitializeTenancyByDomain::class, PreventAccessFromCentralDomains::class, 'tenant.plugin:restaurant-pos', 'auth:sanctum', ])->group(function (): void { Route::apiResource('profiles', ProfileController::class)->only(['index', 'store', 'show', 'update']);`
- `Route::apiResource('profiles.menus', MenuController::class);`
- `Route::apiResource('profiles.modifier-groups', ModifierGroupController::class);`
- `Route::post('profiles/{profile}/catalog-publications', PublishCatalogController::class)->name('profiles.catalog.publish');`
- `Route::get('profiles/{profile}/catalog-publications/latest', LatestCatalogController::class)->name('profiles.catalog.latest');`
- `Route::apiResource('terminals', TerminalController::class);`
- `Route::get('terminals/{terminal}/work-queue', TerminalWorkQueueController::class)->name('terminals.work-queue');`

## Controllers and endpoint effects

### `LatestCatalogController`

- File: `src/Http/Controllers/LatestCatalogController.php`
- Public methods:
  - `__invoke(Profile $profile): CatalogPublicationResource`

### `MenuController`

- File: `src/Http/Controllers/MenuController.php`
- Public methods:
  - `index(Profile $profile): AnonymousResourceCollection`
  - `store(SaveMenuRequest $request, Profile $profile, SaveMenu $saveMenu): MenuResource`
  - `show(Profile $profile, Menu $menu): MenuResource`
  - `update(SaveMenuRequest $request, Profile $profile, Menu $menu, SaveMenu $saveMenu): MenuResource`
  - `destroy(Profile $profile, Menu $menu): Response`

### `ModifierGroupController`

- File: `src/Http/Controllers/ModifierGroupController.php`
- Public methods:
  - `index(Profile $profile): AnonymousResourceCollection`
  - `store(SaveModifierGroupRequest $request, Profile $profile, SaveModifierGroup $save): ModifierGroupResource`
  - `show(Profile $profile, ModifierGroup $modifierGroup): ModifierGroupResource`
  - `update(SaveModifierGroupRequest $request, Profile $profile, ModifierGroup $modifierGroup, SaveModifierGroup $save): ModifierGroupResource`
  - `destroy(Profile $profile, ModifierGroup $modifierGroup): Response`

### `ProfileController`

- File: `src/Http/Controllers/ProfileController.php`
- Public methods:
  - `index(): AnonymousResourceCollection`
  - `store(SaveProfileRequest $request): ProfileResource`
  - `show(Profile $profile): ProfileResource`
  - `update(SaveProfileRequest $request, Profile $profile): ProfileResource`
- Action/model targets detected: `Profile`

### `PublishCatalogController`

- File: `src/Http/Controllers/PublishCatalogController.php`
- Public methods:
  - `__invoke(Profile $profile, PublishCatalog $publishCatalog): CatalogPublicationResource`

### `TerminalController`

- File: `src/Http/Controllers/TerminalController.php`
- Public methods:
  - `index(Request $request): AnonymousResourceCollection`
  - `store(SaveTerminalRequest $request): TerminalResource`
  - `show(Request $request, Terminal $terminal): TerminalResource`
  - `update(SaveTerminalRequest $request, Terminal $terminal): TerminalResource`
  - `destroy(Request $request, Terminal $terminal): Response`
- Action/model targets detected: `Terminal`

### `TerminalWorkQueueController`

- File: `src/Http/Controllers/TerminalWorkQueueController.php`
- Public methods:
  - `__invoke(TerminalWorkQueueRequest $request, Terminal $terminal): AnonymousResourceCollection`
- Action/model targets detected: `OrderTypeAssignment`

## Form Request writable fields

- `src/Http/Requests/SaveMenuRequest.php`: `code`, `name`, `channels`, `channels.*`, `availability`, `is_active`, `sort`, `categories`, `categories.*.id`, `categories.*.product_category_id`, `categories.*.name`, `categories.*.description`, `categories.*.image`, `categories.*.availability`, `categories.*.is_active`, `categories.*.sort`, `categories.*.items`, `categories.*.items.*.id`, `categories.*.items.*.product_id`, `categories.*.items.*.display_name`, `categories.*.items.*.description`, `categories.*.items.*.image`, `categories.*.items.*.price_override`, `categories.*.items.*.availability`, `categories.*.items.*.is_active`, `categories.*.items.*.sort`, `categories.*.items.*.modifier_groups`, `categories.*.items.*.modifier_groups.*.id`, `categories.*.items.*.modifier_groups.*.sort`, `categories.*.items.*.prices`, `categories.*.items.*.prices.*.id`, `categories.*.items.*.prices.*.channel`, `categories.*.items.*.prices.*.order_type`, `categories.*.items.*.prices.*.amount`, `categories.*.items.*.prices.*.starts_at`, `categories.*.items.*.prices.*.ends_at`, `categories.*.items.*.prices.*.priority`, `categories.*.items.*.prices.*.is_active`, `categories.*.items.*.combo_groups`, `categories.*.items.*.combo_groups.*.id`, `categories.*.items.*.combo_groups.*.code`, `categories.*.items.*.combo_groups.*.name`, `categories.*.items.*.combo_groups.*.minimum_selections`, `categories.*.items.*.combo_groups.*.maximum_selections`, `categories.*.items.*.combo_groups.*.sort`, `categories.*.items.*.combo_groups.*.choices`, `categories.*.items.*.combo_groups.*.choices.*.id`, `categories.*.items.*.combo_groups.*.choices.*.product_id`, `categories.*.items.*.combo_groups.*.choices.*.display_name`, `categories.*.items.*.combo_groups.*.choices.*.price_delta`, `categories.*.items.*.combo_groups.*.choices.*.is_default`, `categories.*.items.*.combo_groups.*.choices.*.is_active`, `categories.*.items.*.combo_groups.*.choices.*.sort`
- `src/Http/Requests/SaveModifierGroupRequest.php`: `code`, `name`, `minimum_selections`, `maximum_selections`, `free_allowance`, `is_required`, `is_active`, `sort`, `options`, `options.*.id`, `options.*.product_id`, `options.*.nested_modifier_group_id`, `options.*.name`, `options.*.price_delta`, `options.*.is_active`, `options.*.sort`
- `src/Http/Requests/SaveProfileRequest.php`: `company_id`, `code`, `name`, `default_order_type`, `enabled_order_types`, `enabled_order_types.*`, `settings`, `is_active`
- `src/Http/Requests/SaveTerminalRequest.php`: `company_id`, `profile_id`, `edge_device_id`, `code`, `name`, `order_type_codes`, `order_type_codes.*`, `source_channels`, `source_channels.*`, `requires_user_assignment`, `is_active`, `settings`, `user_ids`, `user_ids.*`, `user_assignments`, `user_assignments.*.user_id`, `user_assignments.*.order_type_codes`, `user_assignments.*.order_type_codes.*`, `user_assignments.*.source_channels`, `user_assignments.*.source_channels.*`, `user_assignments.*.can_view_all`
- `src/Http/Requests/TerminalWorkQueueRequest.php`: `status`, `source_channel`, `order_type`, `per_page`

## JSON Resource fields

- `src/Http/Resources/CatalogPublicationResource.php`: `id`, `profile_id`, `version`, `checksum`, `payload`, `published_at`
- `src/Http/Resources/MenuResource.php`: `id`, `profile_id`, `code`, `name`, `channels`, `availability`, `is_active`, `sort`, `categories`, `product_category_id`, `description`, `image`, `items`, `product_id`, `display_name`, `price_override`, `modifier_groups`, `prices`, `channel`, `order_type`, `amount`, `starts_at`, `ends_at`, `priority`, `combo_groups`, `minimum_selections`, `maximum_selections`, `choices`, `price_delta`, `is_default`
- `src/Http/Resources/ModifierGroupResource.php`: `id`, `profile_id`, `code`, `name`, `minimum_selections`, `maximum_selections`, `free_allowance`, `is_required`, `is_active`, `sort`, `options`, `product_id`, `nested_modifier_group_id`, `price_delta`
- `src/Http/Resources/ProfileResource.php`: `id`, `company_id`, `code`, `name`, `default_order_type`, `enabled_order_types`, `settings`, `is_active`, `published_at`
- `src/Http/Resources/TerminalOrderResource.php`: `id`, `order_uuid`, `order_number`, `display_number`, `shift`, `number`, `sequence`, `company_id`, `order_type`, `source_channel`, `origin_terminal`, `code`, `name`, `created_by`, `table`, `covers_count`, `guest_name`, `notes`, `metadata`, `source_created_at`, `received_by_cloud_at`
- `src/Http/Resources/TerminalResource.php`: `id`, `public_id`, `company_id`, `profile_id`, `edge_device_id`, `code`, `name`, `order_type_codes`, `source_channels`, `requires_user_assignment`, `is_active`, `settings`, `users`, `can_view_all`
