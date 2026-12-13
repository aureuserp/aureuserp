<?php

namespace Webkul\RestaurantPos;

use Filament\Contracts\Plugin;
use Filament\Panel;
use WallaceMartinss\FilamentEvolution\FilamentEvolutionPlugin;
use Webkul\RestaurantPos\Filament\Resources\BranchSyncCenterResource;
use Webkul\RestaurantPos\Filament\Resources\EdgeDevices\EdgeDeviceResource;
use Webkul\RestaurantPos\Filament\Resources\InventoryWasteResource;
use Webkul\RestaurantPos\Filament\Resources\MenuResource;
use Webkul\RestaurantPos\Filament\Resources\ModifierGroupResource;
use Webkul\RestaurantPos\Filament\Resources\OrderTrackingResource;
use Webkul\RestaurantPos\Filament\Resources\OrderTypeAssignmentResource;
use Webkul\RestaurantPos\Filament\Resources\OrderTypeResource;
use Webkul\RestaurantPos\Filament\Resources\Profiles\ProfileResource;
use Webkul\RestaurantPos\Filament\Resources\RecipeResource;
use Webkul\RestaurantPos\Filament\Resources\ScheduledOrderResource;
use Webkul\RestaurantPos\Filament\Resources\TerminalResource;
use Webkul\RestaurantPos\Filament\Widgets\EdgeConnectivityWidget;

class RestaurantPosPlugin implements Plugin
{
    public function getId(): string
    {
        return 'restaurant-pos';
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public function register(Panel $panel): void
    {
        $panel->when($panel->getId() === 'admin', function (Panel $panel): void {
            $panel->plugin(FilamentEvolutionPlugin::make()->viewMessageHistory()->viewWebhookLogs());
            $panel->resources([
                BranchSyncCenterResource::class,
                EdgeDeviceResource::class,
                ProfileResource::class,
                MenuResource::class,
                ModifierGroupResource::class,
                RecipeResource::class,
                InventoryWasteResource::class,
                OrderTypeResource::class,
                OrderTypeAssignmentResource::class,
                TerminalResource::class,
                ScheduledOrderResource::class,
                OrderTrackingResource::class,
            ]);
            $panel->widgets([
                EdgeConnectivityWidget::class,
            ]);
        });
    }

    public function boot(Panel $panel): void {}
}
