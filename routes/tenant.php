<?php

declare(strict_types=1);

use App\Http\Controllers\Api\Edge\EdgeBroadcastAuthController;
use App\Http\Controllers\Api\Edge\EdgeDeviceController;
use App\Http\Controllers\Api\Edge\EdgePairingController;
use App\Http\Controllers\Api\Edge\EdgePullController;
use App\Http\Controllers\Api\Edge\SyncEventController;
use App\Http\Controllers\CustomerOrderTrackingController;
use App\Http\Controllers\TenantBlogController;
use App\Http\Controllers\TenantHomeController;
use App\Http\Controllers\TenantReservationController;
use App\Http\Controllers\TenantWebsitePageController;
use App\Http\Middleware\InitializeReadyTenantByDomain;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

/*
|--------------------------------------------------------------------------
| Tenant Routes
|--------------------------------------------------------------------------
|
| Here you can register the tenant routes for your application.
| These routes are loaded by the TenantRouteServiceProvider.
|
| Feel free to customize them however you want. Good luck!
|
*/

Route::middleware([
    'web',
    InitializeReadyTenantByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function () {
    Route::get('/', TenantHomeController::class)->name('tenant.home');
    Route::post('/reservations', TenantReservationController::class)
        ->middleware(['tenant.plugin:restaurant-tables', 'throttle:8,1'])
        ->name('tenant.reservations.store');
    Route::get('/articles/{locale}/{slug}/cover/{size}', [TenantBlogController::class, 'cover'])
        ->whereIn('locale', ['ar', 'en'])->whereIn('size', ['thumb', 'banner'])
        ->middleware('tenant.plugin:blogs')->name('tenant.blog.cover');
    Route::get('/articles/{locale}/{slug}', TenantBlogController::class)
        ->whereIn('locale', ['ar', 'en'])->middleware('tenant.plugin:blogs')->name('tenant.blog.show');
    Route::get('/pages/{page:slug}', TenantWebsitePageController::class)->name('tenant.pages.show');

    Route::get('/tenant/health', fn () => response()->json([
        'status'    => 'ok',
        'tenant_id' => tenant('id'),
    ]))->name('tenant.health');

    Route::get('/orders/track/{token}', [CustomerOrderTrackingController::class, 'show'])
        ->middleware('throttle:60,1')
        ->name('tenant.orders.track');
    Route::get('/orders/track/{token}/status', [CustomerOrderTrackingController::class, 'status'])
        ->middleware('throttle:120,1')
        ->name('tenant.orders.track.status');
});

Route::middleware([
    'api',
    InitializeReadyTenantByDomain::class,
    PreventAccessFromCentralDomains::class,
])->group(function (): void {
    Route::prefix('admin/api/v1/edge-devices')
        ->middleware(['auth:sanctum', 'edge.admin'])
        ->group(function (): void {
            Route::get('/', [EdgeDeviceController::class, 'index'])->name('tenant.edge-devices.index');
            Route::post('/', [EdgeDeviceController::class, 'store'])->name('tenant.edge-devices.store');
            Route::patch('{edgeDevice}/accounting', [EdgeDeviceController::class, 'updateAccounting'])->name('tenant.edge-devices.accounting.update');
            Route::post('{edgeDevice}/rotate-token', [EdgeDeviceController::class, 'rotate'])->name('tenant.edge-devices.rotate');
            Route::post('{edgeDevice}/pairing-token', [EdgeDeviceController::class, 'pairingToken'])->name('tenant.edge-devices.pairing-token');
            Route::post('{edgeDevice}/revoke', [EdgeDeviceController::class, 'revoke'])->name('tenant.edge-devices.revoke');
        });

    Route::post('api/v1/edge/pair', EdgePairingController::class)
        ->middleware('throttle:10,1')
        ->name('tenant.edge.pair');

    Route::post('api/v1/edge/sync/events', SyncEventController::class)
        ->middleware(['auth:sanctum', 'edge.device:edge:sync', 'edge.signature', 'throttle:120,1'])
        ->name('tenant.edge.sync.events');

    Route::get('api/v1/edge/sync/pull', EdgePullController::class)
        ->middleware(['auth:sanctum', 'edge.device:edge:sync', 'edge.signature', 'throttle:120,1'])
        ->name('tenant.edge.sync.pull');

    Route::post('api/v1/edge/broadcasting/auth', EdgeBroadcastAuthController::class)
        ->middleware(['auth:sanctum', 'edge.device:edge:sync', 'edge.signature', 'throttle:120,1'])
        ->name('tenant.edge.broadcasting.auth');
});
