<?php

namespace App\Providers;

use App\Filament\Support\View\Components\ButtonComponent;
use Filament\Support\View\Components\ButtonComponent as BaseButtonComponent;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use RuntimeException;
use Webkul\Security\Models\User;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(Authenticatable::class, User::class);

        $this->app->bind(BaseButtonComponent::class, ButtonComponent::class);
    }

    public function boot(): void
    {
        if (app()->environment('production')) {
            URL::forceScheme('https');
        }

        URL::formatHostUsing(static function (string $root, ?Route $route): string {
            if (! $route?->named('filament.*.auth.password-reset.reset')) {
                return $root;
            }

            $appUrl = rtrim((string) config('app.url'), '/');

            if (! in_array(parse_url($appUrl, PHP_URL_SCHEME), ['http', 'https'], true) || blank(parse_url($appUrl, PHP_URL_HOST))) {
                throw new RuntimeException('APP_URL must be an absolute http(s) URL to generate password reset links.');
            }

            return URL::formatRoot(URL::formatScheme(), $appUrl);
        });
    }
}
