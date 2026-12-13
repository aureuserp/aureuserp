<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources\OrderTypeAssignmentResource\Pages;

use Filament\Resources\Pages\ManageRecords;
use Webkul\RestaurantPos\Filament\Resources\OrderTypeAssignmentResource;

class ManageOrderTypeAssignments extends ManageRecords
{
    protected static string $resource = OrderTypeAssignmentResource::class;
}
