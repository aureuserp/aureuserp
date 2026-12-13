<?php

declare(strict_types=1);

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldBeEncrypted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use WallaceMartinss\FilamentEvolution\Enums\StatusConnectionEnum;
use WallaceMartinss\FilamentEvolution\Models\WhatsappInstance;
use WallaceMartinss\FilamentEvolution\Services\EvolutionClient;
use Webkul\RestaurantPos\Models\OrderTrackingEvent;

class SendOrderTrackingWhatsapp implements ShouldBeEncrypted, ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    /** @var array<int, int> */
    public array $backoff = [30, 120, 300, 900];

    public function __construct(public readonly int $trackingEventId, public readonly string $trackingUrl) {}

    /** @return list<WithoutOverlapping> */
    public function middleware(): array
    {
        return [(new WithoutOverlapping('tracking-whatsapp:'.tenant('id').':'.$this->trackingEventId))->releaseAfter(30)->expireAfter(180)];
    }

    public function handle(EvolutionClient $whatsapp): void
    {
        $event = OrderTrackingEvent::query()->with('tracking.orderType')->find($this->trackingEventId);
        if ($event === null || $event->notified_at !== null) {
            return;
        }

        $tracking = $event->tracking;
        $statuses = $tracking->orderType?->customer_notification_statuses ?? [];
        if (! $tracking->orderType?->customer_whatsapp_enabled || ! ($tracking->metadata['whatsapp_consent'] ?? false)
            || $tracking->expires_at?->isPast() || ! in_array($event->status, $statuses, true) || blank($tracking->customer_phone)) {
            return;
        }

        $instance = WhatsappInstance::query()->where('status', StatusConnectionEnum::OPEN)->oldest()->firstOrFail();
        $phone = preg_replace('/\D+/', '', $tracking->customer_phone) ?? '';
        if (str_starts_with($phone, '00')) {
            $phone = substr($phone, 2);
        } elseif (str_starts_with($phone, '0')) {
            $phone = '20'.substr($phone, 1);
        }
        if (! preg_match('/^[1-9][0-9]{7,14}$/D', $phone)) {
            $event->update(['notification_error' => 'Invalid WhatsApp recipient number']);

            return;
        }

        $message = __('restaurant-pos::filament.tracking.whatsapp', [
            'order'  => $tracking->order_number,
            'status' => __('restaurant-pos::filament.tracking.statuses.'.$event->status),
            'url'    => $this->trackingUrl,
        ]);
        $response = $whatsapp->sendText($instance->name, $phone, $message);

        $event->update([
            'notified_at'         => now(),
            'provider_message_id' => data_get($response, 'key.id') ?? data_get($response, 'messageId'),
            'notification_error'  => null,
        ]);
    }

    public function failed(\Throwable $exception): void
    {
        OrderTrackingEvent::query()->whereKey($this->trackingEventId)->whereNull('notified_at')->update([
            'notification_error' => class_basename($exception),
        ]);
    }
}
