<?php

declare(strict_types=1);

namespace Webkul\RestaurantKds\Filament\Resources\StationResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Webkul\RestaurantKds\Filament\Resources\StationResource;

class ManageStations extends ManageRecords
{
    protected static string $resource = StationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label(__('restaurant-kds::filament.stations.actions.create')),
        ];
    }
}
