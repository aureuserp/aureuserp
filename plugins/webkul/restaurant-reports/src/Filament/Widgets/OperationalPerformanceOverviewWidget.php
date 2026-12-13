<?php

declare(strict_types=1);

namespace Webkul\RestaurantReports\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Webkul\RestaurantReports\Services\RestaurantOperationalReport;
use Webkul\RestaurantReports\Support\ReportContext;

class OperationalPerformanceOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected ?string $pollingInterval = '30s';

    protected function getStats(): array
    {
        $report = app(RestaurantOperationalReport::class)->operationalPerformance(
            ReportContext::from(),
            ReportContext::to(),
            array_filter(['company_id' => ReportContext::companyId()]),
        );
        $waitlist = $report['tables']['waitlist'] ?? [];
        $averageWaitSeconds = $waitlist['average_wait_seconds'] ?? null;

        $stats = [
            Stat::make('KDS Tickets', number_format((int) ($report['kds']['tickets_count'] ?? 0)))
                ->description(number_format((int) ($report['kds']['average_preparation_seconds'] ?? 0)).' sec average preparation')
                ->descriptionIcon('heroicon-m-fire')
                ->color('warning'),
            Stat::make('Delivery Tasks', number_format((int) ($report['delivery']['tasks_count'] ?? 0)))
                ->description(number_format((int) ($report['delivery']['average_delivery_seconds'] ?? 0)).' sec average delivery')
                ->descriptionIcon('heroicon-m-truck')
                ->color('info'),
            Stat::make('Table Covers', number_format((int) ($report['tables']['guest_covers'] ?? 0)))
                ->description(number_format((int) ($report['tables']['sessions_count'] ?? 0)).' sessions')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),
            Stat::make('QR Conversion', number_format((float) ($report['qr_ordering']['conversion_rate'] ?? 0), 2).'%')
                ->description(number_format((int) ($report['qr_ordering']['accepted'] ?? 0)).' accepted orders')
                ->descriptionIcon('heroicon-m-qr-code')
                ->color('success'),
            Stat::make('Offline Edge Devices', number_format((int) ($report['edge_sync']['offline_count'] ?? 0)))
                ->description(number_format((int) ($report['edge_sync']['pending_sync_count'] ?? 0)).' pending sync events')
                ->descriptionIcon('heroicon-m-signal-slash')
                ->color(($report['edge_sync']['offline_count'] ?? 0) > 0 ? 'danger' : 'success'),
            Stat::make('Sync Errors', number_format((int) ($report['edge_sync']['error_count'] ?? 0)))
                ->description(number_format((int) ($report['edge_sync']['config_drift_count'] ?? 0)).' devices with config drift')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color(($report['edge_sync']['error_count'] ?? 0) > 0 ? 'danger' : 'success'),
        ];

        if ($waitlist['available'] ?? false) {
            $stats[] = Stat::make(
                __('restaurant-reports::reports.waitlist.average_wait'),
                $averageWaitSeconds === null
                    ? __('restaurant-reports::reports.waitlist.no_measurements')
                    : __('restaurant-reports::reports.waitlist.minutes', ['minutes' => number_format($averageWaitSeconds / 60, 1)]),
            )->description(__('restaurant-reports::reports.waitlist.volume', [
                'entries' => number_format($waitlist['entries_count']),
                'no_show' => number_format($waitlist['by_status']['no_show'] ?? 0),
            ]))->descriptionIcon('heroicon-m-clock');
        }

        return $stats;
    }
}
