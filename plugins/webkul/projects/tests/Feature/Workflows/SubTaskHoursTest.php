<?php

use Webkul\Project\Models\Project;
use Webkul\Project\Models\Task;
use Webkul\Project\Models\TaskStage;

require_once __DIR__.'/../../../../support/tests/Helpers/SecurityHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('projects');
    SecurityHelper::disableUserEvents();

    $project = Project::factory()->create();
    $stage = TaskStage::factory()->create(['project_id' => $project->id]);

    $task = fn (?Task $parent = null): Task => Task::factory()
        ->afterMaking(function (Task $task): void {
            unset($task['visibility']);
        })
        ->create([
            'project_id'      => $project->id,
            'stage_id'        => $stage->id,
            'parent_id'       => $parent?->id,
            'allocated_hours' => 10,
        ]);

    $this->top = $task();
    $this->child = $task($this->top);
    $this->grandchild = $task($this->child);
});

afterEach(fn () => SecurityHelper::restoreUserEvents());

function logSubTaskHours(Task $task, float $hours): mixed
{
    $timesheet = $task->timesheets()->make(['type' => 'projects', 'date' => now(), 'name' => 'Work', 'unit_amount' => $hours]);
    $timesheet->save();

    return $timesheet;
}

function expectTaskHours(Task $task, float $spent, float $own, float $subTasks, float $remaining, float $progress): void
{
    $task->refresh();

    expect([
        (float) $task->total_hours_spent,
        (float) $task->effective_hours,
        (float) $task->subtask_effective_hours,
        (float) $task->remaining_hours,
        (float) $task->progress,
    ])->toBe([$spent, $own, $subTasks, $remaining, $progress]);
}

it('counts the hours of nested sub-tasks in every task above them', function () {
    logSubTaskHours($this->child, 2);
    logSubTaskHours($this->grandchild, 3);

    expectTaskHours($this->top, 5, 0, 5, 5, 50);
    expectTaskHours($this->child, 5, 2, 3, 5, 50);
    expectTaskHours($this->grandchild, 3, 3, 0, 7, 30);
});

it('updates every task above when a nested line changes or is deleted', function () {
    logSubTaskHours($this->child, 2);
    $timesheet = logSubTaskHours($this->grandchild, 3);

    $timesheet->unit_amount = 6;
    $timesheet->save();

    expectTaskHours($this->top, 8, 0, 8, 2, 80);

    $timesheet->delete();

    expectTaskHours($this->top, 2, 0, 2, 8, 20);
});

it('stops when tasks are each other\'s parents', function () {
    $this->top->update(['parent_id' => $this->grandchild->id]);

    logSubTaskHours($this->grandchild, 3);

    expectTaskHours($this->top, 3, 0, 3, 7, 30);
});
