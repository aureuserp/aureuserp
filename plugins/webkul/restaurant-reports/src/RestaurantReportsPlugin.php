<?php

namespace Webkul\RestaurantReports;

use Filament\Contracts\Plugin;
use Filament\Panel;

class RestaurantReportsPlugin implements Plugin
{
    public function getId(): string
    {
        return 'restaurant-reports';
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public function register(Panel $panel): void
    {
        $panel
            ->when($panel->getId() === 'admin', function (Panel $panel) {
                $panel
                    ->discoverPages(
                        in: __DIR__.'/Filament/Pages',
                        for: 'Webkul\\RestaurantReports\\Filament\\Pages'
                    )
                    ->discoverWidgets(
                        in: __DIR__.'/Filament/Widgets',
                        for: 'Webkul\\RestaurantReports\\Filament\\Widgets'
                    );
            });
    }

    public function boot(Panel $panel): void {}
}
