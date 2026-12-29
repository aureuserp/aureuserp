<?php

use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\URL;
use Livewire\Features\SupportTesting\Testable;
use Livewire\Livewire;
use Webkul\Project\Filament\Resources\ProjectResource\Pages\ManageMilestones;
use Webkul\Project\Models\Milestone;
use Webkul\Project\Models\Project;
use Webkul\Project\Settings\TaskSettings;

require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('projects');

    SecurityHelper::disableUserEvents();

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    TaskSettings::fake(['enable_milestones' => true]);

    FilamentHelper::actingAs([
        'view_any_project_project',
        'view_project_project',
        'update_project_project',
        'view_any_project_milestone',
        'view_project_milestone',
        'create_project_milestone',
        'update_project_milestone',
    ]);

    $this->project = Project::factory()->create(['allow_milestones' => true]);

    $this->travelTo(now()->startOfSecond());
});

afterEach(fn () => SecurityHelper::restoreUserEvents());

function manageMilestones(Project $project): Testable
{
    return Livewire::test(ManageMilestones::class, ['record' => $project->getRouteKey()]);
}

function projectMilestone(Project $project, bool $isCompleted): Milestone
{
    return Milestone::factory()->create([
        'project_id'   => $project->id,
        'is_completed' => $isCompleted,
        'completed_at' => $isCompleted ? now()->subWeek() : null,
    ]);
}

it('sets the completion date of a milestone created as completed', function () {
    manageMilestones($this->project)
        ->callAction(TestAction::make(CreateAction::class)->table(), ['name' => 'Go-live', 'is_completed' => true])
        ->assertHasNoFormErrors();

    $milestone = $this->project->milestones()->sole();

    expect($milestone->is_completed)->toBeTrue()
        ->and($milestone->completed_at)->toEqual(now());
});

it('leaves the completion date empty for a milestone created as open', function () {
    manageMilestones($this->project)
        ->callAction(TestAction::make(CreateAction::class)->table(), ['name' => 'Phase 2', 'is_completed' => false])
        ->assertHasNoFormErrors();

    expect($this->project->milestones()->sole()->completed_at)->toBeNull();
});

it('sets the completion date when a milestone is completed in the edit form', function () {
    $milestone = projectMilestone($this->project, isCompleted: false);

    manageMilestones($this->project)
        ->callAction(TestAction::make(EditAction::class)->table($milestone), ['is_completed' => true])
        ->assertHasNoFormErrors();

    expect($milestone->refresh()->completed_at)->toEqual(now());
});

it('replaces a stale completion date when an old reopened milestone is completed in the edit form', function () {
    $milestone = projectMilestone($this->project, isCompleted: true);
    $milestone->updateQuietly(['is_completed' => false]);

    expect($milestone->refresh()->completed_at)->toEqual(now()->subWeek());

    manageMilestones($this->project)
        ->callAction(TestAction::make(EditAction::class)->table($milestone), ['is_completed' => true])
        ->assertHasNoFormErrors();

    expect($milestone->refresh()->completed_at)->toEqual(now());
});

it('preserves a new completion date explicitly supplied to the model', function () {
    $milestone = projectMilestone($this->project, isCompleted: true);
    $milestone->updateQuietly(['is_completed' => false]);

    $completedAt = now()->subDay();

    $milestone->update(['is_completed' => true, 'completed_at' => $completedAt]);

    expect($milestone->refresh()->completed_at)->toEqual($completedAt);
});

it('clears the completion date when a milestone is reopened in the edit form', function () {
    $milestone = projectMilestone($this->project, isCompleted: true);

    manageMilestones($this->project)
        ->callAction(TestAction::make(EditAction::class)->table($milestone), ['is_completed' => false])
        ->assertHasNoFormErrors();

    expect($milestone->refresh()->is_completed)->toBeFalse()
        ->and($milestone->completed_at)->toBeNull();
});

it('keeps the completion date when a completed milestone is edited', function () {
    $milestone = projectMilestone($this->project, isCompleted: true);

    manageMilestones($this->project)
        ->callAction(TestAction::make(EditAction::class)->table($milestone), ['name' => 'Renamed'])
        ->assertHasNoFormErrors();

    expect($milestone->refresh()->name)->toBe('Renamed')
        ->and($milestone->completed_at)->toEqual(now()->subWeek());
});

it('sets and clears the completion date from the list switch', function () {
    $milestone = projectMilestone($this->project, isCompleted: false);
    $milestone->updateQuietly(['completed_at' => now()->subWeek()]);

    expect($milestone->refresh()->completed_at)->toEqual(now()->subWeek());

    $page = manageMilestones($this->project)
        ->call('updateTableColumnState', 'is_completed', (string) $milestone->getKey(), true);

    expect($milestone->refresh()->completed_at)->toEqual(now());

    $page->call('updateTableColumnState', 'is_completed', (string) $milestone->getKey(), false);

    expect($milestone->refresh()->completed_at)->toBeNull();
});
