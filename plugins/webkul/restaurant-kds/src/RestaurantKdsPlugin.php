<?php

namespace Webkul\RestaurantKds;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Webkul\RestaurantKds\Filament\Resources\StationResource;

class RestaurantKdsPlugin implements Plugin
{
    public function getId(): string
    {
        return 'restaurant-kds';
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public function register(Panel $panel): void
    {
        $panel->when($panel->getId() === 'admin', function (Panel $panel): void {
            $panel->resources([
                StationResource::class,
            ]);
        });
    }

    public function boot(Panel $panel): void {}
}
