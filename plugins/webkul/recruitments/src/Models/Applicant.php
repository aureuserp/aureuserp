<?php

namespace Webkul\Recruitment\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Webkul\Chatter\Traits\HasChatter;
use Webkul\Chatter\Traits\HasLogActivity;
use Webkul\Employee\Models\Department;
use Webkul\Employee\Models\Employee;
use Webkul\Field\Traits\HasCustomFields;
use Webkul\Recruitment\Enums\ApplicationStatus;
use Webkul\Recruitment\Traits\HasApplicationStatus;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\UTMMedium;
use Webkul\Support\Models\UTMSource;
use Webkul\Support\Traits\BelongsToCompany;

class Applicant extends Model
{
    use BelongsToCompany;
    use HasApplicationStatus, HasChatter, HasCustomFields, HasLogActivity, SoftDeletes;

    public const ACTIVITY_PLAN_PLUGIN = 'recruitments';

    protected $table = 'recruitments_applicants';

    protected $fillable = [
        'source_id',
        'medium_id',
        'candidate_id',
        'stage_id',
        'last_stage_id',
        'company_id',
        'recruiter_id',
        'job_id',
        'department_id',
        'refuse_reason_id',
        'state',
        'creator_id',
        'email_cc',
        'priority',
        'salary_proposed_extra',
        'salary_expected_extra',
        'applicant_properties',
        'applicant_notes',
        'is_active',
        'create_date',
        'date_closed',
        'date_opened',
        'date_last_stage_updated',
        'refuse_date',
        'probability',
        'salary_proposed',
        'salary_expected',
        'delay_close',
    ];

    protected $casts = [
        'is_active'               => 'boolean',
        'create_date'             => 'date',
        'date_closed'             => 'date',
        'date_opened'             => 'date',
        'date_last_stage_updated' => 'date',
        'refuse_date'             => 'date',
        'applicant_properties'    => 'json',
        'probability'             => 'double',
        'salary_proposed'         => 'double',
        'salary_expected'         => 'double',
        'delay_close'             => 'double',
    ];

    protected $appends = [
        'application_status',
    ];

    public array $notificationData = [];

    public array $interviewerChanges = [];

    public function getModelTitle(): string
    {
        return __('recruitments::models/applicant.title');
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(UTMSource::class);
    }

    public function medium(): BelongsTo
    {
        return $this->belongsTo(UTMMedium::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function skills(): HasManyThrough
    {
        return $this->hasManyThrough(
            CandidateSkill::class,
            Candidate::class,
            'id',
            'candidate_id',
            'candidate_id',
            'id'
        );
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(Stage::class);
    }

    public function lastStage(): BelongsTo
    {
        return $this->belongsTo(Stage::class, 'last_stage_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function recruiter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recruiter_id');
    }

    public function interviewer()
    {
        return $this->belongsToMany(User::class, 'recruitments_applicant_interviewers', 'applicant_id', 'interviewer_id');
    }

    public function categories()
    {
        return $this->belongsToMany(ApplicantCategory::class, 'recruitments_applicant_applicant_categories', 'applicant_id', 'category_id');
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(JobPosition::class, 'job_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function refuseReason(): BelongsTo
    {
        return $this->belongsTo(RefuseReason::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public static function getStatusOptions(): array
    {
        return ApplicationStatus::options();
    }

    public function setAsHired(): bool
    {
        return $this->updateStatus(ApplicationStatus::HIRED->value);
    }

    public function setAsRefused(int $refuseReasonId): bool
    {
        return $this->updateStatus(ApplicationStatus::REFUSED->value, [
            'refuse_reason_id' => $refuseReasonId,
        ]);
    }

    public function setAsArchived(): bool
    {
        return $this->updateStatus(ApplicationStatus::ARCHIVED->value);
    }

    public function reopen(): bool
    {
        return $this->updateStatus(ApplicationStatus::ONGOING->value);
    }

    public function updateStage(array $data): bool
    {
        return $this->update($data);
    }

    public function getApplicationStatusAttribute(): ?ApplicationStatus
    {
        if ($this->refuse_reason_id) {
            return ApplicationStatus::REFUSED;
        } elseif (! $this->is_active || $this->deleted_at) {
            return ApplicationStatus::ARCHIVED;
        } elseif ($this->date_closed) {
            return ApplicationStatus::HIRED;
        } else {
            return ApplicationStatus::ONGOING;
        }
    }

    public function createEmployee(): Employee
    {
        return $this->getConnection()->transaction(function (): Employee {
            $application = static::query()->lockForUpdate()->findOrFail($this->getKey());
            $actor = Auth::user();
            abort_unless($actor instanceof User && $actor->can('update', $application), 403);
            $candidate = $application->candidate()->lockForUpdate()->firstOrFail();
            abort_unless($actor->can('view', $candidate), 403);

            if ($candidate->employee_id) {
                $employee = $candidate->employee()->firstOrFail();
                abort_unless($actor->can('view', $employee) && (int) $employee->company_id === (int) $application->company_id, 403);

                return $employee;
            }

            abort_unless($actor->can('create', Employee::class), 403);
            $job = $application->job()->lockForUpdate()->first();
            if (! $job?->is_active || ! $application->company_id || ! $candidate->partner_id || ! $candidate->is_active
                || $candidate->hired_applicant_id || $application->application_status !== ApplicationStatus::HIRED
                || ! $application->stage?->hired_stage
                || (int) $candidate->company_id !== (int) $application->company_id
                || (int) $job->company_id !== (int) $application->company_id
                || ($application->department_id && $job->department_id && $application->department_id !== $job->department_id)) {
                throw ValidationException::withMessages(['job_id' => __('recruitments::handoff.invalid')]);
            }

            $partner = $candidate->partner()->lockForUpdate()->firstOrFail();
            if ($partner->user_id || Employee::withoutGlobalScopes()->where('partner_id', $partner->id)->exists()) {
                throw ValidationException::withMessages(['candidate_id' => __('recruitments::handoff.linked')]);
            }

            $employee = Employee::create([
                'name'          => $candidate->name,
                'job_id'        => $job->id,
                'department_id' => $job->department_id ?? $application->department_id,
                'company_id'    => $application->company_id,
                'partner_id'    => $candidate->partner_id,
                'work_email'    => $candidate->email_from,
                'mobile_phone'  => $candidate->phone,
                'is_active'     => true,
                'creator_id'    => $actor->id,
            ]);

            $candidate->forceFill([
                'employee_id'        => $employee->id,
                'hired_applicant_id' => $application->id,
                'hired_by'           => $actor->id,
                'converted_at'       => now(),
            ])->saveQuietly();

            return $employee;
        }, 3);
    }

    public function approveLogin(): void
    {
        $this->getConnection()->transaction(function (): void {
            $application = static::query()->lockForUpdate()->findOrFail($this->getKey());
            $candidate = $application->candidate()->lockForUpdate()->firstOrFail();
            $employee = $candidate->employee()->lockForUpdate()->firstOrFail();
            $actor = Auth::user();
            abort_unless($actor instanceof User && $actor->can('update', $application)
                && $actor->can('update', $employee) && $actor->can('create', User::class)
                && (int) $candidate->hired_applicant_id === (int) $application->id
                && (int) $candidate->hired_by !== (int) $actor->id
                && (int) $application->company_id === (int) $employee->company_id
                && $application->application_status === ApplicationStatus::HIRED && $employee->is_active, 403);

            if (! $candidate->login_approved_at) {
                $candidate->forceFill(['login_approved_by' => $actor->id, 'login_approved_at' => now()])->saveQuietly();
            }
        }, 3);
    }

    public function handleApplicationCreation(): void
    {
        $authUser = Auth::user();

        $this->creator_id ??= $authUser->id;

        $this->company_id ??= current_company_id();
    }

    public function handleApplicationUpdation(): void
    {
        $original = $this->getRawOriginal();

        if ($this->isDirty('recruiter_id')) {
            $this->date_opened = now();
        }

        if ($this->isDirty('stage_id')) {
            $this->date_last_stage_updated = now();

            if (empty($original['stage_id'])) {
                $this->notificationData = $this->getAttributes();
            } else {
                $this->last_stage_id = $original['stage_id'];
            }
        }

        if ($this->relationLoaded('interviewer')) {
            $oldInterviewers = collect(
                $this->interviewer->pluck('id')
            );

            $newInterviewers = collect(
                $this->recruitments_applicant_interviewers ?? []
            );

            if (
                $oldInterviewers->isNotEmpty()
                || $newInterviewers->isNotEmpty()
            ) {
                $this->interviewerChanges = [
                    'old' => $oldInterviewers,
                    'new' => $newInterviewers,
                ];
            }
        }
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function (self $application): void {
            if ($application->exists && $application->isDirty(['job_id', 'company_id', 'candidate_id', 'date_closed', 'refuse_reason_id', 'is_active', 'stage_id'])
                && Candidate::withoutGlobalScopes()->where('hired_applicant_id', $application->id)->exists()) {
                throw ValidationException::withMessages(['stage_id' => __('recruitments::handoff.converted')]);
            }

            if ($application->job_id && $application->isDirty(['job_id', 'company_id', 'candidate_id'])) {
                $application->company_id ??= current_company_id();
                if (! $application->job()->where('company_id', $application->company_id)->exists()
                    || ! $application->candidate()->where('company_id', $application->company_id)->exists()) {
                    throw ValidationException::withMessages(['job_id' => __('recruitments::handoff.invalid')]);
                }
            }
        });

        static::creating(function ($applicant) {
            $applicant->handleApplicationCreation();
        });

        static::updating(function ($applicant) {
            $applicant->handleApplicationUpdation();
        });
    }
}
