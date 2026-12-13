<?php

declare(strict_types=1);

namespace Webkul\RestaurantReports\Filament\Widgets;

use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\Support\Htmlable;
use Webkul\RestaurantReports\Services\RestaurantOperationalReport;
use Webkul\RestaurantReports\Support\ReportContext;
use Webkul\Support\Models\Company;

class DailyRevenueChartWidget extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $maxHeight = '280px';

    public function getHeading(): string|Htmlable|null
    {
        return __('restaurant-reports::reports.dashboard.daily_net_sales');
    }

    protected function getData(): array
    {
        $dates = [];
        $today = Carbon::today('Africa/Cairo');
        $companyId = ReportContext::companyId();
        $currency = $companyId === null ? null : Company::query()->find($companyId)?->currency;

        for ($i = 13; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i)->toDateString();
            $dates[$date] = 0.0;
        }

        if ($companyId !== null && $currency !== null) {
            $rows = app(RestaurantOperationalReport::class)->dailyPostedSales(
                $today->copy()->subDays(13),
                $today,
                ['company_id' => $companyId, 'currency_id' => $currency->getKey()],
                includeProducts: false,
            )['days'];

            foreach ($rows as $row) {
                $dates[$row->date] += (float) $row->net_before_tax;
            }
        }

        return [
            'datasets' => [
                [
                    'label'           => __('restaurant-reports::reports.dashboard.daily_net_sales').($currency ? ' ('.$currency->code.')' : ''),
                    'data'            => array_values($dates),
                    'borderColor'     => '#10b981',
                    'backgroundColor' => 'rgba(16, 185, 129, 0.1)',
                    'fill'            => true,
                    'tension'         => 0.3,
                ],
            ],
            'labels'   => array_keys($dates),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
