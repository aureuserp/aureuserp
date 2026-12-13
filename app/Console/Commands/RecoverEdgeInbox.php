<?php

namespace App\Console\Commands;

use App\Jobs\ProcessSyncInboxEvent;
use App\Models\SyncInboxEvent;
use App\Models\Tenant;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Schema;
use Throwable;

#[Signature('edge:recover-inbox {--batch=100}')]
#[Description('Requeue saved Edge events that have not been applied')]
class RecoverEdgeInbox extends Command
{
    public function handle(): int
    {
        if (config('edge.process_events_inline')) {
            return self::SUCCESS;
        }

        $batchSize = max(1, min(500, (int) $this->option('batch')));
        $failures = 0;

        Tenant::query()->eachById(function (Tenant $tenant) use ($batchSize, &$failures): void {
            if (! $tenant->isReadyForRequests()) {
                return;
            }

            try {
                $tenant->run(function () use ($batchSize): void {
                    if (! Schema::hasTable('sync_inbox_events')) {
                        return;
                    }

                    $events = SyncInboxEvent::query()
                        ->where('status', 'received')
                        ->where('updated_at', '<=', now()->subMinutes(5))
                        ->orderBy('updated_at')
                        ->orderBy('id')
                        ->limit($batchSize)
                        ->get(['id', 'event_id', 'source_edge_device_id', 'aggregate_type', 'aggregate_id']);

                    foreach ($events as $event) {
                        ProcessSyncInboxEvent::dispatch(
                            $event->event_id,
                            $event->source_edge_device_id,
                            tenant('id').':'.$event->aggregate_type.':'.$event->aggregate_id,
                        );
                        SyncInboxEvent::query()->whereKey($event->id)->where('status', 'received')
                            ->update(['updated_at' => now()]);
                    }
                });
            } catch (Throwable $exception) {
                $failures++;
                report($exception);
            }
        });

        return $failures > 0 ? self::FAILURE : self::SUCCESS;
    }
}
