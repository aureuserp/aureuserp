<?php

declare(strict_types=1);

namespace Webkul\QrOrdering\Filament\Resources\OrderIntentResource\Pages;

use Filament\Resources\Pages\ManageRecords;
use Webkul\QrOrdering\Filament\Resources\OrderIntentResource;

class ManageOrderIntents extends ManageRecords
{
    protected static string $resource = OrderIntentResource::class;
}
