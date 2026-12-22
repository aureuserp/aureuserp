<?php

use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Project\Filament\Resources\ProjectResource\Pages\ManageTasks;
use Webkul\Project\Filament\Resources\TaskResource\Pages\ListTasks;
use Webkul\Project\Models\Milestone;
use Webkul\Project\Models\Project;
use Webkul\Project\Models\Task;
use Webkul\Project\Models\TaskStage;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('projects');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    FilamentHelper::actingAs([
        'view_any_project_task',
        'view_project_task',
        'update_project_task',
        'view_any_project_project',
        'view_project_project',
    ]);

    $this->projectA = Project::factory()->create();
    $this->projectB = Project::factory()->create();
    $this->stageA = TaskStage::factory()->create(['project_id' => $this->projectA->id]);
    $this->stageB = TaskStage::factory()->create(['project_id' => $this->projectB->id]);
    $this->task = Task::create(['title' => 'Task A', 'state' => 'in_progress', 'project_id' => $this->projectA->id, 'stage_id' => $this->stageA->id]);
});

it('keeps a task on its own project stage when dropped on another project stage', function () {
    Livewire::test(ListTasks::class)
        ->set('tableGrouping', 'stage:asc')
        ->call('moveRecord', (string) $this->task->id, (string) $this->stageB->id, [(string) $this->task->id]);

    expect($this->task->refresh()->stage_id)->toBe($this->stageA->id);
});

it('keeps a task on its own project milestone when dropped on another project milestone', function () {
    $own = Milestone::factory()->create(['project_id' => $this->projectA->id]);
    $other = Milestone::factory()->create(['project_id' => $this->projectB->id]);
    $this->task->forceFill(['milestone_id' => $own->id])->save();

    Livewire::test(ListTasks::class)
        ->set('tableGrouping', 'milestone:asc')
        ->call('moveRecord', (string) $this->task->id, (string) $other->id, [(string) $this->task->id]);

    expect($this->task->refresh()->milestone_id)->toBe($own->id);
});

it('clears the milestone when a task moves to another project', function () {
    $milestone = Milestone::factory()->create(['project_id' => $this->projectA->id]);
    $this->task->forceFill(['milestone_id' => $milestone->id])->save();

    Livewire::test(ListTasks::class)
        ->set('tableGrouping', 'project:asc')
        ->call('moveRecord', (string) $this->task->id, (string) $this->projectB->id, [(string) $this->task->id]);

    expect($this->task->refresh())
        ->project_id->toBe($this->projectB->id)
        ->milestone_id->toBeNull();
});

it('clears the milestone when a task is dropped in the none column of a project board', function () {
    $milestone = Milestone::factory()->create(['project_id' => $this->projectA->id]);
    $this->task->forceFill(['milestone_id' => $milestone->id])->save();

    Livewire::test(ManageTasks::class, ['record' => $this->projectA->id])
        ->set('tableGrouping', 'milestone:asc')
        ->call('moveRecord', (string) $this->task->id, 'none', [(string) $this->task->id]);

    expect($this->task->refresh()->milestone_id)->toBeNull();
});

it('leaves the sort of tasks outside the project unchanged on reorder', function () {
    $foreign = Task::create(['title' => 'Task B', 'state' => 'in_progress', 'project_id' => $this->projectB->id, 'stage_id' => $this->stageB->id]);
    $foreign->forceFill(['sort' => 99])->save();

    Livewire::test(ManageTasks::class, ['record' => $this->projectA->id])
        ->call('moveRecord', (string) $this->task->id, (string) $this->stageA->id, [(string) $foreign->id, (string) $this->task->id]);

    expect($foreign->refresh()->sort)->toBe(99);
});
