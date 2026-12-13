<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Actions;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Webkul\RestaurantPos\Models\OrderType;
use Webkul\RestaurantPos\Models\Profile;
use Webkul\RestaurantPos\Models\ScheduledOrder;
use Webkul\Support\Models\Company;

class ScheduleOrder
{
    public function execute(array $data): ScheduledOrder
    {
        $scheduledAt = Carbon::parse($data['scheduled_at'])->setTimezone(config('app.timezone'));

        $releaseMinutes = max(0, (int) ($data['release_minutes_before'] ?? 30));
        $reminderMinutes = collect($data['reminder_minutes'] ?? [60, 30])->map(fn ($value): int => max(0, (int) $value))->unique()->sortDesc()->values();

        return DB::transaction(function () use ($data, $scheduledAt, $releaseMinutes, $reminderMinutes): ScheduledOrder {
            Company::query()->lockForUpdate()->findOrFail($data['company_id']);
            $orderType = OrderType::query()->where('is_active', true)->find($data['order_type_id']);
            if ($orderType === null || ($orderType->company_id !== null && (int) $orderType->company_id !== (int) $data['company_id'])) {
                throw ValidationException::withMessages(['order_type_id' => __('restaurant-pos::filament.scheduled_orders.validation.order_type_company')]);
            }
            if ($scheduledAt->isPast()) {
                throw ValidationException::withMessages(['scheduled_at' => __('restaurant-pos::filament.scheduled_orders.validation.future')]);
            }

            if (isset($data['profile_id'])) {
                $profile = Profile::query()->where('company_id', $data['company_id'])
                    ->where('is_active', true)->lockForUpdate()->find($data['profile_id']);
                if (! $profile || ! in_array($orderType->code, $profile->enabled_order_types ?? [], true)) {
                    throw ValidationException::withMessages(['profile_id' => __('restaurant-pos::filament.scheduling.invalid_profile')]);
                }
                $this->validatePreparationSlot($profile, $scheduledAt, $releaseMinutes);
            } elseif (Profile::query()->where('company_id', $data['company_id'])->where('is_active', true)
                ->get(['settings'])->contains(fn (Profile $profile): bool => filled($profile->settings['scheduling']['capacity'] ?? null)
                    || filled($profile->settings['scheduling']['opens_at'] ?? null)
                    || filled($profile->settings['scheduling']['closes_at'] ?? null)
                    || filled($profile->settings['scheduling']['working_days'] ?? []))) {
                throw ValidationException::withMessages(['profile_id' => __('restaurant-pos::filament.scheduling.profile_required')]);
            }

            $payload = $data['payload'] ?? [];
            $payload['customer'] = array_replace($payload['customer'] ?? [], [
                'name' => $data['customer_name'], 'phone' => $data['customer_phone'] ?? null,
            ]);
            $payload['order_type'] = $orderType->code;
            $payload['table_id'] = $data['table_id'] ?? null;
            $payload['table_name'] = $data['table_name'] ?? null;
            $payload['notes'] = $data['notes'] ?? null;

            $order = ScheduledOrder::query()->create([
                ...$data,
                'scheduled_at' => $scheduledAt,
                'release_at'   => $scheduledAt->copy()->subRealMinutes($releaseMinutes),
                'status'       => 'scheduled',
                'payload'      => $payload,
            ]);

            if (($data['source_channel'] ?? null) === 'online_qr' && ! ($payload['customer']['whatsapp_consent'] ?? false)) {
                $reminderMinutes = collect();
            }
            foreach ($reminderMinutes as $minutes) {
                $remindAt = $scheduledAt->copy()->subMinutes($minutes);
                if ($remindAt->isFuture()) {
                    $order->reminders()->create(['channel' => 'whatsapp', 'remind_at' => $remindAt, 'status' => 'pending']);
                }
            }

            return $order->load('reminders');
        }, 3);
    }

    private function validatePreparationSlot(Profile $profile, Carbon $scheduledAt, int $releaseMinutes): void
    {
        if (! $this->canPrepareAt($profile, $scheduledAt, $releaseMinutes)) {
            throw ValidationException::withMessages(['scheduled_at' => __('restaurant-pos::filament.scheduling.outside_hours')]);
        }

        $policy = $profile->settings['scheduling'] ?? [];
        $capacity = (int) ($policy['capacity'] ?? 0);
        if ($capacity <= 0) {
            return;
        }
        $slotStart = $this->slotStart($profile, $scheduledAt);
        $bookings = $this->bookings($profile)
            ->where('scheduled_at', '>=', $slotStart)
            ->where('scheduled_at', '<', $slotStart->copy()->addRealMinutes(30))
            ->limit($capacity)
            ->lockForUpdate()
            ->pluck('id')->count();
        if ($bookings >= $capacity) {
            throw ValidationException::withMessages(['scheduled_at' => __('restaurant-pos::filament.scheduling.slot_full')]);
        }
    }

    /** @return list<string> */
    public function availableSlots(Profile $profile, int $releaseMinutes = 30): array
    {
        $first = $this->slotStart($profile, now()->addRealMinutes($releaseMinutes))->addRealMinutes(30);
        $end = now()->addDays(7);
        $capacity = (int) ($profile->settings['scheduling']['capacity'] ?? 0);
        $bookings = $capacity > 0
            ? $this->bookings($profile)->where('scheduled_at', '>=', $first)->where('scheduled_at', '<', $end)
                ->get(['scheduled_at'])->countBy(fn (ScheduledOrder $order): int => $this->slotStart($profile, $order->scheduled_at)->timestamp)
            : collect();
        $slots = [];
        for ($slot = $first; $slot->lt($end) && count($slots) < 96; $slot->addRealMinutes(30)) {
            if ($this->canPrepareAt($profile, $slot, $releaseMinutes) && ($capacity <= 0 || $bookings->get($slot->timestamp, 0) < $capacity)) {
                $slots[] = $slot->copy()->setTimezone(($profile->settings['scheduling']['timezone'] ?? null) ?: config('app.timezone'))->toIso8601String();
            }
        }

        return $slots;
    }

    /** @return Builder<ScheduledOrder> */
    private function bookings(Profile $profile): Builder
    {
        return ScheduledOrder::query()->where('company_id', $profile->company_id)
            ->where(fn ($query) => $query->where('profile_id', $profile->getKey())->orWhereNull('profile_id'))
            ->whereIn('status', ['scheduled', 'released', 'accepted']);
    }

    private function slotStart(Profile $profile, Carbon $time): Carbon
    {
        $local = $time->copy()->setTimezone(($profile->settings['scheduling']['timezone'] ?? null) ?: config('app.timezone'));

        return $time->copy()->subRealSeconds(($local->minute % 30) * 60 + $local->second)->microsecond(0);
    }

    private function canPrepareAt(Profile $profile, Carbon $scheduledAt, int $releaseMinutes): bool
    {
        $policy = $profile->settings['scheduling'] ?? [];
        $opens = $policy['opens_at'] ?? null;
        $closes = $policy['closes_at'] ?? null;
        if (blank($opens) && blank($closes) && blank($policy['working_days'] ?? [])) {
            return true;
        }

        $days = array_map('strval', ($policy['working_days'] ?? []) ?: range(1, 7));
        $local = $scheduledAt->copy()->setTimezone(($policy['timezone'] ?? null) ?: config('app.timezone'));

        return $this->isWithinPreparationWindow($local, $releaseMinutes, $opens, $closes, $days);
    }

    /** @param  list<string>  $days */
    private function isWithinPreparationWindow(Carbon $scheduledAt, int $releaseMinutes, mixed $opens, mixed $closes, array $days): bool
    {
        $preparationStartsAt = $scheduledAt->copy()->subRealMinutes($releaseMinutes);
        if (blank($opens) && blank($closes)) {
            return in_array((string) $scheduledAt->dayOfWeekIso, $days, true)
                && $preparationStartsAt->isSameDay($scheduledAt);
        }
        if (! is_string($opens) || ! is_string($closes)
            || ! preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D', $opens)
            || ! preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/D', $closes)
            || $opens === $closes) {
            return false;
        }

        $day = $scheduledAt->copy()->startOfDay();
        foreach ([$day, $day->copy()->subDay()] as $openingDay) {
            if (! in_array((string) $openingDay->dayOfWeekIso, $days, true)) {
                continue;
            }
            $start = $openingDay->copy()->setTimeFromTimeString($opens);
            $end = $openingDay->copy()->addDays($closes < $opens ? 1 : 0)->setTimeFromTimeString($closes);
            if ($preparationStartsAt->gte($start) && $scheduledAt->lte($end)) {
                return true;
            }
        }

        return false;
    }
}
