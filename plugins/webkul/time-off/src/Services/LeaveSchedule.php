<?php

namespace Webkul\TimeOff\Services;

use Carbon\Carbon;
use Carbon\CarbonImmutable;
use Illuminate\Validation\ValidationException;
use Webkul\PluginManager\Models\Plugin;
use Webkul\Shifts\Models\Shift;
use Webkul\TimeOff\Enums\State;
use Webkul\TimeOff\Models\Leave;
use Webkul\TimeOff\Models\LeaveAllocation;

final class LeaveSchedule
{
    /** @return array{CarbonImmutable,CarbonImmutable} */
    public static function interval(Leave $leave, string $zone): array
    {
        $start = CarbonImmutable::parse($leave->request_date_from->toDateString(), $zone);
        $end = CarbonImmutable::parse($leave->request_date_to ?? $start, $zone)->startOfDay()->addDay();
        if ($leave->request_unit_hours) {
            return [$start->addMinutes((int) round($leave->request_hour_from * 60)), $start->addMinutes((int) round($leave->request_hour_to * 60))];
        }
        if ($leave->request_unit_half) {
            return $leave->request_date_from_period?->value === 'afternoon'
                ? [$start->noon(), $start->addDay()] : [$start, $start->noon()];
        }

        return [$start, $end];
    }

    public static function conflicts(Leave $leave): bool
    {
        if (! $leave->user_id || ! in_array('shifts', Plugin::enabledNames(), true)) {
            return false;
        }
        [$from,$to] = self::interval($leave, $leave->calendar?->timezone ?: config('app.timezone'));

        return Shift::query()->where('company_id', $leave->company_id)->where('user_id', $leave->user_id)
            ->where('opened_at', '<', $to->setTimezone(config('app.timezone')))
            ->where(fn ($q) => $q->where('closed_at', '>', $from->setTimezone(config('app.timezone')))
                ->when($from->isPast(), fn ($open) => $open->orWhereNull('closed_at')))
            ->exists();
    }

    public static function prepare(Leave $leave): void
    {
        $calendar = $leave->employee->calendar;
        $zone = $calendar?->timezone ?: config('app.timezone');
        $partial = $leave->request_unit_hours || $leave->request_unit_half;
        if (! $leave->request_date_from || ($leave->request_unit_hours && ($leave->request_unit_half || $leave->request_hour_from < 0 || $leave->request_hour_to > 24 || $leave->request_hour_from === null))
            || ($leave->request_unit_half && ! $leave->request_date_from_period)) {
            self::fail('dates');
        }
        if ($partial || ! $leave->request_date_to) {
            $leave->request_date_to = $leave->request_date_from->toDateString();
        }
        [$from,$to] = self::interval($leave, $zone);
        if ($to <= $from || $from->diffInDays($to) > 366) {
            self::fail('dates');
        }
        $leave->date_from = $leave->request_date_from;
        $leave->date_to = $leave->request_date_to;
        $leave->calendar_id = $calendar?->id;
        $leave->setRelation('calendar', $calendar);
        $others = Leave::query()->where('employee_id', $leave->employee_id)->where('company_id', $leave->company_id)
            ->when($leave->exists, fn ($q) =>$q->whereKeyNot($leave->id))
            ->where('state', '!=', State::REFUSE->value)
            ->where('request_date_from', '<', $to->toDateTimeString())
            ->whereRaw('COALESCE(request_date_to,request_date_from) >= ?', [$from->toDateString()])->lockForUpdate()->get();
        foreach ($others as $other) {
            [$start,$end] = self::interval($other, $zone);
            if ($start < $to && $end > $from) {
                self::fail('overlap');
            }
        }
        $daily = (float) ($calendar?->hours_per_day ?: 8);
        if ($calendar) {
            $duration = $calendar->getWorkDurationData(Carbon::instance($from), Carbon::instance($to),
                ! $leave->holidayStatus->include_public_holidays_in_duration,
                fn ($q) => $q->where('company_id', $leave->company_id)->where('time_type', 'leave'));
            $hours = $duration['hours'];
            $days = $duration['days'];
        } else {
            $days = 0;
            for ($day = $from->startOfDay(); $day < $to; $day = $day->addDay()) {
                if ($day->isWeekday()) {
                    $days++;
                }
            }
            $hours = $days * ($partial ? ($leave->request_unit_half ? $daily / 2 : $from->diffInMinutes($to) / 60) : $daily);
        }
        if ($hours <= 0) {
            self::fail('dates');
        }
        $leave->number_of_hours = round($hours, 4);
        $leave->number_of_days = $partial ? ($leave->request_unit_half ? 0.5 : round($hours / $daily, 4)) : $days;
        $leave->duration_display = __('time-off::schedule.days', ['days'=>$leave->number_of_days]);
        if ($leave->holidayStatus->requires_allocation === 'yes') {
            self::balance($leave, true);
        }
    }

    /** Spend earliest-expiring eligible grants first. Amounts use ten-thousandths of a day. */
    public static function balance(Leave $leave, bool $reserve = false): float
    {
        $scope = ['employee_id'=>$leave->employee_id, 'company_id'=>$leave->company_id, 'holiday_status_id'=>$leave->holiday_status_id];
        $grants = LeaveAllocation::query()->where($scope)->where('state', State::VALIDATE_TWO->value)
            ->orderByRaw('date_to IS NULL, date_to, id')->when($reserve, fn ($q) =>$q->lockForUpdate())->get()
            ->map(fn ($row) =>['start'=>substr($row->getRawOriginal('date_from'), 0, 10), 'end'=>substr($row->getRawOriginal('date_to') ?? '9999-12-31', 0, 10), 'units'=>(int) round($row->number_of_days * 10000)])->all();
        $requests = Leave::query()->where($scope)->where('state', '!=', State::REFUSE->value)
            ->when($reserve && $leave->exists, fn ($q) =>$q->whereKeyNot($leave->id))
            ->orderBy('id')->when($reserve, fn ($q) =>$q->lockForUpdate())->get();
        if ($reserve) {
            $requests->push($leave);
        }
        $debt = 0;
        foreach ($requests->sortBy('request_date_from') as $request) {
            $start = $request->request_date_from->toDateString();
            $end = substr($request->request_date_to ?? $start, 0, 10);
            $remaining = (int) round($request->number_of_days * 10000);
            foreach ($grants as $i=>$grant) {
                if ($grant['start'] <= $start && $grant['end'] >= $end) {
                    $used = min($remaining, $grant['units']);
                    $remaining -= $used;
                    $grants[$i]['units'] -= $used;
                }
            }
            $debt += $remaining;
        }
        if ($reserve && $debt > ($leave->holidayStatus->allows_negative ? max(0, (int) $leave->holidayStatus->max_allowed_negative) * 10000 : 0)) {
            self::fail('balance');
        }
        $date = $leave->request_date_from->toDateString();

        return (array_sum(array_column(array_filter($grants, fn ($g) =>$g['start'] <= $date && $date <= $g['end']), 'units')) - $debt) / 10000;
    }

    public static function fail(string $reason): never
    {
        throw ValidationException::withMessages(['request_date_from'=>__('time-off::schedule.'.$reason)]);
    }
}
