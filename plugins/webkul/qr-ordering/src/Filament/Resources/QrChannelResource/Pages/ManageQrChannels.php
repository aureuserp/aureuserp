<?php

declare(strict_types=1);

namespace Webkul\QrOrdering\Filament\Resources\QrChannelResource\Pages;

use Filament\Resources\Pages\ManageRecords;
use Webkul\QrOrdering\Filament\Resources\QrChannelResource;

class ManageQrChannels extends ManageRecords
{
    protected static string $resource = QrChannelResource::class;
}
