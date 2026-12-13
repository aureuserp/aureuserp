<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;
use WallaceMartinss\FilamentEvolution\Enums\StatusConnectionEnum;
use WallaceMartinss\FilamentEvolution\Models\WhatsappInstance;
use WallaceMartinss\FilamentEvolution\Services\EvolutionClient;
use Webkul\RestaurantPos\Models\ScheduledOrderReminder;

class SendScheduledOrderWhatsappReminder implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    /** @var array<int, int> */
    public array $backoff = [30, 120, 300, 900];

    public function __construct(public readonly int $reminderId) {}

    public function handle(EvolutionClient $whatsapp): void
    {
        $reminder = ScheduledOrderReminder::query()->with('scheduledOrder')->find($this->reminderId);
        if ($reminder === null || $reminder->status === 'sent') {
            return;
        }

        $order = $reminder->scheduledOrder;
        if ($order === null || ! in_array($order->status, ['scheduled', 'released'], true) || blank($order->customer_phone)) {
            $reminder->update(['status' => 'failed', 'last_error' => 'The scheduled order cannot receive a WhatsApp reminder.']);

            return;
        }

        $message = __('restaurant-pos::filament.scheduled_orders.whatsapp_reminder', [
            'customer'     => $order->customer_name,
            'reference'    => $order->public_id,
            'scheduled_at' => $order->scheduled_at->translatedFormat('Y-m-d h:i A'),
        ]);

        $reminder->increment('attempts');
        $instance = WhatsappInstance::query()->where('status', StatusConnectionEnum::OPEN)->oldest()->first();
        if ($instance === null) {
            throw new \RuntimeException('No connected Evolution API WhatsApp instance is available.');
        }

        $phone = preg_replace('/\D+/', '', $order->customer_phone) ?? '';
        if (str_starts_with($phone, '00')) {
            $phone = substr($phone, 2);
        } elseif (str_starts_with($phone, '0')) {
            $phone = '20'.substr($phone, 1);
        }

        $response = $whatsapp->sendText($instance->name, $phone, $message);
        $messageId = data_get($response, 'key.id') ?? data_get($response, 'messageId');

        $reminder->update([
            'status'              => 'sent',
            'sent_at'             => now(),
            'last_error'          => null,
            'provider_message_id' => $messageId,
        ]);
    }

    public function failed(Throwable $exception): void
    {
        ScheduledOrderReminder::query()->whereKey($this->reminderId)->update([
            'status'     => 'failed',
            'last_error' => str($exception->getMessage())->limit(2000),
        ]);
    }
}
