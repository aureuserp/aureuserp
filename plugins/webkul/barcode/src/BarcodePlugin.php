<?php

namespace Webkul\Barcode;

use Filament\Contracts\Plugin;
use Filament\Panel;

class BarcodePlugin implements Plugin
{
    public function getId(): string
    {
        return 'barcode';
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public function register(Panel $panel): void
    {
        $panel->when($panel->getId() == 'admin', function (Panel $panel): void {
            $panel->discoverPages(
                in: __DIR__.'/Filament/Pages',
                for: 'Webkul\\Barcode\\Filament\\Pages'
            );
        });
    }

    public function boot(Panel $panel): void
    {
        //
    }
}
