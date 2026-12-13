<?php

use Webkul\RestaurantTables\Filament\Resources\FloorResource;
use Webkul\RestaurantTables\Filament\Resources\ReservationResource;
use Webkul\RestaurantTables\Filament\Resources\RestaurantTableResource;
use Webkul\RestaurantTables\Filament\Resources\TableSessionResource;
use Webkul\RestaurantTables\Filament\Resources\WaitlistEntryResource;

$basic = ['view_any', 'view', 'create', 'update'];
$delete = ['delete', 'delete_any'];

return [
    'resources' => [
        'manage' => [
            FloorResource::class            => [...$basic, ...$delete],
            RestaurantTableResource::class  => [...$basic, ...$delete],
            TableSessionResource::class     => ['view_any', 'view'],
            WaitlistEntryResource::class    => [...$basic, ...$delete],
            ReservationResource::class      => [...$basic, ...$delete],
        ],
        'exclude' => [],
    ],
];
