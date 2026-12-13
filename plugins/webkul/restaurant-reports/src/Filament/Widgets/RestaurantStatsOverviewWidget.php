<?php

declare(strict_types=1);

namespace Webkul\RestaurantReports\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Webkul\RestaurantReports\Services\RestaurantOperationalReport;
use Webkul\RestaurantReports\Support\ReportContext;
use Webkul\RestaurantReports\Support\ReportCurrency;

class RestaurantStatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $report = app(RestaurantOperationalReport::class)->managementSummary(
            ReportContext::from(),
            ReportContext::to(),
            array_filter(['company_id' => ReportContext::companyId()]),
        );

        $sales = $report['sales_kpi'];
        $cash = $report['cash_control'];
        $food = $report['food_cost_waste'];
        $currency = ReportCurrency::code();

        return [
            Stat::make(__('restaurant-reports::reports.stats.gross_sales'), number_format($sales['gross_revenue'], 2).' '.$currency)
                ->description(__('restaurant-reports::reports.stats.orders', ['count' => $sales['total_orders']]))
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('success'),
            Stat::make(__('restaurant-reports::reports.stats.net_revenue'), number_format($sales['net_revenue'], 2).' '.$currency)
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('primary'),
            Stat::make(__('restaurant-reports::reports.stats.tax'), number_format($sales['tax_collected'], 2).' '.$currency)
                ->descriptionIcon('heroicon-m-receipt-percent')
                ->color('info'),
            Stat::make(__('restaurant-reports::reports.stats.average_ticket'), number_format($sales['average_ticket'], 2).' '.$currency)
                ->descriptionIcon('heroicon-m-user-group')
                ->color('warning'),
            Stat::make(__('restaurant-reports::reports.stats.refunds'), number_format($sales['refunds_amount'], 2).' '.$currency)
                ->description(__('restaurant-reports::reports.stats.refund_count', ['count' => $sales['refunds_count']]))
                ->descriptionIcon('heroicon-m-arrow-path')
                ->color('danger'),
            Stat::make(__('restaurant-reports::reports.stats.cash_variance'), number_format($cash['net_variance'], 2).' '.$currency)
                ->description(__('restaurant-reports::reports.stats.shifts', ['count' => $cash['total_shifts']]))
                ->descriptionIcon('heroicon-m-scale')
                ->color($cash['net_variance'] < 0 ? 'danger' : 'success'),
            Stat::make(__('restaurant-reports::reports.stats.food_cogs'), number_format($food['consumed_cogs'], 2).' '.$currency)
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),
            Stat::make(__('restaurant-reports::reports.stats.food_waste'), number_format($food['total_waste'], 2).' '.$currency)
                ->descriptionIcon('heroicon-m-trash')
                ->color($food['total_waste'] > 0 ? 'danger' : 'gray'),
        ];
    }
}
