<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Stancl\Tenancy\Database\Models\Domain;
use Symfony\Component\HttpFoundation\Response;

class InitializeTenancyForLivewireRequest
{
    /** @param Closure(Request): Response $next */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->hasHeader('X-Livewire') && ! tenancy()->initialized) {
            $domain = Domain::query()
                ->where('domain', $request->getHost())
                ->first();

            if ($domain) {
                InitializeReadyTenantByDomain::ensureReady($domain->tenant);
                tenancy()->initialize($domain->tenant);
            }
        }

        return $next($request);
    }
}
