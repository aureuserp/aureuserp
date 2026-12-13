<?php

use Webkul\QrOrdering\Filament\Resources\OrderIntentResource;
use Webkul\QrOrdering\Filament\Resources\QrChannelResource;

return [
    'resources' => [
        'manage' => [
            QrChannelResource::class   => ['view_any', 'view', 'create', 'update', 'delete', 'delete_any'],
            OrderIntentResource::class => ['view_any', 'view', 'update'],
        ],
        'exclude' => [],
    ],
];
