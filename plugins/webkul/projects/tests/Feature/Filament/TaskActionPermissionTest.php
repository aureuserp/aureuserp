<?php

use Livewire\Livewire;
use Webkul\Project\Enums\TaskState;
use Webkul\Project\Filament\Resources\TaskResource\Pages\ListTasks;
use Webkul\Project\Models\Task;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('projects');
});

function permissionTestTask(): Task
{
    return Task::factory()
        ->afterMaking(function (Task $task): void {
            unset($task['visibility']);
        })
        ->create(['priority' => false, 'state' => TaskState::IN_PROGRESS]);
}

it('refuses a priority or state change on a task from a view-only user', function () {
    FilamentHelper::actingAs(['view_any_project_task', 'view_project_task']);

    $task = permissionTestTask();

    Livewire::test(ListTasks::class)
        ->call('callTableColumnAction', 'priority', $task->getKey())
        ->call('mountTableAction', 'togglePriority', $task->getKey())
        ->call('mountTableAction', 'updateState', $task->getKey())
        ->setTableActionData(['state' => TaskState::APPROVED->value])
        ->call('callMountedAction');

    $task->refresh();

    expect($task->priority)->toBeFalse()
        ->and($task->state)->toBe(TaskState::IN_PROGRESS);
});

it('lets a user who may update tasks change their priority and state', function () {
    FilamentHelper::actingAs(['view_any_project_task', 'view_project_task', 'update_project_task']);

    $task = permissionTestTask();

    Livewire::test(ListTasks::class)
        ->callTableAction('togglePriority', $task)
        ->callTableAction('updateState', $task, data: ['state' => TaskState::APPROVED->value]);

    $task->refresh();

    expect($task->priority)->toBeTrue()
        ->and($task->state)->toBe(TaskState::APPROVED);
});
