<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources\EdgeDevices\Pages;

use App\Models\EdgeDevice;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Webkul\RestaurantPos\Filament\Resources\EdgeDevices\EdgeDeviceResource;

class ManageEdgeDevices extends ManageRecords
{
    protected static string $resource = EdgeDeviceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->mutateDataUsing(function (array $data): array {
                    $data['status'] = 'pending';

                    return $data;
                })
                ->after(function (EdgeDevice $record): void {
                    $token = $record->generatePairingToken();
                    Notification::make()
                        ->success()
                        ->title(__('admin.plugins.restaurant_pos.edge_device_created'))
                        ->body($token)
                        ->persistent()
                        ->send();
                }),
        ];
    }
}
