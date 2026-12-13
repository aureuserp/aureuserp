# restaurant-reports HTTP API and web routes

> Generated from route, controller, Form Request, and JsonResource classes. Read middleware and policies before changing exposure or authorization.

## Routes

### `routes/api.php`

- `Route::prefix('admin/api/v1/restaurant-reports')->middleware([InitializeTenancyByDomain::class, PreventAccessFromCentralDomains::class, 'tenant.plugin:restaurant-reports', 'auth:sanctum'])->group(function (): void { Route::get('overview', [RestaurantReportController::class, 'overview']);`
- `Route::get('daily', [RestaurantReportController::class, 'daily']);`
- `Route::get('management-summary', [RestaurantReportController::class, 'managementSummary']);`
- `Route::get('operational-performance', [RestaurantReportController::class, 'operationalPerformance']);`
- `Route::get('comprehensive', [RestaurantReportController::class, 'comprehensive']);`
- `Route::get('terminal-performance', [RestaurantReportController::class, 'terminalPerformance']);`

## Controllers and endpoint effects

### `RestaurantReportController`

- File: `src/Http/Controllers/RestaurantReportController.php`
- Public methods:
  - `overview(ReportPeriodRequest $request, RestaurantOperationalReport $report): JsonResponse`
  - `daily(ReportPeriodRequest $request, RestaurantOperationalReport $report): JsonResponse`
  - `managementSummary(ReportPeriodRequest $request, RestaurantOperationalReport $report): JsonResponse`
  - `operationalPerformance(ReportPeriodRequest $request, RestaurantOperationalReport $report): JsonResponse`
  - `comprehensive(ReportPeriodRequest $request, RestaurantOperationalReport $report): JsonResponse`
  - `terminalPerformance(ReportPeriodRequest $request, RestaurantOperationalReport $report): JsonResponse`

## Form Request writable fields

- `src/Http/Requests/ReportPeriodRequest.php`: `from`, `to`, `company_id`, `terminal_id`, `user_id`, `source_channel`, `order_type_id`

## JSON Resource fields

- No plugin JsonResource classes found.
