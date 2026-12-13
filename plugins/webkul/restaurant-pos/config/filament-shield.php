<?php

use Webkul\RestaurantPos\Filament\Resources\BranchSyncCenterResource;
use Webkul\RestaurantPos\Filament\Resources\EdgeDevices\EdgeDeviceResource;
use Webkul\RestaurantPos\Filament\Resources\InventoryWasteResource;
use Webkul\RestaurantPos\Filament\Resources\MenuResource;
use Webkul\RestaurantPos\Filament\Resources\ModifierGroupResource;
use Webkul\RestaurantPos\Filament\Resources\OrderTypeAssignmentResource;
use Webkul\RestaurantPos\Filament\Resources\OrderTypeResource;
use Webkul\RestaurantPos\Filament\Resources\Profiles\ProfileResource;
use Webkul\RestaurantPos\Filament\Resources\RecipeResource;
use Webkul\RestaurantPos\Filament\Resources\ScheduledOrderResource;
use Webkul\RestaurantPos\Filament\Resources\TerminalResource;

$basic = ['view_any', 'view', 'create', 'update'];
$delete = ['delete', 'delete_any'];

return [
    'resources' => [
        'manage' => [
            OrderTypeResource::class           => [...$basic, ...$delete],
            OrderTypeAssignmentResource::class => ['view_any', 'view'],
            TerminalResource::class            => [...$basic, ...$delete],
            BranchSyncCenterResource::class    => ['view_any', 'view', 'update'],
            EdgeDeviceResource::class          => [...$basic, ...$delete],
            ProfileResource::class             => [...$basic, ...$delete],
            MenuResource::class                => [...$basic, ...$delete],
            ModifierGroupResource::class       => [...$basic, ...$delete],
            RecipeResource::class              => [...$basic, ...$delete],
            InventoryWasteResource::class      => ['view_any', 'view', 'create'],
            ScheduledOrderResource::class      => ['view_any', 'view', 'create', 'update'],
        ],
        'exclude' => [],
    ],
];
