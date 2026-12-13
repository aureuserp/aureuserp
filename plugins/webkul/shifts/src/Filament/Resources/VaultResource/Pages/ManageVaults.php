<?php

declare(strict_types=1);

namespace Webkul\Shifts\Filament\Resources\VaultResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;
use Webkul\Shifts\Filament\Resources\VaultResource;

class ManageVaults extends ManageRecords
{
    protected static string $resource = VaultResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
