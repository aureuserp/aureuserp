<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources\BranchSyncCenterResource\Tables;

use App\Actions\Edge\ProcessSyncInboxEvents;
use App\Models\EdgeDevice;
use App\Models\SyncInboxEvent;
use App\Models\SyncOutboxMessage;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BranchSyncCenterTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->poll('10s')
            ->defaultSort('last_seen_at', 'desc')
            ->columns([
                TextColumn::make('name')->label('Branch Edge')->searchable()->sortable(),
                TextColumn::make('company.name')->label('الفرع')->placeholder('غير محدد'),
                TextColumn::make('connection_state')
                    ->label('الاتصال')
                    ->state(fn (EdgeDevice $record): string => match ($record->connectionState()) {
                        'online'   => 'متصل',
                        'degraded' => 'الاتصال متأخر',
                        default    => 'غير متصل',
                    })
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'متصل'          => 'success',
                        'الاتصال متأخر' => 'warning',
                        default         => 'danger',
                    }),
                TextColumn::make('configuration_state')
                    ->label('الإعدادات')
                    ->state(fn (EdgeDevice $record): string => $record->desired_config_version !== null
                        && $record->desired_config_version === $record->reported_config_version ? 'متطابقة' : 'تحتاج تحديث')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'متطابقة' ? 'success' : 'warning'),
                TextColumn::make('reported_config_version')->label('الإصدار المطبق')->copyable()->placeholder('—'),
                TextColumn::make('pending_sync_count')->label('العمليات المنتظرة')->badge()->sortable(),
                TextColumn::make('last_seen_at')->label('آخر اتصال')->since()->dateTimeTooltip()->sortable(),
                TextColumn::make('config_applied_at')->label('آخر تطبيق للإعدادات')->since()->placeholder('—'),
                TextColumn::make('last_sync_error')->label('آخر خطأ')->limit(50)->tooltip(fn (EdgeDevice $record): ?string => $record->last_sync_error),
            ])
            ->recordActions([
                Action::make('refreshConfiguration')
                    ->label('إجبار تحديث الإعدادات')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->requiresConfirmation()
                    ->action(function (EdgeDevice $record): void {
                        $record->forceFill(['config_refresh_requested_at' => now()])->save();
                        Notification::make()->success()->title('سيتم إرسال أحدث إعدادات عند اتصال الـEdge القادم')->send();
                    }),
                Action::make('retryFailed')
                    ->label('إعادة محاولة الفاشل')
                    ->icon('heroicon-o-arrow-path')
                    ->requiresConfirmation()
                    ->action(function (EdgeDevice $record): void {
                        SyncInboxEvent::query()
                            ->where('source_edge_device_id', $record->getKey())
                            ->where('status', 'failed')
                            ->each(function (SyncInboxEvent $event) use ($record): void {
                                try {
                                    $event->update(['status' => 'received', 'error' => null]);
                                    app(ProcessSyncInboxEvents::class)->process([
                                        'event_id'   => $event->event_id,
                                        'event_type' => $event->event_type,
                                        'payload'    => $event->payload,
                                    ], $record);
                                } catch (\Throwable $exception) {
                                    $event->update(['status' => 'failed', 'error' => $exception->getMessage()]);
                                }
                            });
                        SyncOutboxMessage::query()
                            ->where(function ($query) use ($record): void {
                                $query->whereNull('target_edge_device_id')->orWhere('target_edge_device_id', $record->getKey());
                            })
                            ->where('status', 'failed')
                            ->update(['status' => 'pending', 'attempts' => 0, 'last_error' => null, 'available_at' => now()]);
                        Notification::make()->success()->title('تمت إعادة الرسائل الفاشلة إلى طابور المعالجة')->send();
                    }),
            ]);
    }
}
