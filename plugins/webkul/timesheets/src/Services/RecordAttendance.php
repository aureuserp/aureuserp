<?php

namespace Webkul\Timesheet\Services;

use App\Models\EdgeDevice;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Webkul\Employee\Models\Employee;
use Webkul\PluginManager\Models\Plugin;
use Webkul\RestaurantPos\Models\Profile;
use Webkul\Timesheet\Models\AttendanceInterval;

final class RecordAttendance
{
    public function apply(EdgeDevice $device, array $event): void
    {
        $payload = $event['payload'];
        $session = $event['aggregate_id'];
        $entry = $event['event_type'] === 'attendance.entered';
        if (! $device->company_id || ! Str::isUuid($session) || ! Str::isUuid($event['event_id'])
            || ! $event['occurred_at'] || ! in_array('timesheets', Plugin::enabledNames(), true)) {
            throw new \DomainException('Attendance contract unavailable.');
        }
        $employee = Employee::query()->where('company_id', $device->company_id)->where('user_id', $payload['user_id'])
            ->lockForUpdate()->findOrFail($payload['employee_id']);
        $row = AttendanceInterval::query()->where('session_id', $session)->lockForUpdate()->first();
        $at = CarbonImmutable::parse($event['occurred_at'])->utc()->startOfSecond();
        if ($at->greaterThan(now()->addMinutes(5))) {
            throw new \DomainException('Attendance clock ahead.');
        }
        if ($row && ($row->employee_id != $employee->id || $row->device_id != $device->id || $row->company_id != $device->company_id || $row->user_id != $employee->user_id)) {
            throw new \DomainException('Attendance identity mismatch.');
        }
        if ($entry) {
            if ($row && $row->entry_event === $event['event_id']) {
                return;
            }
            if ($row) {
                throw new \DomainException('Attendance session already exists.');
            }
            $zone = Schema::hasTable('restaurant_pos_profiles') ? Profile::query()->where('company_id', $employee->company_id)
                ->where('is_active', true)->latest('id')->first()?->settings['scheduling']['timezone'] ?? null : null;
            if (! in_array($zone, timezone_identifiers_list(), true)) {
                $zone = $employee->calendar?->timezone ?: config('app.timezone');
            }
            $row = new AttendanceInterval;
            $row->forceFill(['session_id'=> $session, 'entry_event'=>$event['event_id'], 'employee_id'=>$employee->id,
                'user_id'                => $employee->user_id, 'company_id'=>$device->company_id, 'device_id'=>$device->id,
                'entered_at'             => $at->toDateTimeString(), 'effective_start'=>$at->toDateTimeString(), 'timezone'=>$zone,
                'business_date'          => $at->setTimezone($zone)->toDateString(), 'currency_id'=>$employee->company?->currency_id]);
        } else {
            if (! $row || $row->entry_event !== ($payload['entry_event'] ?? null)) {
                throw new \DomainException('Attendance entry missing.');
            }
            if ($row->exit_event === $event['event_id']) {
                return;
            }
            if ($row->exit_event || $row->effective_end || $at->toDateTimeString() <= $row->effective_start) {
                throw new \DomainException('Attendance exit conflicts with register.');
            }
            $row->exit_event = $event['event_id'];
            $row->exited_at = $row->effective_end = $at->toDateTimeString();
        }
        $this->store($row);
    }

    public function revise(AttendanceInterval $original, array $data): void
    {
        $original->getConnection()->transaction(function () use ($original, $data): void {
            $employee = Employee::query()->where('company_id', current_company_id())->lockForUpdate()->findOrFail($original->employee_id);
            $row = AttendanceInterval::query()->where('employee_id', $employee->id)->where('company_id', current_company_id())->lockForUpdate()->findOrFail($original->id);
            abort_unless(auth()->user()->can('update_timesheet_timesheet') && auth()->id() != $row->user_id
                && ($employee->attendance_manager_id == auth()->id() || auth()->user()->can('bypass_ownership_scope')), 403);
            $from = CarbonImmutable::parse($data['start'], $row->timezone);
            $to = CarbonImmutable::parse($data['end'], $row->timezone);
            if ($from >= $to || $to->isFuture() || count($row->revisions ?? []) !== (int) $data['version'] || ! $row->exit_event) {
                throw ValidationException::withMessages(['end'=>__('timesheets::attendance.invalid')]);
            }
            $row->revisions = [...($row->revisions ?? []), ['approved_by'=> auth()->id(), 'at'=>now()->toIso8601String(),
                'reason'                                                 => $data['reason'], 'before'=>$row->only(['effective_start', 'effective_end', 'business_date', 'hourly_rate'])]];
            $row->effective_start = $from->utc()->toDateTimeString();
            $row->effective_end = $to->utc()->toDateTimeString();
            $row->business_date = $from->toDateString();
            if (auth()->user()->can('bypass_ownership_scope')) {
                $row->hourly_rate = $data['rate'] ?? null;
            }
            $this->store($row);
        });
    }

    private function store(AttendanceInterval $row): void
    {
        $overlap = AttendanceInterval::query()->where('employee_id', $row->employee_id)
            ->when($row->exists, fn ($q) =>$q->whereKeyNot($row->id))
            ->when($row->effective_end, fn ($q) =>$q->where('effective_start', '<', $row->effective_end))
            ->where(fn ($q) =>$q->whereNull('effective_end')->orWhere('effective_end', '>', $row->effective_start))
            ->lockForUpdate()->first();
        if ($overlap) {
            throw ValidationException::withMessages(['start'=>__('timesheets::attendance.invalid')]);
        }
        $row->saveOrFail();
    }
}
