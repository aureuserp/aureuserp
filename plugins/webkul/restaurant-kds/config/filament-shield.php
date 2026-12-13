<?php

use Webkul\RestaurantKds\Filament\Resources\StationResource;

return [
    'resources' => [
        'manage' => [
            StationResource::class => ['view_any', 'view', 'create', 'update', 'delete', 'delete_any'],
        ],
        'exclude' => [],
    ],
];
