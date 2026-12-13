<?php

use Webkul\Delivery\Filament\Resources\DriverResource;
use Webkul\Delivery\Filament\Resources\ExternalOrderResource;
use Webkul\Delivery\Filament\Resources\TaskProjectionResource;
use Webkul\Delivery\Filament\Resources\ZoneResource;

return [
    'resources' => [
        'manage' => [
            DriverResource::class         => ['view_any', 'view', 'create', 'update', 'delete', 'delete_any'],
            ZoneResource::class           => ['view_any', 'view', 'create', 'update', 'delete', 'delete_any'],
            TaskProjectionResource::class => ['view_any', 'view', 'update'],
            ExternalOrderResource::class  => ['view_any', 'view'],
        ],
        'exclude' => [],
    ],
];
