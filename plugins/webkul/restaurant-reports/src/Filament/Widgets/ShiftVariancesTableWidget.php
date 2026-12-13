<?php

declare(strict_types=1);

namespace Webkul\RestaurantReports\Filament\Widgets;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Webkul\RestaurantReports\Support\ReportCurrency;
use Webkul\Shifts\Models\ShiftReconciliation;

class ShiftVariancesTableWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return Schema::hasTable('shift_reconciliations');
    }

    protected function getTableHeading(): string|Htmlable|null
    {
        return 'مراقبة الخزينة وفوارق الورديات (Cash Control & Shift Variances Audit)';
    }

    public function getTableRecordKey(Model|array $record): string
    {
        return (string) ($record->id ?? 0);
    }

    public function table(Table $table): Table
    {
        $query = ShiftReconciliation::query()
            ->with(['shift.user', 'approvedByUser'])
            ->latest('id');

        return $table
            ->query($query)
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('shift.shift_number')
                    ->label('رقم الوردية (Shift #)')
                    ->searchable()
                    ->sortable()
                    ->default('-'),

                TextColumn::make('shift.user.name')
                    ->label('الكاشير (Cashier)')
                    ->searchable()
                    ->default('-'),

                TextColumn::make('created_at')
                    ->label('تاريخ الإغلاق (Closed At)')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),

                TextColumn::make('opening_float')
                    ->label('عهدة الافتتاح (Float)')
                    ->money(ReportCurrency::code())
                    ->sortable(),

                TextColumn::make('expected_cash_in_drawer')
                    ->label('المتوقع بالدرج (Expected)')
                    ->money(ReportCurrency::code())
                    ->sortable(),

                TextColumn::make('actual_counted_cash')
                    ->label('المعدود فعلياً (Counted)')
                    ->money(ReportCurrency::code())
                    ->sortable(),

                TextColumn::make('cash_variance')
                    ->label('الفارق (Variance)')
                    ->money(ReportCurrency::code())
                    ->badge()
                    ->color(fn (mixed $state): string => (float) $state < 0 ? 'danger' : ((float) $state > 0 ? 'warning' : 'success'))
                    ->formatStateUsing(function (mixed $state): string {
                        $val = (float) $state;
                        if ($val < 0) {
                            return 'عجز: '.number_format(abs($val), 2).' '.ReportCurrency::code();
                        }
                        if ($val > 0) {
                            return 'زيادة: +'.number_format($val, 2).' '.ReportCurrency::code();
                        }

                        return 'متطابق (0.00)';
                    })
                    ->sortable(),

                TextColumn::make('approvedByUser.name')
                    ->label('المشرف المعتمد')
                    ->placeholder('-'),

                TextColumn::make('variance_reason')
                    ->label('ملاحظات وسندات الفارق')
                    ->limit(30)
                    ->placeholder('-'),
            ]);
    }
}
