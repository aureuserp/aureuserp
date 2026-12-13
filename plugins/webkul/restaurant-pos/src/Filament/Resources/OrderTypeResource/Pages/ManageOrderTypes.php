<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources\OrderTypeResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Webkul\RestaurantPos\Filament\Resources\OrderTypeResource;

class ManageOrderTypes extends ManageRecords
{
    protected static string $resource = OrderTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->icon('heroicon-o-plus-circle')
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title('تم إضافة نوع الطلب بنجاح / Order Type Added')
                ),
        ];
    }
}
