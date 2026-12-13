<?php

namespace Webkul\TimeOff\Filament\Widgets;

use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Support\Colors\Color;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;
use Webkul\TimeOff\Enums\State;
use Webkul\TimeOff\Models\Leave;
use Webkul\TimeOff\Models\LeaveType;
use Webkul\TimeOff\Services\LeaveSchedule;

class MyTimeOffWidget extends BaseWidget
{
    use HasWidgetShield;

    protected static function getPagePermission(): ?string
    {
        return 'widget_time_off_my_time_off_widget';
    }

    protected function getHeading(): ?string
    {
        return __('time-off::filament/widgets/my-time-off-widget.heading.title');
    }

    protected function getStats(): array
    {
        $employeeId = Auth::user()?->employee?->id;
        if (! $employeeId) {
            return [];
        }

        $leaveTypes = LeaveType::where('show_on_dashboard', '!=', 0)->get();

        $stats = [];

        foreach ($leaveTypes as $leaveType) {
            $record = new Leave(['company_id'=>current_company_id(), 'employee_id'=>$employeeId, 'holiday_status_id'=>$leaveType->id, 'request_date_from'=>today()]);
            $available = $leaveType->requires_allocation === 'yes' ? LeaveSchedule::balance($record) : '—';
            $stats[] = Stat::make($leaveType->name, $available)
                ->description(__('time-off::schedule.remaining'))
                ->color(Color::generateV3Palette($leaveType->color));
        }

        $pendingRequests = $this->calculatePendingRequests($employeeId);

        $stats[] = Stat::make(__('time-off::filament/widgets/my-time-off-widget.stats.pending-requests'), $pendingRequests)
            ->description(__('time-off::filament/widgets/my-time-off-widget.stats.time-off-requests'))
            ->color('danger');

        return $stats;
    }

    protected function calculatePendingRequests($employeeId)
    {
        return Leave::where('employee_id', $employeeId)
            ->whereIn('state', [State::CONFIRM, State::VALIDATE_ONE])
            ->count();
    }
}
