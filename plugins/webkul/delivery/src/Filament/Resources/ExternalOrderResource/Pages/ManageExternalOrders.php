<?php

declare(strict_types=1);

namespace Webkul\Delivery\Filament\Resources\ExternalOrderResource\Pages;

use Filament\Resources\Pages\ManageRecords;
use Webkul\Delivery\Filament\Resources\ExternalOrderResource;

class ManageExternalOrders extends ManageRecords
{
    protected static string $resource = ExternalOrderResource::class;
}
