<?php

namespace Webkul\Delivery\Actions;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Webkul\Delivery\Models\DeliveryRun;
use Webkul\Delivery\Models\Driver;
use Webkul\Delivery\Models\TaskProjection;
use Webkul\Delivery\Models\Zone;

class SyncTaskProjections
{
    public function execute(array $tasks): array
    {
        return DB::transaction(function () use ($tasks): array {
            $applied = 0;
            $stale = 0;
            foreach ($tasks as $task) {
                $projection = TaskProjection::query()->where('edge_task_id', $task['edge_task_id'])->lockForUpdate()->first();
                $this->ensureCompanyScope($task, $projection);

                if ($projection && $projection->version >= $task['version']) {
                    $stale++;

                    continue;
                }

                $run = $this->resolveRun($task, $projection);
                unset($task['edge_run_id']);
                $task['run_id'] = $run?->getKey() ?? $projection?->run_id;
                $task = $this->withLifecycleTimestamps($task, $projection);

                $savedProjection = TaskProjection::query()->updateOrCreate(
                    ['edge_task_id' => $task['edge_task_id']],
                    $task + ['last_synced_at' => now()],
                );
                $this->synchronizeRun($run ?? $savedProjection->run, $task);
                $applied++;
            }

            return compact('applied', 'stale');
        });
    }

    private function withLifecycleTimestamps(array $task, ?TaskProjection $projection): array
    {
        $occurredAt = $task['source_updated_at'];
        $timestampColumn = match ($task['status']) {
            'assigned', 'accepted'          => 'assigned_at',
            'picked_up', 'out_for_delivery' => 'dispatched_at',
            'delivered'                     => 'delivered_at',
            'failed'                        => 'failed_at',
            'cancelled'                     => 'cancelled_at',
            default                         => null,
        };

        if ($timestampColumn !== null && $projection?->{$timestampColumn} === null) {
            $task[$timestampColumn] = $occurredAt;
        }

        return $task;
    }

    private function ensureCompanyScope(array $task, ?TaskProjection $projection): void
    {
        $companyId = (int) $task['company_id'];

        if ($projection?->company_id !== null && (int) $projection->company_id !== $companyId) {
            throw ValidationException::withMessages(['tasks' => __('delivery::filament.validation.task_company_mismatch')]);
        }

        if (isset($task['driver_id']) && ! Driver::query()->whereKey($task['driver_id'])->where('company_id', $companyId)->exists()) {
            throw ValidationException::withMessages(['tasks' => __('delivery::filament.validation.driver_company_mismatch')]);
        }

        if (isset($task['zone_id']) && ! Zone::query()->whereKey($task['zone_id'])->where('company_id', $companyId)->exists()) {
            throw ValidationException::withMessages(['tasks' => __('delivery::filament.validation.zone_company_mismatch')]);
        }
    }

    private function resolveRun(array $task, ?TaskProjection $projection): ?DeliveryRun
    {
        if ($projection?->run_id !== null) {
            return $projection->run;
        }

        if (empty($task['driver_id']) || in_array($task['status'], ['unassigned', 'delivered', 'failed', 'cancelled'], true)) {
            return null;
        }

        $query = DeliveryRun::query()
            ->where('company_id', $task['company_id'])
            ->where('driver_id', $task['driver_id'])
            ->whereIn('status', ['preparing', 'dispatched'])
            ->lockForUpdate();

        if (! empty($task['edge_run_id'])) {
            $run = DeliveryRun::query()->where('edge_run_id', $task['edge_run_id'])->lockForUpdate()->first();

            if ($run !== null && ((int) $run->company_id !== (int) $task['company_id'] || (int) $run->driver_id !== (int) $task['driver_id'])) {
                throw ValidationException::withMessages(['tasks' => __('delivery::filament.validation.run_company_mismatch')]);
            }

            return $run ?? DeliveryRun::query()->create([
                'edge_run_id' => $task['edge_run_id'],
                'company_id'  => $task['company_id'],
                'driver_id'   => $task['driver_id'],
                'status'      => 'preparing',
            ]);
        }

        return $query->latest('id')->first() ?? DeliveryRun::query()->create([
            'company_id' => $task['company_id'],
            'driver_id'  => $task['driver_id'],
            'status'     => 'preparing',
        ]);
    }

    private function synchronizeRun(?DeliveryRun $run, array $task): void
    {
        if ($run === null) {
            return;
        }

        if (in_array($task['status'], ['picked_up', 'out_for_delivery'], true) && $run->status === 'preparing') {
            $run->update(['status' => 'dispatched', 'departed_at' => $task['source_updated_at']]);
        }

        $hasPendingTasks = $run->tasks()
            ->whereNotIn('status', ['delivered', 'failed', 'cancelled'])
            ->exists();

        if (! $hasPendingTasks && $run->tasks()->exists()) {
            $run->update(['status' => 'completed', 'completed_at' => $task['source_updated_at']]);
        }
    }
}
