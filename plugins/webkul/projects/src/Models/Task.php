<?php

namespace Webkul\Project\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Webkul\Chatter\Traits\HasChatter;
use Webkul\Chatter\Traits\HasLogActivity;
use Webkul\Field\Traits\HasCustomFields;
use Webkul\Partner\Models\Partner;
use Webkul\Project\Database\Factories\TaskFactory;
use Webkul\Project\Enums\TaskState;
use Webkul\Security\Models\User;
use Webkul\Security\Support\OwnerSource;
use Webkul\Security\Traits\HasOwnershipScope;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\Scopes\CompanyScope;
use Webkul\Support\Traits\BelongsToCompany;

class Task extends Model implements Sortable
{
    use BelongsToCompany;
    use HasChatter, HasCustomFields, HasFactory, HasLogActivity, HasOwnershipScope, SoftDeletes, SortableTrait;

    public const ACTIVITY_PLAN_PLUGIN = 'projects';

    protected $table = 'projects_tasks';

    protected $fillable = [
        'title',
        'description',
        'color',
        'priority',
        'state',
        'sort',
        'is_active',
        'is_recurring',
        'deadline',
        'working_hours_open',
        'working_hours_close',
        'allocated_hours',
        'remaining_hours',
        'effective_hours',
        'total_hours_spent',
        'subtask_effective_hours',
        'overtime',
        'progress',
        'stage_id',
        'project_id',
        'partner_id',
        'parent_id',
        'company_id',
        'creator_id',
    ];

    protected $casts = [
        'deadline'            => 'datetime',
        'priority'            => 'boolean',
        'is_active'           => 'boolean',
        'is_recurring'        => 'boolean',
        'working_hours_open'  => 'float',
        'working_hours_close' => 'float',
        'allocated_hours'     => 'float',
        'remaining_hours'     => 'float',
        'effective_hours'     => 'float',
        'total_hours_spent'   => 'float',
        'overtime'            => 'float',
        'state'               => TaskState::class,
    ];

    public string $recordTitleAttribute = 'title';

    public $sortable = [
        'order_column_name'  => 'sort',
        'sort_when_creating' => true,
    ];

    public static function autoAssignsCompany(): bool
    {
        return false;
    }

    protected function getLogAttributeLabels(): array
    {
        return [
            'title'             => __('projects::models/task.log-attributes.title'),
            'description'       => __('projects::models/task.log-attributes.description'),
            'color'             => __('projects::models/task.log-attributes.color'),
            'priority'          => __('projects::models/task.log-attributes.priority'),
            'state'             => __('projects::models/task.log-attributes.state'),
            'sort'              => __('projects::models/task.log-attributes.sort'),
            'is_active'         => __('projects::models/task.log-attributes.is_active'),
            'is_recurring'      => __('projects::models/task.log-attributes.is_recurring'),
            'deadline'          => __('projects::models/task.log-attributes.deadline'),
            'allocated_hours'   => __('projects::models/task.log-attributes.allocated_hours'),
            'stage.name'        => __('projects::models/task.log-attributes.stage'),
            'project.name'      => __('projects::models/task.log-attributes.project'),
            'partner.name'      => __('projects::models/task.log-attributes.partner'),
            'parent.title'      => __('projects::models/task.log-attributes.parent'),
            'company.name'      => __('projects::models/task.log-attributes.company'),
            'creator.name'      => __('projects::models/task.log-attributes.creator'),
        ];
    }

    public function getModelTitle(): string
    {
        return __('projects::models/task.title');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class);
    }

    public function prerequisiteTask(): BelongsTo
    {
        return $this->belongsTo(self::class, 'prerequisite_task_id');
    }

    public function subTasks(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function milestone(): BelongsTo
    {
        return $this->belongsTo(Milestone::class);
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(TaskStage::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'projects_task_users');
    }

    public function chatterResponsibles(): array
    {
        return ['users'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'projects_task_tag', 'task_id', 'tag_id');
    }

    public function timesheets(): HasMany
    {
        return $this->hasMany(Timesheet::class);
    }

    public function ownershipSources(): array
    {
        return [
            OwnerSource::column('creator_id'),
            OwnerSource::relation('users'),
            OwnerSource::followers(),
        ];
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function (self $task): void {
            if ($task->prerequisite_task_id === null) {
                return;
            }
            $prerequisite = static::query()->withoutGlobalScopes()->whereNull('deleted_at')->find($task->prerequisite_task_id);
            if ($prerequisite === null || (int) $prerequisite->project_id !== (int) $task->project_id) {
                throw ValidationException::withMessages(['project_id' => __('projects::branch-opening.invalid-prerequisite')]);
            }
            if ($task->isDirty('state') && in_array($task->state, [TaskState::APPROVED, TaskState::DONE], true)
                && ! in_array($prerequisite->state, [TaskState::APPROVED, TaskState::DONE], true)) {
                throw ValidationException::withMessages(['state' => __('projects::branch-opening.blocked')]);
            }
        });

        static::creating(function ($task) {
            $authUser = Auth::user();

            $task->creator_id ??= $authUser->id;

            $task->company_id = Project::withoutGlobalScope(CompanyScope::class)->find($task->project_id)?->company_id ?? current_company_id();
        });

        static::updated(function ($task) {
            $task->timesheets()->update([
                'project_id' => $task->project_id,
                'partner_id' => $task->partner_id ?? $task->project?->partner_id,
                'company_id' => $task->company_id ?? $task->project?->company_id,
            ]);
        });
    }

    protected static function newFactory(): TaskFactory
    {
        return TaskFactory::new();
    }
}
