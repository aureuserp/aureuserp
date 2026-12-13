<?php

namespace Webkul\RestaurantReports\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;
use Webkul\RestaurantReports\Http\Requests\ReportPeriodRequest;
use Webkul\RestaurantReports\Services\RestaurantOperationalReport;

class RestaurantReportController extends Controller
{
    public function overview(ReportPeriodRequest $request, RestaurantOperationalReport $report): JsonResponse
    {
        [$from, $to] = $this->period($request);

        return response()->json(['data' => $report->overview($from, $to, $this->filters($request))]);
    }

    public function daily(ReportPeriodRequest $request, RestaurantOperationalReport $report): JsonResponse
    {
        [$from, $to] = $this->period($request);

        return response()->json(['data' => $report->daily($from, $to, $this->filters($request))]);
    }

    public function managementSummary(ReportPeriodRequest $request, RestaurantOperationalReport $report): JsonResponse
    {
        [$from, $to] = $this->period($request);

        return response()->json(['data' => $report->managementSummary($from, $to, $this->filters($request))]);
    }

    public function operationalPerformance(ReportPeriodRequest $request, RestaurantOperationalReport $report): JsonResponse
    {
        [$from, $to] = $this->period($request);

        return response()->json(['data' => $report->operationalPerformance($from, $to, $this->filters($request))]);
    }

    public function comprehensive(ReportPeriodRequest $request, RestaurantOperationalReport $report): JsonResponse
    {
        [$from, $to] = $this->period($request);

        $filters = $this->filters($request);
        abort_if(! isset($filters['company_id']) && ! $request->user()->is_default, 403);

        return response()->json(['data' => $report->comprehensiveReports($from, $to, $filters)]);
    }

    public function terminalPerformance(ReportPeriodRequest $request, RestaurantOperationalReport $report): JsonResponse
    {
        [$from, $to] = $this->period($request);
        $user = $request->user();
        $canViewAll = (bool) ($user?->is_default || $user?->can('view_all_restaurant_reports'));
        $filters = $request->safe()->only(['company_id', 'terminal_id', 'user_id', 'source_channel', 'order_type_id']);

        if (! $canViewAll) {
            $filters['user_id'] = $user->getKey();
        }

        return response()->json(['data' => $report->terminalPerformance($from, $to, $filters)]);
    }

    private function period(ReportPeriodRequest $request): array
    {
        $businessTimezone = 'Africa/Cairo';

        return [
            Carbon::parse($request->input('from', now($businessTimezone)->subDays(29)), $businessTimezone)->startOfDay()->utc(),
            Carbon::parse($request->input('to', now($businessTimezone)), $businessTimezone)->endOfDay()->utc(),
        ];
    }

    private function filters(ReportPeriodRequest $request): array
    {
        $filters = $request->safe()->only(['company_id']);

        if (! isset($filters['company_id']) && $request->user()?->default_company_id !== null) {
            $filters['company_id'] = (int) $request->user()->default_company_id;
        }

        return $filters;
    }
}
