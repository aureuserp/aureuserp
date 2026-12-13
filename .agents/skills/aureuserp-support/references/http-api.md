# support HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::name('admin.api.v1.support.')->prefix('admin/api/v1/support')->middleware(['auth:sanctum'])->group(function () { Route::apiResource('currencies', CurrencyController::class);`
- `Route::apiResource('currencies.rates', CurrencyRateController::class);`
- `Route::softDeletableApiResource('banks', BankController::class);`
- `Route::apiResource('countries', CountryController::class)->only(['index', 'show']);`
- `Route::apiResource('states', StateController::class);`
- `Route::apiResource('uom-categories', UOMCategoryController::class);`
- `Route::softDeletableApiResource('uom-categories.uoms', UOMController::class);`

### `routes/web.php`

- `Route::get('img/{path}', ImageController::class) ->where('path', '.*') ->name('support.image');`

## Controllers and endpoint effects

### `BankController`

- File: `src/Http/Controllers/API/V1/BankController.php`
- Public methods:
  - `index()`
  - `store(BankRequest $request)`
  - `show(string $id)`
  - `update(BankRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `Controller`

- File: `src/Http/Controllers/API/V1/Controller.php`
- Public endpoint methods: none detected.

### `CountryController`

- File: `src/Http/Controllers/API/V1/CountryController.php`
- Public methods:
  - `index()`
  - `show(string $id)`
- Gate abilities: `viewAny`, `view`

### `CurrencyController`

- File: `src/Http/Controllers/API/V1/CurrencyController.php`
- Public methods:
  - `index()`
  - `store(CurrencyRequest $request)`
  - `show(string $id)`
  - `update(CurrencyRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `CurrencyRateController`

- File: `src/Http/Controllers/API/V1/CurrencyRateController.php`
- Public methods:
  - `index(string $currency)`
  - `store(CurrencyRateRequest $request, string $currency)`
  - `show(string $currency, string $rate)`
  - `update(CurrencyRateRequest $request, string $currency, string $rate)`
  - `destroy(string $currency, string $rate)`
- Gate abilities: `view`, `update`, `delete`

### `StateController`

- File: `src/Http/Controllers/API/V1/StateController.php`
- Public methods:
  - `index()`
  - `store(StateRequest $request)`
  - `show(string $id)`
  - `update(StateRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `UOMCategoryController`

- File: `src/Http/Controllers/API/V1/UOMCategoryController.php`
- Public methods:
  - `index()`
  - `store(UOMCategoryRequest $request)`
  - `show(string $id)`
  - `update(UOMCategoryRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

### `UOMController`

- File: `src/Http/Controllers/API/V1/UOMController.php`
- Public methods:
  - `index(string $uomCategory)`
  - `store(UOMRequest $request, string $uomCategory)`
  - `show(string $uomCategory, string $uom)`
  - `update(UOMRequest $request, string $uomCategory, string $uom)`
  - `destroy(string $uomCategory, string $uom)`
  - `restore(string $uomCategory, string $uom)`
  - `forceDestroy(string $uomCategory, string $uom)`
- Gate abilities: `view`, `update`

### `CompanyContextController`

- File: `src/Http/Controllers/CompanyContextController.php`
- Public methods:
  - `set(Request $request)`
- Action/model targets detected: `CompanyContext`

### `ImageCacheController`

- File: `src/Http/Controllers/ImageCacheController.php`
- Public methods:
  - `getImage($filename)`
  - `getImageFromUrl($url)`

### `ImageController`

- File: `src/Http/Controllers/ImageController.php`
- Public methods:
  - `__invoke(Request $request, string $path, ImageService $service): StreamedResponse`

## Form Request writable fields

- `src/Http/Requests/BankRequest.php`: `name`, `code`, `email`, `phone`, `street1`, `street2`, `city`, `zip`, `state_id`, `country_id`
- `src/Http/Requests/CountryRequest.php`: `name`, `code`, `phone_code`, `currency_id`, `state_required`, `zip_required`
- `src/Http/Requests/CurrencyRateRequest.php`: `name`, `rate`, `company_id`
- `src/Http/Requests/CurrencyRequest.php`: `name`, `symbol`, `iso_numeric`, `decimal_places`, `full_name`, `rounding`, `active`
- `src/Http/Requests/StateRequest.php`: `name`, `code`, `country_id`
- `src/Http/Requests/UOMCategoryRequest.php`: `name`
- `src/Http/Requests/UOMRequest.php`: `type`, `name`, `factor`, `rounding`, `category_id`

## JSON Resource fields

- `src/Http/Resources/V1/ActivityPlanResource.php`: `id`, `name`, `plugin`, `is_active`, `created_at`, `updated_at`, `deleted_at`, `company`, `creator`, `activity_types`, `activity_plan_templates`
- `src/Http/Resources/V1/ActivityPlanTemplateResource.php`: `id`, `sort`, `delay_count`, `delay_unit`, `delay_from`, `summary`, `responsible_type`, `note`, `created_at`, `updated_at`, `activity_plan`, `activity_type`, `responsible`, `creator`, `assigned_user`
- `src/Http/Resources/V1/ActivityTypeResource.php`: `id`, `sort`, `delay_count`, `delay_unit`, `delay_from`, `icon`, `decoration_type`, `chaining_type`, `plugin`, `category`, `name`, `summary`, `default_note`, `is_active`, `keep_done`, `activity_plan_id`, `triggered_next_type_id`, `creator_id`, `default_user_id`, `created_at`, `updated_at`, `deleted_at`, `activity_plan`, `triggered_next_type`, `activity_types`, `suggested_activity_types`, `creator`, `default_user`
- `src/Http/Resources/V1/ActivityTypeSuggestionResource.php`: `id`, `activity_type`, `suggested_activity_type`
- `src/Http/Resources/V1/BankResource.php`: `id`, `name`, `code`, `email`, `phone`, `street1`, `street2`, `city`, `zip`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `state`, `country`, `creator`
- `src/Http/Resources/V1/CalendarAttendanceResource.php`: `id`, `name`, `day_period`, `dayofweek`, `week_type`, `day_from`, `day_to`, `duration_days`, `duration_hours`, `hour_from`, `hour_to`, `sequence`, `display_type`, `calendar_id`, `created_at`, `updated_at`, `calendar`
- `src/Http/Resources/V1/CalendarResource.php`: `id`, `name`, `timezone`, `hours_per_day`, `is_active`, `two_weeks_calendar`, `flexible_hours`, `full_time_required_hours`, `creator_id`, `company_id`, `created_at`, `updated_at`, `deleted_at`, `creator`, `company`, `attendance`
- `src/Http/Resources/V1/CompanyResource.php`: `id`, `sort`, `name`, `tax_id`, `registration_number`, `email`, `phone`, `mobile`, `street1`, `street2`, `city`, `zip`, `logo`, `color`, `is_active`, `founded_date`, `website`, `country_id`, `state_id`, `currency_id`, `parent_id`, `partner_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `country`, `state`, `currency`, `parent`, `partner`, `creator`, `branches`
- `src/Http/Resources/V1/CountryResource.php`: `id`, `name`, `code`, `phone_code`, `state_required`, `zip_required`, `currency_id`, `created_at`, `updated_at`, `currency`, `states`
- `src/Http/Resources/V1/CurrencyRateResource.php`: `id`, `name`, `rate`, `inverse_rate`, `currency_id`, `company_id`, `creator_id`, `created_at`, `updated_at`, `currency`, `company`, `creator`
- `src/Http/Resources/V1/CurrencyResource.php`: `id`, `name`, `symbol`, `iso_numeric`, `decimal_places`, `full_name`, `rounding`, `active`, `created_at`, `updated_at`
- `src/Http/Resources/V1/EmailLogResource.php`: `id`, `recipient_email`, `recipient_name`, `subject`, `status`, `error_message`, `sent_at`, `created_at`, `updated_at`
- `src/Http/Resources/V1/EmailTemplateResource.php`: `id`, `code`, `name`, `subject`, `content`, `description`, `is_active`, `sender_name`, `created_at`, `updated_at`, `deleted_at`
- `src/Http/Resources/V1/StateResource.php`: `id`, `name`, `code`, `country_id`, `created_at`, `updated_at`, `country`
- `src/Http/Resources/V1/UOMCategoryResource.php`: `id`, `name`, `created_at`, `updated_at`, `uoms`, `creator`
- `src/Http/Resources/V1/UOMResource.php`: `id`, `type`, `name`, `factor`, `rounding`, `category_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `category`, `creator`
- `src/Http/Resources/V1/UTMMediumResource.php`: `id`, `name`, `created_at`, `updated_at`, `creator`
- `src/Http/Resources/V1/UTMSourceResource.php`: `id`, `name`, `created_at`, `updated_at`, `creator`
- `src/Http/Resources/V1/UtmCampaignResource.php`: `id`, `name`, `title`, `color`, `is_active`, `is_auto_campaign`, `created_at`, `updated_at`, `user`, `stage`, `company`, `creator`
- `src/Http/Resources/V1/UtmStageResource.php`: `id`, `sort`, `name`, `created_at`, `updated_at`, `creator`
