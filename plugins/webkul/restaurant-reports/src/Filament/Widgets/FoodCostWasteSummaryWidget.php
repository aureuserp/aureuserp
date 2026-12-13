<?php

declare(strict_types=1);

namespace Webkul\RestaurantReports\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Webkul\RestaurantReports\Support\ReportContext;
use Webkul\RestaurantReports\Support\ReportCurrency;

class FoodCostWasteSummaryWidget extends ChartWidget
{
    protected static ?int $sort = 6;

    protected ?string $maxHeight = '280px';

    public function getHeading(): string|Htmlable|null
    {
        return 'تحليل أسباب هدر وتلف الأطعمة (Waste Cost by Reason)';
    }

    protected function getData(): array
    {
        $labels = [];
        $data = [];
        $colors = [
            '#ef4444', // Red
            '#f97316', // Orange
            '#eab308', // Yellow
            '#84cc16', // Lime
            '#64748b', // Slate
        ];

        if (Schema::hasTable('restaurant_pos_inventory_wastes')) {
            $rows = DB::table('restaurant_pos_inventory_wastes')
                ->whereBetween('created_at', [ReportContext::from(), ReportContext::to()])
                ->when(ReportContext::companyId() !== null, fn ($query) => $query->where('company_id', ReportContext::companyId()))
                ->select('reason', DB::raw('SUM(cost_amount) as total_cost'))
                ->groupBy('reason')
                ->orderByDesc('total_cost')
                ->get();

            foreach ($rows as $row) {
                $labels[] = match ($row->reason) {
                    'expired'          => 'انتهاء صلاحية (Expired)',
                    'dropped'          => 'سقوط / كسر (Dropped)',
                    'burnt'            => 'حرق أثناء الطهي (Burnt)',
                    'customer_return'  => 'إرجاع من العميل (Customer Return)',
                    'preparation_loss' => 'هدر تحضير وقص (Prep Loss)',
                    default            => (string) $row->reason,
                };
                $data[] = round((float) $row->total_cost, 2);
            }
        }

        if (empty($labels)) {
            $labels = ['لا يوجد هدر مسجل'];
            $data = [0];
        }

        return [
            'datasets' => [
                [
                    'label'           => 'تكلفة الهدر ('.ReportCurrency::code().')',
                    'data'            => $data,
                    'backgroundColor' => array_slice($colors, 0, count($labels)),
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
