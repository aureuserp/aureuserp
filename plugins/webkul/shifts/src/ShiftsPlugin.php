<?php

declare(strict_types=1);

namespace Webkul\Shifts;

use Filament\Contracts\Plugin;
use Filament\Panel;
use Webkul\Shifts\Filament\Resources\ShiftResource;
use Webkul\Shifts\Filament\Resources\VaultResource;

class ShiftsPlugin implements Plugin
{
    public function getId(): string
    {
        return 'shifts';
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public function register(Panel $panel): void
    {
        $panel->when($panel->getId() === 'admin', function (Panel $panel): void {
            $panel->resources([
                ShiftResource::class,
                VaultResource::class,
            ]);
        });
    }

    public function boot(Panel $panel): void {}
}
