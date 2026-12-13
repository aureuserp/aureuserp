<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources\FloorResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Webkul\RestaurantTables\Filament\Resources\FloorResource;

class ManageFloors extends ManageRecords
{
    protected static string $resource = FloorResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
