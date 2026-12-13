<?php

use App\Http\Middleware\InitializeReadyTenantByDomain;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use Webkul\RestaurantReports\Http\Controllers\RestaurantReportController;

Route::prefix('admin/api/v1/restaurant-reports')->middleware([InitializeReadyTenantByDomain::class, PreventAccessFromCentralDomains::class, 'tenant.plugin:restaurant-reports', 'auth:sanctum'])->group(function (): void {
    Route::get('overview', [RestaurantReportController::class, 'overview']);
    Route::get('daily', [RestaurantReportController::class, 'daily']);
    Route::get('management-summary', [RestaurantReportController::class, 'managementSummary']);
    Route::get('operational-performance', [RestaurantReportController::class, 'operationalPerformance']);
    Route::get('comprehensive', [RestaurantReportController::class, 'comprehensive']);
    Route::get('terminal-performance', [RestaurantReportController::class, 'terminalPerformance']);
});
