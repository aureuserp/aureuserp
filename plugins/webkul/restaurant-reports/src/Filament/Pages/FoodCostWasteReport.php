<?php

declare(strict_types=1);

namespace Webkul\RestaurantReports\Filament\Pages;

use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Schema;
use Webkul\RestaurantPos\Models\RestaurantInventoryWaste;
use Webkul\RestaurantReports\Filament\Widgets\FoodCostWasteSummaryWidget;
use Webkul\RestaurantReports\Support\ReportContext;
use Webkul\RestaurantReports\Support\ReportCurrency;
use Webkul\Support\Enums\NavigationGroup;

class FoodCostWasteReport extends Page implements HasForms, HasTable
{
    use InteractsWithForms, InteractsWithTable;

    protected static ?string $slug = 'restaurant/food-cost-waste';

    protected string $view = 'restaurant-reports::filament.pages.food-cost-waste-report';

    protected static ?int $navigationSort = 3;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-trash';

    public static function getNavigationLabel(): string
    {
        return __('restaurant-reports::reports.food_waste.navigation');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::Inventory;
    }

    public function getTitle(): string
    {
        return __('restaurant-reports::reports.food_waste.title');
    }

    protected function getHeaderWidgets(): array
    {
        return [
            FoodCostWasteSummaryWidget::class,
        ];
    }

    public function table(Table $table): Table
    {
        $query = RestaurantInventoryWaste::query()
            ->with('product')
            ->when(ReportContext::companyId() !== null, fn ($query) => $query->where('company_id', ReportContext::companyId()))
            ->latest('id');

        if (! Schema::hasTable('restaurant_pos_inventory_wastes')) {
            $query->whereRaw('1 = 0');
        }

        return $table
            ->query($query)
            ->defaultPaginationPageOption(15)
            ->columns([
                TextColumn::make('reference')
                    ->label('الرقم المرجعي')
                    ->searchable()
                    ->sortable()
                    ->placeholder('-'),

                TextColumn::make('product.name')
                    ->label('اسم الصنف / المادة')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('quantity')
                    ->label('الكمية التالفة')
                    ->badge()
                    ->color('warning')
                    ->sortable(),

                TextColumn::make('reason')
                    ->label('سبب الهدر')
                    ->badge()
                    ->color(fn (mixed $state): string => match ($state) {
                        'expired'         => 'danger',
                        'dropped'         => 'warning',
                        'burnt'           => 'danger',
                        'customer_return' => 'info',
                        default           => 'gray',
                    })
                    ->formatStateUsing(fn (mixed $state): string => match ($state) {
                        'expired'          => 'انتهاء صلاحية',
                        'dropped'          => 'سقوط / كسر',
                        'burnt'            => 'حرق أثناء الطهي',
                        'customer_return'  => 'إرجاع من العميل',
                        'preparation_loss' => 'هدر تحضير وتجهيز',
                        default            => (string) $state,
                    })
                    ->sortable(),

                TextColumn::make('cost_amount')
                    ->label('قيمة الخسارة ('.ReportCurrency::code().')')
                    ->money(ReportCurrency::code())
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('logged_by')
                    ->label('الموظف المسؤول')
                    ->searchable()
                    ->placeholder('-'),

                TextColumn::make('approved_by')
                    ->label('الاعتماد')
                    ->placeholder('-'),

                TextColumn::make('created_at')
                    ->label('تاريخ التسجيل')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),

                TextColumn::make('notes')
                    ->label('ملاحظات إضافية')
                    ->limit(40)
                    ->placeholder('-'),
            ])
            ->filters([
                SelectFilter::make('reason')
                    ->label('تصفية حسب سبب الهدر')
                    ->options([
                        'expired'          => 'انتهاء صلاحية',
                        'dropped'          => 'سقوط / كسر',
                        'burnt'            => 'حرق أثناء الطهي',
                        'customer_return'  => 'إرجاع من العميل',
                        'preparation_loss' => 'هدر تحضير وتجهيز',
                    ]),
            ]);
    }
}
