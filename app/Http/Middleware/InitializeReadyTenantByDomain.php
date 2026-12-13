<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use App\Models\Tenant;
use Stancl\Tenancy\Contracts\TenantCouldNotBeIdentifiedException;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;

class InitializeReadyTenantByDomain extends InitializeTenancyByDomain
{
    public function initializeTenancy($request, $next, ...$resolverArguments): mixed
    {
        try {
            $tenant = $this->resolver->resolve(...$resolverArguments);
        } catch (TenantCouldNotBeIdentifiedException $exception) {
            if (static::$onFail !== null) {
                return (static::$onFail)($exception, $request, $next);
            }

            throw $exception;
        }

        self::ensureReady($tenant);

        $this->tenancy->initialize($tenant);

        return $next($request);
    }

    public static function ensureReady(Tenant $tenant): void
    {
        abort_unless($tenant->isReadyForRequests(), 503, __('Tenant setup is unavailable.'));
    }
}
