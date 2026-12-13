<?php

declare(strict_types=1);

namespace Webkul\Shifts\Filament\Resources\ShiftResource\Pages;

use Filament\Resources\Pages\ManageRecords;
use Webkul\Shifts\Filament\Resources\ShiftResource;

class ManageShifts extends ManageRecords
{
    protected static string $resource = ShiftResource::class;
}
