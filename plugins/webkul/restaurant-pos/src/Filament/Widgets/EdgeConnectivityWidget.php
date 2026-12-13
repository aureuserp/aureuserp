<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Widgets;

use App\Models\EdgeDevice;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Contracts\Support\Htmlable;

class EdgeConnectivityWidget extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected ?string $pollingInterval = '10s';

    protected function getTableHeading(): string|Htmlable|null
    {
        return 'حالة اتصال الفروع والـ Edge';
    }

    public function table(Table $table): Table
    {
        return $table
            ->query(EdgeDevice::query()->with('company')->latest('last_seen_at'))
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('company.name')->label('الفرع')->placeholder('غير محدد'),
                TextColumn::make('name')->label('جهاز Edge')->searchable(),
                TextColumn::make('connection_state')
                    ->label('الحالة')
                    ->state(fn (EdgeDevice $record): string => match ($record->connectionState()) {
                        'online'   => 'متصل',
                        'degraded' => 'الاتصال متأخر',
                        default    => 'غير متصل',
                    })
                    ->badge()
                    ->color(fn (EdgeDevice $record): string => match ($record->connectionState()) {
                        'online'   => 'success',
                        'degraded' => 'warning',
                        default    => 'danger',
                    }),
                TextColumn::make('last_seen_at')
                    ->label('آخر اتصال بالإنترنت')
                    ->since()
                    ->dateTimeTooltip()
                    ->placeholder('لم يتصل بعد'),
                TextColumn::make('pending_sync_count')
                    ->label('عمليات تنتظر الرفع')
                    ->badge()
                    ->color(fn (int $state): string => $state > 0 ? 'warning' : 'success'),
                TextColumn::make('configuration_state')
                    ->label('مزامنة الإعدادات')
                    ->state(fn (EdgeDevice $record): string => $record->desired_config_version !== null
                        && $record->desired_config_version === $record->reported_config_version ? 'متطابقة' : 'تحتاج تحديث')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'متطابقة' ? 'success' : 'warning'),
                TextColumn::make('last_sync_error')->label('آخر خطأ')->limit(40)->placeholder('لا يوجد'),
            ]);
    }
}
