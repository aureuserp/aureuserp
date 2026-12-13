<?php

use Webkul\Shifts\Filament\Resources\ShiftResource;
use Webkul\Shifts\Filament\Resources\VaultResource;

return [
    'resources' => [
        'manage' => [
            ShiftResource::class => ['view_any', 'view', 'create', 'update'],
            VaultResource::class => ['view_any', 'view', 'create', 'update', 'delete', 'delete_any'],
        ],
        'exclude' => [],
    ],
];
