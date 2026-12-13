<?php

declare(strict_types=1);

namespace Webkul\RestaurantReports\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Webkul\RestaurantReports\Support\ReportContext;

class OrderTypesChartWidget extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $maxHeight = '280px';

    public function getHeading(): string|Htmlable|null
    {
        return 'توزيع الطلبات حسب النوع (Order Types Distribution)';
    }

    protected function getData(): array
    {
        $labels = [];
        $data = [];
        $backgroundColors = [
            '#3b82f6', // Blue (Dine-in)
            '#10b981', // Emerald (Takeaway)
            '#f59e0b', // Amber (Delivery)
            '#8b5cf6', // Violet (Drive-thru)
            '#ec4899', // Pink (Other)
        ];

        if (Schema::hasTable('restaurant_pos_order_type_assignments') && Schema::hasTable('restaurant_pos_order_types')) {
            $rows = DB::table('restaurant_pos_order_type_assignments as a')
                ->join('restaurant_pos_order_types as t', 'a.order_type_id', '=', 't.id')
                ->whereBetween('a.created_at', [ReportContext::from(), ReportContext::to()])
                ->when(ReportContext::companyId() !== null, fn ($query) => $query->where('a.company_id', ReportContext::companyId()))
                ->select(
                    't.name',
                    't.name_ar',
                    DB::raw('COUNT(*) as total_orders')
                )
                ->groupBy('t.name', 't.name_ar')
                ->get();

            foreach ($rows as $row) {
                $labels[] = $row->name_ar ?: $row->name;
                $data[] = (int) $row->total_orders;
            }
        }

        if (empty($labels)) {
            $labels = ['صالة (Dine-in)', 'سفري (Takeaway)', 'توصيل (Delivery)'];
            $data = [0, 0, 0];
        }

        return [
            'datasets' => [
                [
                    'label'           => 'عدد الطلبات',
                    'data'            => $data,
                    'backgroundColor' => array_slice($backgroundColors, 0, count($labels)),
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
