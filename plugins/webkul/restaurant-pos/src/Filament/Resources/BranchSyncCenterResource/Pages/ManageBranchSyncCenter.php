<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources\BranchSyncCenterResource\Pages;

use Filament\Resources\Pages\ManageRecords;
use Webkul\RestaurantPos\Filament\Resources\BranchSyncCenterResource;

class ManageBranchSyncCenter extends ManageRecords
{
    protected static string $resource = BranchSyncCenterResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
