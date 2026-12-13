# partners HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::name('admin.api.v1.partners.')->prefix('admin/api/v1/partners')->middleware(['auth:sanctum'])->group(function () { Route::apiResource('titles', TitleController::class);`
- `Route::softDeletableApiResource('tags', TagController::class);`
- `Route::softDeletableApiResource('industries', IndustryController::class);`
- `Route::softDeletableApiResource('partners', PartnerController::class);`
- `Route::softDeletableApiResource('partners.addresses', AddressController::class);`
- `Route::softDeletableApiResource('partners.bank-accounts', BankAccountController::class);`

## Controllers and endpoint effects

### `AddressController`

- File: `src/Http/Controllers/API/V1/AddressController.php`
- Public methods:
  - `index(string $partner)`
  - `store(AddressRequest $request, string $partner)`
  - `show(string $partner, string $address)`
  - `update(AddressRequest $request, string $partner, string $address)`
  - `destroy(string $partner, string $address)`
  - `restore(string $partner, string $address)`
  - `forceDestroy(string $partner, string $address)`
- Gate abilities: `view`, `update`

### `BankAccountController`

- File: `src/Http/Controllers/API/V1/BankAccountController.php`
- Public methods:
  - `index(string $partner)`
  - `store(BankAccountRequest $request, string $partner)`
  - `show(string $partner, string $bankAccount)`
  - `update(BankAccountRequest $request, string $partner, string $bankAccount)`
  - `destroy(string $partner, string $bankAccount)`
  - `restore(string $partner, string $bankAccount)`
  - `forceDestroy(string $partner, string $bankAccount)`
- Gate abilities: `view`, `update`

### `Controller`

- File: `src/Http/Controllers/API/V1/Controller.php`
- Public endpoint methods: none detected.

### `IndustryController`

- File: `src/Http/Controllers/API/V1/IndustryController.php`
- Public methods:
  - `index()`
  - `store(IndustryRequest $request)`
  - `show(string $id)`
  - `update(IndustryRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `PartnerController`

- File: `src/Http/Controllers/API/V1/PartnerController.php`
- Public methods:
  - `index()`
  - `store(PartnerRequest $request)`
  - `show(string $id)`
  - `update(PartnerRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `TagController`

- File: `src/Http/Controllers/API/V1/TagController.php`
- Public methods:
  - `index()`
  - `store(TagRequest $request)`
  - `show(string $id)`
  - `update(TagRequest $request, string $id)`
  - `destroy(string $id)`
  - `restore(string $id)`
  - `forceDestroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`, `restore`, `forceDelete`

### `TitleController`

- File: `src/Http/Controllers/API/V1/TitleController.php`
- Public methods:
  - `index()`
  - `store(TitleRequest $request)`
  - `show(string $id)`
  - `update(TitleRequest $request, string $id)`
  - `destroy(string $id)`
- Gate abilities: `viewAny`, `create`, `view`, `update`, `delete`

## Form Request writable fields

- `src/Http/Requests/AddressRequest.php`: `sub_type`, `name`, `email`, `phone`, `mobile`, `street1`, `street2`, `city`, `zip`, `state_id`, `country_id`
- `src/Http/Requests/BankAccountRequest.php`: `account_number`, `can_send_money`, `bank_id`
- `src/Http/Requests/IndustryRequest.php`: `name`, `description`
- `src/Http/Requests/PartnerRequest.php`: `account_type`, `name`, `email`, `phone`, `mobile`, `avatar`, `job_title`, `website`, `tax_id`, `company_registry`, `reference`, `color`, `street1`, `street2`, `city`, `zip`, `state_id`, `country_id`, `parent_id`, `title_id`, `company_id`, `industry_id`, `user_id`
- `src/Http/Requests/TagRequest.php`: `name`, `color`
- `src/Http/Requests/TitleRequest.php`: `name`, `short_name`

## JSON Resource fields

- `src/Http/Resources/V1/AddressResource.php`: `id`, `sub_type`, `name`, `email`, `phone`, `mobile`, `street1`, `street2`, `city`, `zip`, `country_id`, `state_id`, `parent_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `country`, `state`, `parent`, `creator`
- `src/Http/Resources/V1/BankAccountResource.php`: `id`, `account_number`, `account_holder_name`, `can_send_money`, `bank_id`, `created_at`, `updated_at`, `bank`
- `src/Http/Resources/V1/IndustryResource.php`: `id`, `name`, `description`, `creator_id`, `created_at`, `updated_at`, `creator`
- `src/Http/Resources/V1/PartnerResource.php`: `id`, `account_type`, `sub_type`, `name`, `email`, `phone`, `mobile`, `avatar`, `avatar_url`, `job_title`, `website`, `tax_id`, `company_registry`, `reference`, `is_active`, `color`, `street1`, `street2`, `city`, `zip`, `country_id`, `state_id`, `parent_id`, `title_id`, `company_id`, `industry_id`, `user_id`, `creator_id`, `created_at`, `updated_at`, `deleted_at`, `country`, `state`, `parent`, `title`, `company`, `industry`, `user`, `creator`, `addresses`, `contacts`, `bank_accounts`, `tags`
- `src/Http/Resources/V1/TagResource.php`: `id`, `name`, `color`, `creator_id`, `created_at`, `updated_at`, `creator`
- `src/Http/Resources/V1/TitleResource.php`: `id`, `name`, `short_name`, `creator_id`, `created_at`, `updated_at`, `creator`
