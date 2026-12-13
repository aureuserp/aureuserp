<?php

declare(strict_types=1);

namespace Webkul\RestaurantReports\Filament\Widgets;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Webkul\Account\Models\MoveLine;
use Webkul\RestaurantReports\Support\ReportContext;
use Webkul\RestaurantReports\Support\ReportCurrency;

class TopSellingDishesWidget extends BaseWidget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return Schema::hasTable('accounts_account_move_lines')
            && Schema::hasTable('accounts_account_moves');
    }

    protected function getTableHeading(): string|Htmlable|null
    {
        return 'أعلى الأصناف والوجبات مبيعاً (Top Selling Dishes)';
    }

    public function getTableRecordKey(Model|array $record): string
    {
        return (string) ($record->id ?? $record['id'] ?? '0');
    }

    public function table(Table $table): Table
    {
        $query = MoveLine::query();

        $query = $query
            ->join('accounts_account_moves as m', 'accounts_account_move_lines.move_id', '=', 'm.id')
            ->where('m.move_type', 'out_invoice')
            ->where('m.state', 'posted')
            ->where('m.reference', 'like', 'POS-%')
            ->whereBetween('m.date', [ReportContext::from()->toDateString(), ReportContext::to()->toDateString()])
            ->when(ReportContext::companyId() !== null, fn ($query) => $query->where('m.company_id', ReportContext::companyId()))
            ->selectRaw('
                MIN(accounts_account_move_lines.id) as id,
                accounts_account_move_lines.product_id,
                COALESCE(accounts_account_move_lines.name, "وجبة") as dish_name,
                SUM(accounts_account_move_lines.quantity) as total_qty,
                SUM(accounts_account_move_lines.price_total) as total_revenue
            ')
            ->groupBy('accounts_account_move_lines.product_id', 'accounts_account_move_lines.name')
            ->orderByDesc('total_revenue');

        return $table
            ->query($query)
            ->defaultPaginationPageOption(5)
            ->columns([
                TextColumn::make('dish_name')
                    ->label('اسم الوجبة / الصنف (Item)')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('total_qty')
                    ->label('الكمية المباعة (Qty Sold)')
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('total_revenue')
                    ->label('إجمالي الإيراد (Revenue)')
                    ->money(ReportCurrency::code())
                    ->sortable(),
            ]);
    }
}
