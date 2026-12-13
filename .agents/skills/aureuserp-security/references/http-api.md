# security HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::prefix('admin/api/v1')->group(function () { Route::post('login', [AuthController::class, 'login']);`
- `Route::prefix('admin/api/v1')->middleware(['auth:sanctum'])->group(function () { Route::post('logout', [AuthController::class, 'logout']);`

### `routes/web.php`

- `Route::middleware(['web'])->group(function () { Route::middleware('signed') ->get('invitation/{invitation}/accept', AcceptInvitation::class) ->name('security.invitation.accept');`

## Controllers and endpoint effects

### `AuthController`

- File: `src/Http/Controllers/API/V1/AuthController.php`
- Public methods:
  - `login(Request $request)`
  - `logout(Request $request)`

### `Controller`

- File: `src/Http/Controllers/API/V1/Controller.php`
- Public endpoint methods: none detected.

## Form Request writable fields

- No plugin Form Request classes found.

## JSON Resource fields

- `src/Http/Resources/V1/InvitationResource.php`: `id`, `email`, `role_id`, `token`, `accepted_at`, `created_at`, `updated_at`
- `src/Http/Resources/V1/PermissionResource.php`: `id`, `name`, `guard_name`, `created_at`, `updated_at`, `roles`
- `src/Http/Resources/V1/RoleResource.php`: `id`, `name`, `guard_name`, `created_at`, `updated_at`, `permissions`, `users`
- `src/Http/Resources/V1/TeamResource.php`: `id`, `name`, `created_at`, `updated_at`
- `src/Http/Resources/V1/UserResource.php`: `id`, `user_id`, `name`, `email`, `avatar`, `created_at`, `updated_at`
