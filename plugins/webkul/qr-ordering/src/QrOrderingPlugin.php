<?php

namespace Webkul\QrOrdering;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Webkul\QrOrdering\Filament\Resources\OrderIntentResource;
use Webkul\QrOrdering\Filament\Resources\QrChannelResource;

class QrOrderingPlugin implements Plugin
{
    public function getId(): string
    {
        return 'qr-ordering';
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public function register(Panel $panel): void
    {
        $panel->when($panel->getId() === 'admin', function (Panel $panel): void {
            $panel->resources([
                QrChannelResource::class,
                OrderIntentResource::class,
            ]);
        });
    }

    public function boot(Panel $panel): void {}
}
