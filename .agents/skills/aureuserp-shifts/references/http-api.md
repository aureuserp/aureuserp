# shifts HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::prefix('api/v1/shifts') ->name('api.v1.shifts.') ->middleware([ 'api', InitializeTenancyByDomain::class, PreventAccessFromCentralDomains::class, 'tenant.plugin:shifts', 'auth:sanctum', ])->group(function (): void { Route::post('open', [ShiftController::class, 'open'])->name('open');`
- `Route::get('current', [ShiftController::class, 'current'])->name('current');`
- `Route::post('{shift}/movements', [ShiftController::class, 'recordMovement'])->name('movements');`
- `Route::post('{shift}/close', [ShiftController::class, 'close'])->name('close');`
- `Route::get('{shift}/z-report', [ShiftController::class, 'zReport'])->name('z-report');`

## Controllers and endpoint effects

### `ShiftController`

- File: `src/Http/Controllers/Api/ShiftController.php`
- Public methods:
  - `open(OpenShiftRequest $request, OpenShiftAction $action): JsonResponse`
  - `current(Request $request): JsonResponse`
  - `recordMovement(CashMovementRequest $request, Shift|string|int $shift, RecordCashMovementAction $action): JsonResponse`
  - `close(CloseShiftRequest $request, Shift|string|int $shift, CloseShiftAction $action): JsonResponse`
  - `zReport(Shift|string|int $shift, GenerateZReportAction $action): JsonResponse`
- Action/model targets detected: `Shift`

## Form Request writable fields

- `src/Http/Requests/CashMovementRequest.php`: `type`, `amount`, `reason_category`, `description`, `authorized_by_id`
- `src/Http/Requests/CloseShiftRequest.php`: `actual_counted_cash`, `cash_sales`, `cash_returns`, `card_sales`, `other_sales`, `gross_sales`, `net_sales`, `total_tax`, `total_discounts`, `total_orders`, `voided_orders`, `cash_denominations`, `variance_reason`, `approved_by_user_id`
- `src/Http/Requests/OpenShiftRequest.php`: `vault_id`, `opening_float`, `company_id`, `notes`

## JSON Resource fields

- No plugin JsonResource classes found.
