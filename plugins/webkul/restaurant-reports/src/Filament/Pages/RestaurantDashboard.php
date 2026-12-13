<?php

declare(strict_types=1);

namespace Webkul\RestaurantReports\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Carbon;
use Webkul\RestaurantReports\Filament\Widgets\DailyRevenueChartWidget;
use Webkul\RestaurantReports\Filament\Widgets\FoodCostWasteSummaryWidget;
use Webkul\RestaurantReports\Filament\Widgets\OperationalPerformanceOverviewWidget;
use Webkul\RestaurantReports\Filament\Widgets\OrderTypesChartWidget;
use Webkul\RestaurantReports\Filament\Widgets\RestaurantStatsOverviewWidget;
use Webkul\RestaurantReports\Filament\Widgets\ShiftVariancesTableWidget;
use Webkul\RestaurantReports\Filament\Widgets\TopSellingDishesWidget;
use Webkul\RestaurantReports\Services\RestaurantOperationalReport;
use Webkul\RestaurantReports\Support\ReportContext;
use Webkul\Support\Enums\NavigationGroup;
use Webkul\Support\Models\Currency;

class RestaurantDashboard extends Page
{
    protected static ?string $slug = 'restaurant/dashboard';

    protected string $view = 'restaurant-reports::filament.pages.restaurant-dashboard';

    protected static ?int $navigationSort = 1;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-presentation-chart-line';

    public static function getNavigationLabel(): string
    {
        return __('restaurant-reports::reports.dashboard.navigation');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::Dashboard;
    }

    public function getTitle(): string
    {
        return __('restaurant-reports::reports.dashboard.title');
    }

    protected function getViewData(): array
    {
        $companyId = ReportContext::companyId();
        $user = auth()->user();
        if ($companyId === null || ! ($user?->is_default || $user?->can('view_all_restaurant_reports'))) {
            return ['channelMargins' => [], 'currencyCodes' => []];
        }

        $today = Carbon::today('Africa/Cairo');
        $rows = app(RestaurantOperationalReport::class)->dailyPostedSales(
            $today->copy()->subDays(13),
            $today,
            ['company_id' => $companyId],
            includeProducts: false,
            includeChannelMargin: true,
        )['channel_margin'];
        $currencies = Currency::query()->whereKey(array_values(array_unique(array_filter(array_column($rows, 'currency_id')))))
            ->pluck('name', 'id')->all();

        return ['channelMargins' => array_reverse($rows), 'currencyCodes' => $currencies];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            RestaurantStatsOverviewWidget::class,
            OperationalPerformanceOverviewWidget::class,
            OrderTypesChartWidget::class,
            DailyRevenueChartWidget::class,
            ShiftVariancesTableWidget::class,
            TopSellingDishesWidget::class,
            FoodCostWasteSummaryWidget::class,
        ];
    }
}
