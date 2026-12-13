<?php

namespace App\Console\Commands;

use App\Jobs\SendScheduledOrderWhatsappReminder;
use App\Models\Tenant;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Webkul\RestaurantPos\Models\ScheduledOrderReminder;

#[Signature('restaurant-pos:dispatch-scheduled-order-reminders {--batch=100}')]
#[Description('Dispatch due scheduled-order WhatsApp reminders for every tenant')]
class DispatchScheduledOrderReminders extends Command
{
    public function handle(): int
    {
        $dispatched = 0;
        $batchSize = max(1, min(1000, (int) $this->option('batch')));

        Tenant::query()->eachById(function (Tenant $tenant) use (&$dispatched, $batchSize): void {
            $tenant->run(function () use (&$dispatched, $batchSize): void {
                if (! Schema::hasTable('restaurant_pos_scheduled_order_reminders')) {
                    return;
                }

                $reminderIds = DB::transaction(function () use ($batchSize): array {
                    ScheduledOrderReminder::query()
                        ->where('status', 'processing')
                        ->where('claimed_at', '<=', now()->subMinutes(10))
                        ->update(['status' => 'pending', 'claimed_at' => null]);

                    $ids = ScheduledOrderReminder::query()
                        ->where('channel', 'whatsapp')
                        ->where('status', 'pending')
                        ->where('remind_at', '<=', now())
                        ->whereHas('scheduledOrder', fn ($query) => $query->whereIn('status', ['scheduled', 'released']))
                        ->orderBy('remind_at')
                        ->limit($batchSize)
                        ->lockForUpdate()
                        ->pluck('id')
                        ->all();

                    ScheduledOrderReminder::query()->whereKey($ids)->update([
                        'status'     => 'processing',
                        'claimed_at' => now(),
                    ]);

                    return $ids;
                });

                foreach ($reminderIds as $reminderId) {
                    SendScheduledOrderWhatsappReminder::dispatch((int) $reminderId);
                    $dispatched++;
                }
            });
        });

        $this->info("Dispatched {$dispatched} WhatsApp reminder(s).");

        return self::SUCCESS;
    }
}
