<?php

namespace Webkul\Project\Actions;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Webkul\Project\Enums\ProjectVisibility;
use Webkul\Project\Enums\TaskState;
use Webkul\Project\Models\Milestone;
use Webkul\Project\Models\Project;
use Webkul\Project\Models\Task;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Company;

class CreateBranchOpeningProject
{
    public const TEMPLATE = 'branch-opening';

    public static function availableBranches(User $user): array
    {
        return Company::query()
            ->when(! $user->is_default, fn ($query) => $query->whereIn('id', $user->allowedCompanies()->select('companies.id')))
            ->orderBy('name')->pluck('name', 'id')->all();
    }

    public static function availableOwners(int $companyId): array
    {
        return User::query()->where('is_active', true)
            ->where(fn ($query) => $query->where('default_company_id', $companyId)
                ->orWhereHas('allowedCompanies', fn ($companies) => $companies->whereKey($companyId)))
            ->orderBy('name')->pluck('name', 'id')->all();
    }

    public function execute(User $operator, array $data): Project
    {
        foreach ([Project::class, Task::class, Milestone::class] as $model) {
            Gate::forUser($operator)->authorize('create', $model);
        }
        $companyId = (int) $data['company_id'];
        abort_unless(array_key_exists($companyId, self::availableBranches($operator)), 403);
        $owners = self::availableOwners($companyId);
        $roles = ['procurement_owner', 'installation_owner', 'acceptance_owner'];
        foreach ($roles as $role) {
            if (! array_key_exists((int) ($data[$role] ?? 0), $owners)) {
                throw ValidationException::withMessages([$role => __('projects::branch-opening.invalid-owner')]);
            }
        }

        $start = Carbon::parse($data['start_date'])->startOfDay();
        $opening = Carbon::parse($data['opening_date'])->endOfDay();
        if ($start->gt($opening)) {
            throw ValidationException::withMessages(['opening_date' => __('projects::branch-opening.invalid-dates')]);
        }
        $branchName = self::availableBranches($operator)[$companyId];
        $connection = (new Project)->getConnection();

        return $connection->transaction(function () use ($data, $operator, $companyId, $branchName, $start, $opening): Project {
            Company::query()->lockForUpdate()->findOrFail($companyId);
            $existing = Project::query()->withoutGlobalScopes()->where('company_id', $companyId)
                ->where('template_key', self::TEMPLATE)->whereDate('end_date', $opening)->whereNull('deleted_at')->first();
            if ($existing !== null) {
                Gate::forUser($operator)->authorize('view', $existing);

                return $existing;
            }

            $project = new Project([
                'name'                    => __('projects::branch-opening.project-name', ['branch' => $branchName]),
                'company_id'              => $companyId,
                'user_id'                 => (int) $data['acceptance_owner'],
                'creator_id'              => $operator->getKey(),
                'visibility'              => ProjectVisibility::INTERNAL->value,
                'start_date'              => $start,
                'end_date'                => $opening,
                'allow_milestones'        => true,
                'allow_task_dependencies' => true,
                'is_active'               => true,
            ]);
            $project->forceFill(['template_key' => self::TEMPLATE, 'cost_center_key' => $data['cost_center_key'] ?? null])->save();
            $stage = $project->taskStages()->create(['name' => __('projects::branch-opening.pending'), 'company_id' => $companyId, 'is_active' => true]);

            $previousTask = null;
            foreach (['procurement' => 0.4, 'installation' => 0.75, 'acceptance' => 1.0] as $phase => $fraction) {
                $deadline = $start->copy()->addDays((int) floor($start->diffInDays($opening) * $fraction))->endOfDay();
                $name = __('projects::branch-opening.'.$phase);
                $milestone = $project->milestones()->create(['name' => $name, 'deadline' => $deadline, 'is_completed' => false]);
                $task = $project->tasks()->make([
                    'title'                => $name,
                    'company_id'           => $companyId,
                    'creator_id'           => $operator->getKey(),
                    'state'                => TaskState::IN_PROGRESS,
                    'deadline'             => $deadline,
                    'stage_id'             => $stage->getKey(),
                ]);
                $task->prerequisiteTask()->associate($previousTask);
                $task->milestone()->associate($milestone);
                $task->save();
                $task->users()->attach((int) $data[$phase.'_owner']);
                $previousTask = $task;
            }

            return $project;
        }, 3);
    }
}
