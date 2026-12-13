<?php

namespace App\Actions\Edge;

use App\Models\EdgeDevice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use UnexpectedValueException;
use Webkul\Delivery\Models\DeliveryRun;
use Webkul\Delivery\Models\Driver;
use Webkul\Delivery\Models\TaskProjection;

class ProjectEdgeDeliveryRun
{
    public function execute(EdgeDevice $device, array $event): void
    {
        if ($device->company_id === null) {
            throw new UnexpectedValueException('Delivery runs require an assigned branch.');
        }

        $data = Validator::validate($event, [
            'aggregate_id' => ['required', 'uuid'],
            'occurred_at'  => ['required', 'date'],
        ]);
        $runKey = $data['aggregate_id'];
        $occurredAt = $data['occurred_at'];

        DB::table('companies')->where('id', $device->company_id)->lockForUpdate()->first();
        $run = DeliveryRun::query()->where('edge_run_id', $runKey)->lockForUpdate()->first();
        if ($run && (int) $run->company_id !== $device->company_id) {
            throw new UnexpectedValueException('Delivery run belongs to another branch.');
        }

        if ($event['event_type'] === 'delivery_run.dispatched') {
            $this->dispatchRun($device, $run, $runKey, $occurredAt, $event['payload']);

            return;
        }

        if ($run === null) {
            throw new UnexpectedValueException('Delivery dispatch has not been applied.');
        }

        $delivery = Validator::validate($event['payload'], [
            'order_number'   => ['required', 'string', 'max:100'],
            'cash_collected' => ['required', 'numeric', 'min:0', 'max:9999999999999'],
        ]);
        $task = $run->tasks()->where('order_number', $delivery['order_number'])->lockForUpdate()->sole();
        if ($task->status === 'delivered') {
            if (round((float) $task->cod_amount, 4) !== round((float) $delivery['cash_collected'], 4)) {
                throw new UnexpectedValueException('Delivery collection differs from the existing record.');
            }

            return;
        }

        if ($task->status !== 'out_for_delivery') {
            throw new UnexpectedValueException('Delivery task is no longer in transit.');
        }

        $task->update([
            'status'            => 'delivered',
            'version'           => $task->version + 1,
            'cod_amount'        => $delivery['cash_collected'],
            'delivered_at'      => $occurredAt,
            'source_updated_at' => $occurredAt,
            'last_synced_at'    => now(),
        ]);

        if (! $run->tasks()->whereNotIn('status', ['delivered', 'failed', 'cancelled'])->exists()) {
            $run->update(['status' => 'completed', 'completed_at' => $run->tasks()->max('source_updated_at')]);
        }
    }

    public function remit(EdgeDevice $device, int $movementId, array $payload): void
    {
        $data = Validator::validate($payload, [
            'driver_id'                         => ['required', 'string', 'max:100'],
            'amount'                            => ['required', 'numeric', 'gt:0', 'decimal:0,4'],
            'delivery_run_allocations'          => ['required', 'array', 'list', 'max:100'],
            'delivery_run_allocations.*.run_id' => ['required', 'uuid', 'distinct'],
            'delivery_run_allocations.*.amount' => ['required', 'numeric', 'gt:0', 'decimal:0,4'],
        ]);

        $allocations = collect($data['delivery_run_allocations'])->sortBy('run_id');
        if (round($allocations->sum('amount'), 4) > round((float) $data['amount'], 4)) {
            throw new UnexpectedValueException('Delivery allocations exceed the drawer movement.');
        }

        $savedAllocations = DB::table('delivery_run_remittances as remittances')
            ->join('delivery_runs as runs', 'runs.id', '=', 'remittances.run_id')
            ->where('remittances.cash_movement_id', $movementId)
            ->pluck('remittances.amount', 'runs.edge_run_id');
        if ($savedAllocations->isNotEmpty()) {
            if ($savedAllocations->count() !== $allocations->count()
                || $allocations->contains(fn (array $allocation): bool => ! $savedAllocations->has($allocation['run_id'])
                    || round((float) $savedAllocations->get($allocation['run_id']), 4) !== round((float) $allocation['amount'], 4))) {
                throw new UnexpectedValueException('The movement has a different saved remittance allocation.');
            }

            return;
        }

        foreach ($allocations as $allocation) {
            $run = DeliveryRun::query()->where('company_id', $device->company_id)
                ->where('edge_run_id', $allocation['run_id'])
                ->whereHas('driver', fn ($query) => $query
                    ->where('external_reference', 'edge:'.$device->public_id.':'.$data['driver_id']))
                ->lockForUpdate()->firstOrFail();
            $remittances = DB::table('delivery_run_remittances')->where('run_id', $run->id);
            $existing = (clone $remittances)->where('cash_movement_id', $movementId)->value('amount');
            if ($existing !== null) {
                if (round((float) $existing, 4) !== round((float) $allocation['amount'], 4)) {
                    throw new UnexpectedValueException('The remittance differs from the previously accepted amount.');
                }

                continue;
            }

            $collected = (float) $run->tasks()->where('status', 'delivered')->sum('cod_amount');
            if (round((float) $remittances->sum('amount') + (float) $allocation['amount'], 4) > round($collected, 4)) {
                throw new UnexpectedValueException('The remittance exceeds cash collected on this delivery run.');
            }

            DB::table('delivery_run_remittances')->insert([
                'run_id'           => $run->id,
                'cash_movement_id' => $movementId,
                'amount'           => $allocation['amount'],
            ]);
        }
    }

    private function dispatchRun(EdgeDevice $device, ?DeliveryRun $run, string $runKey, string $occurredAt, array $payload): void
    {
        $dispatch = Validator::validate($payload, [
            'driver_id'       => ['required', 'string', 'max:100'],
            'driver_name'     => ['required', 'string', 'max:255'],
            'orders'          => ['required', 'array', 'list', 'min:1', 'max:100'],
            'orders.*.id'     => ['required', 'uuid', 'distinct'],
            'orders.*.number' => ['required', 'string', 'max:100', 'distinct'],
        ]);
        $driver = Driver::query()->firstOrCreate([
            'company_id'         => $device->company_id,
            'external_reference' => 'edge:'.$device->public_id.':'.$dispatch['driver_id'],
        ], ['name' => $dispatch['driver_name']]);
        $run ??= DeliveryRun::query()->create([
            'edge_run_id' => $runKey,
            'company_id'  => $device->company_id,
            'driver_id'   => $driver->id,
            'status'      => 'dispatched',
            'departed_at' => $occurredAt,
        ]);
        if ((int) $run->driver_id !== (int) $driver->id) {
            throw new UnexpectedValueException('Delivery run is assigned to another driver.');
        }

        foreach ($dispatch['orders'] as $order) {
            $task = TaskProjection::query()->where('edge_task_id', $order['id'])->lockForUpdate()->first();
            if ($task !== null) {
                if ((int) $task->run_id !== (int) $run->id || $task->order_number !== $order['number']) {
                    throw new UnexpectedValueException('Delivery order already belongs to another task.');
                }

                continue;
            }

            $run->tasks()->create([
                'edge_task_id'      => $order['id'],
                'edge_order_id'     => $order['id'],
                'order_number'      => $order['number'],
                'company_id'        => $device->company_id,
                'driver_id'         => $driver->id,
                'status'            => 'out_for_delivery',
                'version'           => 1,
                'dispatched_at'     => $occurredAt,
                'source_updated_at' => $occurredAt,
                'last_synced_at'    => now(),
            ]);
        }
    }
}
