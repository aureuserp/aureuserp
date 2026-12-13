<?php

namespace Webkul\Maintenance\Filament\Pages;

use Filament\Pages\Page;
use Illuminate\Support\Facades\Schema;
use Webkul\Maintenance\Filament\Clusters\Maintenance\Resources\MaintenanceRequestResource;
use Webkul\Maintenance\Models\MaintenanceRequest;
use Webkul\PluginManager\Models\Plugin;
use Webkul\Security\Models\User;
use Webkul\Support\Enums\NavigationGroup;
use Webkul\Support\Models\Currency;

class DeviceOutageReport extends Page
{
    protected string $view = 'maintenance::filament.pages.device-outage-report';

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::Maintenance;
    }

    public static function getNavigationLabel(): string
    {
        return __('maintenance::edge-incidents.report');
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }

    public static function canAccess(): bool
    {
        return MaintenanceRequestResource::canViewAny()
            && in_array('maintenance', Plugin::enabledNames(), true)
            && Schema::hasColumn('maintenance_edge_outages', 'device_name')
            && Schema::hasColumn('maintenance_requests', 'service_cost');
    }

    protected function getViewData(): array
    {
        $user = auth()->user();
        abort_unless($user instanceof User && static::canAccess(), 403);

        $requests = MaintenanceRequest::query()
            ->when(! $user->is_default, fn ($query) => $query->whereIn('company_id', $user->allowedCompanies()->select('companies.id')))
            ->select(['id', 'company_id', 'service_cost', 'service_currency_id']);
        $connection = (new MaintenanceRequest)->getConnection();
        $outages = $connection->table('maintenance_edge_outages as outages')
            ->joinSub($requests, 'requests', 'requests.id', '=', 'outages.maintenance_request_id')
            ->where('outages.detected_at', '>=', now()->subDays(30))
            ->select(['requests.company_id', 'outages.edge_device_id'])
            ->selectRaw('MAX(outages.device_name) as device_name, MAX(outages.terminal_name) as terminal_name')
            ->selectRaw('COUNT(*) as outage_count, COUNT(DISTINCT requests.id) as request_count')
            ->selectRaw('SUM(CASE WHEN outages.recovered_at IS NULL THEN 1 ELSE 0 END) as active_count')
            ->selectRaw('SUM(GREATEST(0, TIMESTAMPDIFF(SECOND, outages.last_seen_at, COALESCE(outages.recovered_at, ?)))) as total_seconds', [now()])
            ->groupBy('requests.company_id', 'outages.edge_device_id')
            ->orderByDesc('outage_count')->orderBy('outages.edge_device_id')->limit(100)->get();

        $requestLinks = $connection->table('maintenance_edge_outages as outages')
            ->where('outages.detected_at', '>=', now()->subDays(30))
            ->whereIn('outages.edge_device_id', $outages->pluck('edge_device_id'))
            ->distinct()->select('outages.edge_device_id', 'outages.maintenance_request_id');
        $costs = $connection->query()->fromSub($requestLinks, 'links')
            ->joinSub($requests, 'requests', 'requests.id', '=', 'links.maintenance_request_id')
            ->whereNotNull('requests.service_cost')
            ->select(['links.edge_device_id', 'requests.service_currency_id'])
            ->selectRaw('SUM(requests.service_cost) as total')
            ->groupBy('links.edge_device_id', 'requests.service_currency_id')->get();
        $currencies = Currency::query()->whereKey($costs->pluck('service_currency_id')->filter()->unique()->all())
            ->pluck('name', 'id');

        return ['outages' => $outages, 'costs' => $costs->groupBy('edge_device_id'), 'currencies' => $currencies];
    }
}
