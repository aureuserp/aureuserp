<?php

declare(strict_types=1);

namespace Webkul\Delivery\Services;

use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DeliveryReport
{
    public function summarize(CarbonInterface $from, CarbonInterface $to, ?int $companyId = null): array
    {
        if (! Schema::hasTable('delivery_task_projections')) {
            return ['available' => false];
        }

        $tasks = DB::table('delivery_task_projections')
            ->whereBetween('source_updated_at', [$from, $to])
            ->when($companyId !== null, fn ($query) => $query->where('company_id', $companyId));

        $byStatus = (clone $tasks)
            ->select('status', DB::raw('COUNT(*) as aggregate'))
            ->groupBy('status')
            ->pluck('aggregate', 'status')
            ->map(fn (int|string $count): int => (int) $count)
            ->all();

        $delivered = (clone $tasks)->where('status', 'delivered');
        $completedCount = (clone $delivered)->count();
        $averageDeliveryMinutes = (clone $delivered)
            ->whereNotNull('assigned_at')
            ->whereNotNull('delivered_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(SECOND, assigned_at, delivered_at)) / 60 as average')
            ->value('average');

        $driverRows = DB::table('delivery_task_projections as tasks')
            ->leftJoin('delivery_drivers as drivers', 'drivers.id', '=', 'tasks.driver_id')
            ->whereBetween('tasks.source_updated_at', [$from, $to])
            ->when($companyId !== null, fn ($query) => $query->where('tasks.company_id', $companyId))
            ->select([
                'tasks.driver_id',
                DB::raw("COALESCE(drivers.name, 'Unassigned') as driver_name"),
                DB::raw('COUNT(*) as tasks_count'),
                DB::raw("SUM(CASE WHEN tasks.status = 'delivered' THEN 1 ELSE 0 END) as delivered_count"),
                DB::raw("SUM(CASE WHEN tasks.status IN ('failed', 'cancelled') THEN 1 ELSE 0 END) as failed_count"),
                DB::raw("SUM(CASE WHEN tasks.status = 'delivered' THEN tasks.cod_amount ELSE 0 END) as cod_collected"),
                DB::raw("SUM(CASE WHEN tasks.status = 'delivered' AND tasks.cod_amount > 0 AND tasks.cod_settled_at IS NULL THEN tasks.cod_amount ELSE 0 END) as cod_unsettled"),
            ])
            ->groupBy('tasks.driver_id', 'drivers.name')
            ->orderByDesc('delivered_count')
            ->get();

        $custody = $this->currentCustody($companyId);
        foreach ($driverRows as $driver) {
            $driver->current_custody = $custody->get($driver->driver_id, 0.0);
        }

        $missingDrivers = $custody->keys()->diff($driverRows->pluck('driver_id')->map(fn ($id): string => (string) $id));
        if ($missingDrivers->isNotEmpty()) {
            $drivers = DB::table('delivery_drivers')->whereIn('id', $missingDrivers->filter(fn ($id): bool => $id !== ''))
                ->when($companyId !== null, fn ($query) => $query->where('company_id', $companyId))
                ->pluck('name', 'id');
            foreach ($missingDrivers as $id) {
                if ((float) $custody->get($id) === 0.0) {
                    continue;
                }

                $driverRows->push((object) [
                    'driver_id'       => $id,
                    'driver_name'     => $drivers->get($id),
                    'tasks_count'     => 0,
                    'delivered_count' => 0,
                    'failed_count'    => 0,
                    'cod_collected'   => 0,
                    'current_custody' => $custody->get($id),
                ]);
            }
        }

        return [
            'available'                => true,
            'total'                    => array_sum($byStatus),
            'delivered'                => $completedCount,
            'failed'                   => ($byStatus['failed'] ?? 0) + ($byStatus['cancelled'] ?? 0),
            'success_rate'             => array_sum($byStatus) > 0 ? round($completedCount / array_sum($byStatus) * 100, 1) : 0,
            'average_delivery_minutes' => round((float) $averageDeliveryMinutes, 1),
            'delivery_fees'            => round((float) (clone $delivered)->sum('delivery_fee'), 2),
            'cod_collected'            => round((float) (clone $delivered)->sum('cod_amount'), 2),
            'cod_unsettled'            => round((float) (clone $delivered)->where('cod_amount', '>', 0)->whereNull('cod_settled_at')->sum('cod_amount'), 2),
            'current_custody'          => round($custody->sum(), 2),
            'by_status'                => $byStatus,
            'drivers'                  => $driverRows,
        ];
    }

    private function currentCustody(?int $companyId): Collection
    {
        $tasks = DB::table('delivery_task_projections as tasks')->where('tasks.status', 'delivered')
            ->where('tasks.cod_amount', '>', 0)
            ->when($companyId !== null, fn ($query) => $query->where('tasks.company_id', $companyId));
        if (! Schema::hasTable('delivery_run_remittances')) {
            return $tasks->whereNull('tasks.cod_settled_at')->groupBy('tasks.driver_id')
                ->selectRaw('tasks.driver_id, SUM(tasks.cod_amount) as outstanding')
                ->pluck('outstanding', 'driver_id');
        }

        $edgeRuns = DB::table('delivery_runs as runs')
            ->join('delivery_drivers as drivers', 'drivers.id', '=', 'runs.driver_id')
            ->whereNotNull('runs.edge_run_id')->where('drivers.external_reference', 'like', 'edge:%')
            ->select('runs.id');
        $legacy = (clone $tasks)->whereNull('tasks.cod_settled_at')
            ->where(fn ($query) => $query->whereNull('tasks.run_id')->orWhereNotIn('tasks.run_id', clone $edgeRuns))
            ->groupBy('tasks.driver_id')->selectRaw('tasks.driver_id, SUM(tasks.cod_amount) as outstanding');
        $collected = (clone $tasks)->whereIn('tasks.run_id', $edgeRuns)->groupBy('tasks.run_id', 'tasks.driver_id')
            ->selectRaw('tasks.run_id, tasks.driver_id, SUM(tasks.cod_amount) as collected');
        $remitted = DB::table('delivery_run_remittances')->groupBy('run_id')
            ->selectRaw('run_id, SUM(amount) as remitted');
        $edge = DB::query()->fromSub($collected, 'collections')
            ->leftJoinSub($remitted, 'remittances', 'remittances.run_id', '=', 'collections.run_id')
            ->groupBy('collections.driver_id')
            ->selectRaw('collections.driver_id, SUM(collections.collected - COALESCE(remittances.remitted, 0)) as outstanding');

        return DB::query()->fromSub($legacy->unionAll($edge), 'balances')->groupBy('driver_id')
            ->selectRaw('driver_id, SUM(outstanding) as outstanding')->pluck('outstanding', 'driver_id');
    }
}
