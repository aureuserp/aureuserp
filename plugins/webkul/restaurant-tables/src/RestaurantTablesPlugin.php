<?php

namespace Webkul\RestaurantTables;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Webkul\RestaurantTables\Filament\Resources\FloorResource;
use Webkul\RestaurantTables\Filament\Resources\ReservationResource;
use Webkul\RestaurantTables\Filament\Resources\RestaurantTableResource;
use Webkul\RestaurantTables\Filament\Resources\TableSessionResource;
use Webkul\RestaurantTables\Filament\Resources\WaitlistEntryResource;

class RestaurantTablesPlugin implements Plugin
{
    public function getId(): string
    {
        return 'restaurant-tables';
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public function register(Panel $panel): void
    {
        $panel->when($panel->getId() === 'admin', function (Panel $panel): void {
            $panel->resources([
                FloorResource::class,
                RestaurantTableResource::class,
                TableSessionResource::class,
                WaitlistEntryResource::class,
                ReservationResource::class,
            ]);
        });
    }

    public function boot(Panel $panel): void {}
}
