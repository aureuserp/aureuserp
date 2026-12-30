<?php

namespace Webkul\PointOfSale\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Webkul\PointOfSale\Filament\Admin\Pages\Registers;

class AuthorizeTill
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(Registers::canAccess(), 403);

        return $next($request);
    }
}
