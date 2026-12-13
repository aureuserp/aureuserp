<?php

namespace Webkul\RestaurantPos\Filament\Resources\Profiles\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Webkul\RestaurantPos\Filament\Resources\Profiles\ProfileResource;

class ManageProfiles extends ManageRecords
{
    protected static string $resource = ProfileResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
