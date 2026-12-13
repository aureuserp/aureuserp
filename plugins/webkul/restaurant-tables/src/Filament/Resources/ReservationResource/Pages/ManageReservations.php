<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources\ReservationResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Webkul\RestaurantTables\Actions\SaveReservation;
use Webkul\RestaurantTables\Filament\Resources\ReservationResource;

class ManageReservations extends ManageRecords
{
    protected static string $resource = ReservationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->using(fn (array $data) => app(SaveReservation::class)->execute($data)),
        ];
    }
}
