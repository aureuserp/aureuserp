<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources\WaitlistEntryResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Webkul\RestaurantTables\Filament\Resources\WaitlistEntryResource;

class ManageWaitlistEntries extends ManageRecords
{
    protected static string $resource = WaitlistEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
