<?php

namespace App\Actions\Edge;

use App\Jobs\ProcessSyncInboxEvent;
use App\Models\EdgeDevice;
use App\Models\SyncInboxEvent;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class ReceiveSyncEvents
{
    public function execute(EdgeDevice $device, array $events, bool $allowPartial = false): array
    {
        $result = DB::transaction(function () use ($device, $events, $allowPartial): array {
            $accepted = 0;
            $duplicates = 0;
            $eventsToProcess = [];
            $acknowledgements = [];

            foreach ($events as $event) {
                $requestHash = $this->hash($event);
                $now = now();
                $inserted = SyncInboxEvent::query()->insertOrIgnore([
                    ...$event,
                    'source_edge_device_id' => $device->getKey(),
                    'request_hash'          => $requestHash,
                    'status'                => 'received',
                    'payload'               => json_encode($event['payload'], JSON_THROW_ON_ERROR),
                    'created_at'            => $now,
                    'updated_at'            => $now,
                ]);

                if ($inserted === 1) {
                    $accepted++;
                    $acknowledgements[] = ['event_id' => $event['event_id'], 'result' => 'accepted'];
                    $eventsToProcess[] = $event;

                    continue;
                }

                $existing = SyncInboxEvent::query()->where('event_id', $event['event_id'])->lockForUpdate()->firstOrFail();

                if ((! hash_equals($existing->request_hash, $requestHash) && ! $this->matchesLegacySale($existing, $event))
                    || $existing->source_edge_device_id !== $device->getKey()) {
                    if (! $allowPartial) {
                        throw new ConflictHttpException('The event_id was already used with different event data.');
                    }

                    $acknowledgements[] = ['event_id' => $event['event_id'], 'result' => 'conflict'];

                    continue;
                }

                $duplicates++;
                $acknowledgements[] = ['event_id' => $event['event_id'], 'result' => 'duplicate'];
                if (in_array($existing->status, ['received', 'failed'], true)) {
                    $eventsToProcess[] = [...$event, 'payload' => $existing->payload];
                }
            }

            return [
                'accepted'          => $accepted,
                'duplicates'        => $duplicates,
                'acknowledgements'  => $acknowledgements,
                'events_to_process' => $eventsToProcess,
            ];
        }, 3);

        foreach ($result['events_to_process'] as $event) {
            if (config('edge.process_events_inline', false)) {
                app(ProcessSyncInboxEvents::class)->process($event, $device);

                continue;
            }

            ProcessSyncInboxEvent::dispatch(
                $event['event_id'],
                $device->getKey(),
                tenant('id').':'.$event['aggregate_type'].':'.$event['aggregate_id'],
            );
        }

        unset($result['events_to_process']);

        return $result;
    }

    private function hash(array $event): string
    {
        return hash('sha256', json_encode($event, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    }

    private function matchesLegacySale(SyncInboxEvent $existing, array $event): bool
    {
        if ($existing->event_type !== 'sale_order.created' || $event['event_type'] !== 'sale_order.created') {
            return false;
        }

        $legacy = $event;

        foreach (['payment_method', 'payments'] as $field) {
            if (! array_key_exists($field, $existing->payload)) {
                unset($legacy['payload'][$field]);
            }
        }

        return hash_equals($existing->request_hash, $this->hash($legacy));
    }
}
