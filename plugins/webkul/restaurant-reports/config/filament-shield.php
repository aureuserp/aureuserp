<?php

use Webkul\RestaurantReports\Filament\Pages\FoodCostWasteReport;
use Webkul\RestaurantReports\Filament\Pages\RestaurantDashboard;
use Webkul\RestaurantReports\Filament\Pages\ShiftAuditReport;

return [
    'pages' => [
        'manage' => [
            RestaurantDashboard::class  => ['view'],
            ShiftAuditReport::class     => ['view'],
            FoodCostWasteReport::class  => ['view'],
        ],
        'exclude' => [],
    ],
];
