<?php

namespace Webkul\TimeOff\Models;

use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Webkul\Chatter\Traits\HasChatter;
use Webkul\Chatter\Traits\HasLogActivity;
use Webkul\Employee\Models\Department;
use Webkul\Employee\Models\Employee;
use Webkul\Field\Traits\HasCustomFields;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Calendar;
use Webkul\Support\Models\Company;
use Webkul\Support\Traits\BelongsToCompany;
use Webkul\TimeOff\Enums\LeaveValidationType;
use Webkul\TimeOff\Enums\RequestDateFromPeriod;
use Webkul\TimeOff\Enums\State;
use Webkul\TimeOff\Services\LeaveSchedule;

class Leave extends Model
{
    use BelongsToCompany;
    use HasChatter, HasCustomFields, HasFactory, HasLogActivity;

    public const ACTIVITY_PLAN_PLUGIN = 'time-off';

    protected $table = 'time_off_leaves';

    public function getModelTitle(): string
    {
        return __('time-off::models/leave.title');
    }

    protected $fillable = [
        'user_id',
        'manager_id',
        'holiday_status_id',
        'employee_id',
        'employee_company_id',
        'company_id',
        'department_id',
        'calendar_id',
        'meeting_id',
        'first_approver_id',
        'second_approver_id',
        'creator_id',
        'private_name',
        'attachment',
        'state',
        'duration_display',
        'request_date_from_period',
        'request_date_from',
        'request_date_to',
        'notes',
        'request_unit_half',
        'request_unit_hours',
        'date_from',
        'date_to',
        'number_of_days',
        'number_of_hours',
        'request_hour_from',
        'request_hour_to',
    ];

    public function getLogAttributeLabels(): array
    {
        return [
            'user.name'                => __('time-off::models/leave.log-attributes.user'),
            'manger.name'              => __('time-off::models/leave.log-attributes.manager'),
            'holidayStatus.name'       => __('time-off::models/leave.log-attributes.holiday_status'),
            'employee.name'            => __('time-off::models/leave.log-attributes.employee'),
            'employeeCompany.name'     => __('time-off::models/leave.log-attributes.employee_company'),
            'department.name'          => __('time-off::models/leave.log-attributes.department'),
            'calendar.name'            => __('time-off::models/leave.log-attributes.calendar'),
            'firstApprover.name'       => __('time-off::models/leave.log-attributes.first_approver'),
            'lastApprover.name'        => __('time-off::models/leave.log-attributes.last_approver'),
            'private_name'             => __('time-off::models/leave.log-attributes.description'),
            'state'                    => __('time-off::models/leave.log-attributes.state'),
            'duration_display'         => __('time-off::models/leave.log-attributes.duration_display'),
            'request_date_from_period' => __('time-off::models/leave.log-attributes.request_date_from_period'),
            'request_date_from'        => __('time-off::models/leave.log-attributes.request_date_from'),
            'request_date_to'          => __('time-off::models/leave.log-attributes.request_date_to'),
            'notes'                    => __('time-off::models/leave.log-attributes.notes'),
            'request_unit_half'        => __('time-off::models/leave.log-attributes.request_unit_half'),
            'request_unit_hours'       => __('time-off::models/leave.log-attributes.request_unit_hours'),
            'date_from'                => __('time-off::models/leave.log-attributes.date_from'),
            'date_to'                  => __('time-off::models/leave.log-attributes.date_to'),
            'number_of_days'           => __('time-off::models/leave.log-attributes.number_of_days'),
            'number_of_hours'          => __('time-off::models/leave.log-attributes.number_of_hours'),
            'request_hour_from'        => __('time-off::models/leave.log-attributes.request_hour_from'),
            'request_hour_to'          => __('time-off::models/leave.log-attributes.request_hour_to'),
        ];
    }

    protected $casts = [
        'state'                    => State::class,
        'request_date_from_period' => RequestDateFromPeriod::class,
        'request_date_from'        => 'date',
        'date_from'                => 'date',
        'request_unit_half'        => 'boolean',
        'number_of_hours'          => 'decimal:4',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'manager_id');
    }

    public function holidayStatus(): BelongsTo
    {
        return $this->belongsTo(LeaveType::class, 'holiday_status_id');
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function employeeCompany(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'employee_company_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function calendar(): BelongsTo
    {
        return $this->belongsTo(Calendar::class, 'calendar_id');
    }

    public function firstApprover(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'first_approver_id');
    }

    public function secondApprover(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'second_approver_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function canDecide(bool $approve): bool
    {
        $actor = Auth::user();
        $reviewer = $actor?->employee;
        if (! $reviewer || ! $actor->can('update', $this) || $reviewer->id == $this->employee_id ||
            $reviewer->company_id != $this->company_id || $this->company_id != current_company_id() ||
            ! $this->holidayStatus || $this->state === State::REFUSE || ($approve && $this->state === State::VALIDATE_TWO)) {
            return false;
        }
        $type = $this->holidayStatus->leave_validation_type;
        if ($type === LeaveValidationType::MANAGER || ($type === LeaveValidationType::BOTH && $this->state === State::CONFIRM)) {
            return $actor->id == ($this->employee->leave_manager_id ?: $this->employee->parent?->user_id);
        }
        $officers = $this->holidayStatus->notifiedTimeOffOfficers;

        return (! $approve || $this->first_approver_id != $reviewer->id) && ($officers->isEmpty() || $officers->contains($actor));
    }

    public function decide(bool $approve): void
    {
        $this->getConnection()->transaction(function () use ($approve): void {
            $employee = Employee::query()->where('company_id', current_company_id())->lockForUpdate()->findOrFail($this->employee_id);
            $request = self::query()->where('employee_id', $employee->id)->lockForUpdate()->findOrFail($this->id);
            $request->setRelation('employee', $employee);
            if ($request->state !== $this->state || $request->getRawOriginal('updated_at') !== $this->getRawOriginal('updated_at')) {
                LeaveSchedule::fail('changed');
            }
            abort_unless($request->canDecide($approve), 403);
            $request->state = match (true) {
                ! $approve                                                                                                         => State::REFUSE,
                $request->holidayStatus->leave_validation_type === LeaveValidationType::BOTH && $request->state === State::CONFIRM => State::VALIDATE_ONE,
                default                                                                                                            => State::VALIDATE_TWO,
            };
            if ($approve) {
                LeaveSchedule::prepare($request);
                $field = $request->first_approver_id ? 'second_approver_id' : 'first_approver_id';
                $request->{$field} = Auth::user()->employee->id;
            }
            $request->persistDecision();
        });
        $this->refresh();
    }

    private function persistDecision(): void
    {
        if (! parent::save()) {
            LeaveSchedule::fail('changed');
        }
    }

    public function save(array $options = []): bool
    {
        return $this->getConnection()->transaction(function () use ($options): bool {
            $employee = Employee::query()->where('company_id', current_company_id())->lockForUpdate()->findOrFail($this->employee_id);
            if ($this->exists) {
                $stored = self::query()->where('employee_id', $employee->id)->lockForUpdate()->findOrFail($this->id);
                abort_unless(Auth::user()->can('update', $stored), 403);
                if ($stored->state !== State::CONFIRM || $stored->getRawOriginal('updated_at') !== $this->getRawOriginal('updated_at')) {
                    LeaveSchedule::fail('changed');
                }
            } else {
                abort_unless(Auth::user()->can('create', self::class), 403);
                $this->creator_id = Auth::id();
            }
            $this->company_id = $this->employee_company_id = $employee->company_id;
            $this->user_id = $employee->user_id;
            $this->manager_id = $employee->parent_id;
            $this->department_id = $employee->department_id;
            $this->setRelation('employee', $employee);
            if ($employee->user_id != Auth::id()) {
                abort_unless(Auth::user()->can('update', $this), 403);
            }
            $type = LeaveType::query()->where('company_id', $employee->company_id)->where('is_active', true)->findOrFail($this->holiday_status_id);
            $this->setRelation('holidayStatus', $type);
            $this->first_approver_id = $this->second_approver_id = null;
            LeaveSchedule::prepare($this);
            $conflict = LeaveSchedule::conflicts($this);
            $this->state = $type->leave_validation_type === LeaveValidationType::NO_VALIDATION && ! $conflict ? State::VALIDATE_TWO : State::CONFIRM;
            if (! parent::save($options)) {
                return false;
            }
            if ($conflict) {
                $recipient = $employee->leaveManager ?? $employee->parent?->user;
                Notification::make()->warning()->title(__('time-off::schedule.conflict', ['id'=>$this->id]))
                    ->sendToDatabase($recipient ?? $type->notifiedTimeOffOfficers);
            }

            return true;
        });
    }

    public function delete(): ?bool
    {
        return $this->getConnection()->transaction(function (): ?bool {
            $stored = self::query()->where('company_id', current_company_id())->lockForUpdate()->findOrFail($this->id);
            abort_unless(Auth::user()->can('delete', $stored), 403);
            if ($stored->state !== State::CONFIRM) {
                LeaveSchedule::fail('changed');
            }

            return parent::delete();
        });
    }
}
