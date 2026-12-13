<?php

use App\Http\Controllers\ChatterAttachmentController;
use App\Http\Middleware\InitializeReadyTenantByDomain;
use Illuminate\Support\Facades\Route;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;

Route::get('/chatter/attachments/{attachment}', ChatterAttachmentController::class)
    ->middleware([InitializeReadyTenantByDomain::class, PreventAccessFromCentralDomains::class, 'auth:web'])
    ->whereNumber('attachment')->name('chatter.attachments.download');

$centralDomains = array_values(array_unique(array_filter([
    ...config('tenancy.central_domains', []),
    config('services.platform_api.tenant_root_domain'),
])));

foreach ($centralDomains as $index => $centralDomain) {
    Route::domain($centralDomain)
        ->get('/', fn () => view('welcome'))
        ->name($index === 0 ? 'home' : 'central.home.'.$index);
}

if (! request()->getRequestUri() == '/login') {
    Route::redirect('/login', '/admin/login')
        ->name('login');
}
