<?php

namespace Webkul\Timesheet\Filament\Pages;

use Carbon\CarbonImmutable;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Schema;
use Webkul\PluginManager\Models\Plugin;
use Webkul\Shifts\Models\Shift;
use Webkul\Support\Enums\NavigationGroup;
use Webkul\Timesheet\Models\AttendanceInterval;
use Webkul\Timesheet\Models\Timesheet;
use Webkul\Timesheet\Services\RecordAttendance;

class AttendanceRegister extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'timesheets::filament.pages.attendance-register';

    public static function canAccess(): bool
    {
        return current_company_id() && auth()->user()?->can('view_any_timesheet_timesheet')
            && Schema::hasTable('timesheet_attendances') && in_array('timesheets', Plugin::enabledNames(), true);
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::Project;
    }

    public static function getNavigationLabel(): string
    {
        return __('timesheets::attendance.title');
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }

    private static function local(AttendanceInterval $record, string $field): ?string
    {
        return $record->{$field} ? CarbonImmutable::parse($record->{$field}, 'UTC')->setTimezone($record->timezone)->toDateTimeString() : null;
    }

    public function table(Table $table): Table
    {
        $all = auth()->user()->can('bypass_ownership_scope');
        $query = AttendanceInterval::query()->where('timesheet_attendances.company_id', current_company_id())->with('employee')
            ->when(! $all, fn (Builder $q) => $q->where(fn (Builder $q) => $q->where('user_id', auth()->id())
                ->orWhereHas('employee', fn (Builder $e) =>$e->where('attendance_manager_id', auth()->id()))))
            ->select('timesheet_attendances.*')
            ->selectSub(Timesheet::query()->selectRaw('SUM(unit_amount)')->where('type', 'projects')
                ->whereColumn('analytic_records.company_id', 'timesheet_attendances.company_id')
                ->whereColumn('analytic_records.user_id', 'timesheet_attendances.user_id')
                ->whereColumn('analytic_records.date', 'timesheet_attendances.business_date'), 'project_hours');
        if (Schema::hasTable('shifts') && in_array('shifts', Plugin::enabledNames(), true)) {
            $query->selectSub(Shift::query()->selectRaw('COUNT(*)')
                ->whereColumn('shifts.company_id', 'timesheet_attendances.company_id')
                ->whereColumn('shifts.user_id', 'timesheet_attendances.user_id')
                ->whereRaw('shifts.opened_at < COALESCE(timesheet_attendances.effective_end, UTC_TIMESTAMP())')
                ->whereRaw('COALESCE(shifts.closed_at, UTC_TIMESTAMP()) > timesheet_attendances.effective_start'), 'shift_count');
        }

        return $table->query($query)->defaultSort('effective_start', 'desc')
            ->columns([
                TextColumn::make('employee.name')->label(__('timesheets::attendance.employee'))->searchable(),
                TextColumn::make('business_date')->label(__('timesheets::attendance.day'))->sortable(),
                TextColumn::make('effective_start')->label(__('timesheets::attendance.start'))->formatStateUsing(fn (AttendanceInterval $record) =>self::local($record, 'effective_start')),
                TextColumn::make('effective_end')->label(__('timesheets::attendance.end'))->formatStateUsing(fn (AttendanceInterval $record) =>self::local($record, 'effective_end'))->placeholder('—'),
                TextColumn::make('timezone')->label(__('timesheets::attendance.zone'))->toggleable(),
                TextColumn::make('hours')->label(__('timesheets::attendance.hours'))->state(fn (AttendanceInterval $record) =>$record->seconds() === null ? null : round($record->seconds() / 3600, 2)),
                TextColumn::make('project_hours')->label(__('timesheets::attendance.projects'))->numeric(2),
                TextColumn::make('shift_count')->label(__('timesheets::attendance.shifts'))->placeholder('—'),
                TextColumn::make('cost')->label(__('timesheets::attendance.cost'))->visible($all)
                    ->state(fn (AttendanceInterval $record) =>$record->hourly_rate === null || $record->seconds() === null ? null : number_format($record->seconds() * $record->hourly_rate / 3600, 2).' #'.$record->currency_id)->placeholder('—'),
                TextColumn::make('changes')->label(__('timesheets::attendance.changes'))->state(fn (AttendanceInterval $record) =>count($record->revisions ?? [])),
            ])->filters([
                Filter::make('date')->schema([DatePicker::make('day')->label(__('timesheets::attendance.day'))])
                    ->query(fn (Builder $query, array $data) =>$query->when($data['day'] ?? null, fn ($q, $day) =>$q->where('business_date', $day))),
            ])->recordActions([
                Action::make('revise')->label(__('timesheets::attendance.approve'))
                    ->visible(fn (AttendanceInterval $record) =>$record->exit_event && $record->user_id != auth()->id() && auth()->user()->can('update_timesheet_timesheet') && ($all || $record->employee?->attendance_manager_id == auth()->id()))
                    ->fillForm(fn (AttendanceInterval $record) =>['start'=>self::local($record, 'effective_start'), 'end'=>self::local($record, 'effective_end'), 'version'=>count($record->revisions ?? []), 'rate'=>$record->hourly_rate])
                    ->schema([Hidden::make('version'), DateTimePicker::make('start')->label(__('timesheets::attendance.start'))->required(),
                        DateTimePicker::make('end')->label(__('timesheets::attendance.end'))->required(),
                        TextInput::make('rate')->label(__('timesheets::attendance.rate'))->visible($all)->numeric()->minValue(0)->maxValue(999999999),
                        Textarea::make('reason')->label(__('timesheets::attendance.reason'))->required()->maxLength(500)])
                    ->action(fn (AttendanceInterval $record, array $data) =>app(RecordAttendance::class)->revise($record,$data)),
            ]);
    }
}
