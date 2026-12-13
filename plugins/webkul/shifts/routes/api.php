<?php

declare(strict_types=1);

use App\Http\Middleware\InitializeReadyTenantByDomain;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;
use Webkul\Shifts\Http\Controllers\Api\ShiftController;

Route::prefix('api/v1/shifts')
    ->name('api.v1.shifts.')
    ->middleware([
        'api',
        InitializeReadyTenantByDomain::class,
        PreventAccessFromCentralDomains::class,
        'tenant.plugin:shifts',
        'auth:sanctum',
    ])->group(function (): void {
        Route::post('open', [ShiftController::class, 'open'])->name('open');
        Route::get('current', [ShiftController::class, 'current'])->name('current');
        Route::post('{shift}/movements', [ShiftController::class, 'recordMovement'])->name('movements');
        Route::post('{shift}/close', [ShiftController::class, 'close'])->name('close');
        Route::get('{shift}/z-report', [ShiftController::class, 'zReport'])->name('z-report');
    });
