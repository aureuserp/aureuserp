<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources\TableSessionResource\Pages;

use Filament\Resources\Pages\ListRecords;
use Webkul\RestaurantTables\Filament\Resources\TableSessionResource;

class ListTableSessions extends ListRecords
{
    protected static string $resource = TableSessionResource::class;
}
