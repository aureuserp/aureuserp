<?php

namespace App\Jobs;

use App\Actions\Edge\ProcessSyncInboxEvents;
use App\Models\EdgeDevice;
use App\Models\SyncInboxEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Throwable;

class ProcessSyncInboxEvent implements ShouldQueue
{
    use Queueable;

    public int $tries = 0;

    public int $maxExceptions = 5;

    public int $timeout = 120;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public readonly string $eventId,
        public readonly int $edgeDeviceId,
        public readonly string $aggregateKey,
    ) {
        $this->onQueue('edge-sync');
    }

    /** @return array<int, object> */
    public function middleware(): array
    {
        return [
            (new WithoutOverlapping('edge-sync:'.$this->aggregateKey))
                ->releaseAfter(2)
                ->expireAfter($this->timeout + 30),
        ];
    }

    /**
     * Execute the job.
     */
    public function handle(ProcessSyncInboxEvents $processor): void
    {
        $event = SyncInboxEvent::query()->where('event_id', $this->eventId)->firstOrFail();
        if ($event->status === 'applied') {
            return;
        }

        if ($this->hasPendingPredecessor($event)) {
            if ($event->created_at->lt(now()->subDay())) {
                $event->update(['status' => 'failed', 'error' => 'A preceding event has not been applied.']);

                return;
            }

            $this->release(15);

            return;
        }

        $device = EdgeDevice::query()->findOrFail($this->edgeDeviceId);

        try {
            $processor->process([
                'event_id'          => $event->event_id,
                'aggregate_type'    => $event->aggregate_type,
                'aggregate_id'      => $event->aggregate_id,
                'aggregate_version' => $event->aggregate_version,
                'event_type'        => $event->event_type,
                'schema_version'    => $event->schema_version,
                'occurred_at'       => $event->occurred_at?->toIso8601String(),
                'payload'           => $event->payload,
            ], $device);
        } catch (Throwable $exception) {
            $event->forceFill(['status' => 'failed', 'error' => $exception->getMessage()])->save();

            throw $exception;
        }
    }

    private function hasPendingPredecessor(SyncInboxEvent $event): bool
    {
        $siblings = SyncInboxEvent::query()
            ->where('source_edge_device_id', $event->source_edge_device_id)
            ->where('aggregate_type', $event->aggregate_type)
            ->where('aggregate_id', $event->aggregate_id);

        if ($event->aggregate_type === 'sale_order' && $event->aggregate_version > 1
            && $event->aggregate_id === ($event->payload['order_number'] ?? null)
            && ! (clone $siblings)->where('event_type', 'sale_order.created')->where('status', 'applied')->exists()) {
            return true;
        }

        if ($event->event_type === 'delivery_run.order_delivered'
            && ! (clone $siblings)->where('event_type', 'delivery_run.dispatched')->where('status', 'applied')->exists()) {
            return true;
        }

        $paymentEventId = $event->payload['payment_event_id'] ?? null;
        if ($event->event_type === 'delivery_run.order_delivered' && is_string($paymentEventId) && Str::isUuid($paymentEventId)
            && ! SyncInboxEvent::query()->where('source_edge_device_id', $event->source_edge_device_id)
                ->where('event_id', $paymentEventId)->where('event_type', 'sale_order.paid')
                ->where('aggregate_id', $event->payload['order_number'] ?? null)->where('status', 'applied')->exists()) {
            return true;
        }

        if ($event->event_type === 'shift.cash_movement' && ($event->payload['type'] ?? null) === 'DELIVERY_CASH_IN') {
            $dependencies = $event->payload['delivery_dependency_ids'] ?? [];
            if (is_array($dependencies)) {
                $ids = array_unique(array_filter($dependencies, fn ($id): bool => is_string($id) && Str::isUuid($id)));
                foreach (array_chunk($ids, 500) as $batch) {
                    if (SyncInboxEvent::query()->where('source_edge_device_id', $event->source_edge_device_id)
                        ->where('event_type', 'delivery_run.order_delivered')->where('status', 'applied')
                        ->whereIn('event_id', $batch)->count() !== count($batch)) {
                        return true;
                    }
                }
            }
        }

        if ($event->event_type === 'attendance.exited' && ! (clone $siblings)->where('event_id', $event->payload['entry_event'] ?? null)
            ->where('event_type', 'attendance.entered')->where('status', 'applied')->exists()) {
            return true;
        }

        if (in_array($event->event_type, ['shift.cash_movement', 'shift.closed'], true)
            && ! (clone $siblings)->where('event_type', 'shift.opened')->where('status', 'applied')->exists()) {
            $hasExistingShift = Schema::hasTable('shifts') && DB::table('shifts')
                ->where('company_id', $event->sourceEdgeDevice?->company_id)
                ->where('shift_number', $event->aggregate_id)->exists();

            if (! $hasExistingShift) {
                return true;
            }
        }

        if ($event->event_type === 'shift.closed') {
            $requiredEventIds = array_values(array_unique($event->payload['required_event_ids'] ?? []));

            foreach (array_chunk($requiredEventIds, 500) as $eventIds) {
                $applied = SyncInboxEvent::query()
                    ->where('source_edge_device_id', $event->source_edge_device_id)
                    ->where('payload->shift_number', $event->aggregate_id)
                    ->whereIn('event_id', $eventIds)
                    ->where('status', 'applied')
                    ->count();

                if ($applied !== count($eventIds)) {
                    return true;
                }
            }

            if (SyncInboxEvent::query()
                ->where('source_edge_device_id', $event->source_edge_device_id)
                ->where('payload->shift_number', $event->aggregate_id)
                ->whereIn('event_type', ['sale_order.created', 'sale_order.paid', 'sale_order.partial_payment_recorded', 'sale_order.refunded', 'shift.cash_movement', 'shift.opened'])
                ->whereIn('status', ['received', 'failed'])
                ->exists()) {
                return true;
            }
        }

        return $siblings
            ->where('aggregate_version', '<', $event->aggregate_version)
            ->whereIn('status', ['received', 'failed'])
            ->exists();
    }

    public function failed(?Throwable $exception): void
    {
        SyncInboxEvent::query()->where('event_id', $this->eventId)->update([
            'status' => 'failed',
            'error'  => $exception?->getMessage() ?? 'The event processing job failed.',
        ]);
    }
}
