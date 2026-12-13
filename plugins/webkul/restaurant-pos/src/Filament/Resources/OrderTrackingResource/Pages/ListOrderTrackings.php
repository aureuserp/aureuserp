<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources\OrderTrackingResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Webkul\RestaurantPos\Filament\Resources\OrderTrackingResource;

class ListOrderTrackings extends ListRecords
{
    protected static string $resource = OrderTrackingResource::class;

    public function getTitle(): string
    {
        return __('restaurant-pos::filament.tracking_admin.title');
    }
}
