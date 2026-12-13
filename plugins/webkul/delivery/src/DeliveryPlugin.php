<?php

namespace Webkul\Delivery;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Webkul\Delivery\Filament\Pages\DeliveryBoard;
use Webkul\Delivery\Filament\Pages\DeliveryReport;
use Webkul\Delivery\Filament\Resources\DriverResource;
use Webkul\Delivery\Filament\Resources\ExternalOrderResource;
use Webkul\Delivery\Filament\Resources\TaskProjectionResource;
use Webkul\Delivery\Filament\Resources\ZoneResource;

class DeliveryPlugin implements Plugin
{
    public function getId(): string
    {
        return 'delivery';
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public function register(Panel $panel): void
    {
        $panel->when($panel->getId() === 'admin', function (Panel $panel): void {
            $panel->resources([
                DriverResource::class,
                ZoneResource::class,
                TaskProjectionResource::class,
                ExternalOrderResource::class,
            ]);
            $panel->pages([DeliveryBoard::class, DeliveryReport::class]);
        });
    }

    public function boot(Panel $panel): void {}
}
