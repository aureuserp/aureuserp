<?php

use Illuminate\Support\Facades\Gate;
use Livewire\Livewire;
use Webkul\Project\Filament\Resources\TaskResource\Pages\ManageTimesheets;
use Webkul\Project\Models\Task;
use Webkul\Project\Models\Timesheet;
use Webkul\Project\Settings\TimeSettings;
use Webkul\Security\Bouncer;
use Webkul\Security\Enums\PermissionType;
use Webkul\Security\Models\User;
use Webkul\Timesheet\Filament\Resources\TimesheetResource;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('timesheets');

    Bouncer::flushState();

    $settings = app(TimeSettings::class);
    $settings->enable_timesheets = true;
    $settings->save();
});

function timesheetPermissionTask(array $attributes = []): Task
{
    return Task::factory()
        ->afterMaking(function (Task $task): void {
            unset($task['visibility']);
        })
        ->create(['project_id' => null, ...$attributes]);
}

function timesheetPermissionEntry(Task $task, User $owner, float $hours): Timesheet
{
    return $task->timesheets()->create([
        'type'        => 'projects',
        'date'        => now()->toDateString(),
        'name'        => 'Entry of '.$owner->name,
        'unit_amount' => $hours,
        'user_id'     => $owner->getKey(),
        'creator_id'  => $owner->getKey(),
    ]);
}

function timesheetPermissionIndividualUser(array $permissions): User
{
    $user = FilamentHelper::actingAs($permissions, global: false);

    $user->forceFill(['resource_permission' => PermissionType::INDIVIDUAL])->saveQuietly();

    return $user;
}

it('keeps the task timesheets tab closed for a user without timesheet permissions', function () {
    FilamentHelper::actingAs(['view_any_project_task', 'view_project_task']);

    $task = timesheetPermissionTask();

    expect(ManageTimesheets::canAccess(['record' => $task]))->toBeFalse();
});

it('lets a user with timesheet permissions open the task timesheets tab and log time', function () {
    $user = FilamentHelper::actingAs([
        'view_any_project_task',
        'view_project_task',
        'view_any_timesheet_timesheet',
        'create_timesheet_timesheet',
    ]);

    $task = timesheetPermissionTask();

    expect(ManageTimesheets::canAccess(['record' => $task]))->toBeTrue();

    Livewire::test(ManageTimesheets::class, ['record' => $task->getKey()])
        ->callAction('create', data: [
            'date'        => now()->toDateString(),
            'user_id'     => $user->getKey(),
            'name'        => 'Wireframes',
            'unit_amount' => 2,
        ])
        ->assertHasNoFormErrors();

    expect(Timesheet::where('task_id', $task->getKey())->where('name', 'Wireframes')->value('unit_amount'))->toEqual(2);
});

it('lets an individual user update and delete only their own timesheets', function () {
    $user = timesheetPermissionIndividualUser(['update_timesheet_timesheet', 'delete_timesheet_timesheet']);
    $other = User::factory()->create();

    $task = timesheetPermissionTask();
    $own = timesheetPermissionEntry($task, $user, 1);
    $foreign = timesheetPermissionEntry($task, $other, 1);

    expect(Gate::forUser($user)->allows('update', $own))->toBeTrue()
        ->and(Gate::forUser($user)->allows('delete', $own))->toBeTrue()
        ->and(Gate::forUser($user)->allows('update', $foreign))->toBeFalse()
        ->and(Gate::forUser($user)->allows('delete', $foreign))->toBeFalse();
});

it('shows an individual user only their own timesheets on the task tab and the timesheets list', function () {
    $user = timesheetPermissionIndividualUser([
        'view_any_project_task',
        'view_project_task',
        'view_any_timesheet_timesheet',
    ]);
    $other = User::factory()->create();

    $task = timesheetPermissionTask(['creator_id' => $user->getKey()]);
    $own = timesheetPermissionEntry($task, $user, 1);
    $foreign = timesheetPermissionEntry($task, $other, 3);

    // The ownership scope is skipped for console runs, so act like a web request.
    (fn () => $this->isRunningInConsole = false)->call(app());

    Livewire::test(ManageTimesheets::class, ['record' => $task->getKey()])
        ->assertCanSeeTableRecords([$own])
        ->assertCanNotSeeTableRecords([$foreign]);

    expect(TimesheetResource::getEloquentQuery()->pluck('id')->all())->toContain($own->getKey())
        ->not->toContain($foreign->getKey());

    expect((float) $task->refresh()->effective_hours)->toEqual(4.0);
});

it('does not let an individual user log time for another employee', function () {
    timesheetPermissionIndividualUser([
        'view_any_project_task',
        'view_project_task',
        'view_any_timesheet_timesheet',
        'create_timesheet_timesheet',
    ]);
    $other = User::factory()->create();

    $task = timesheetPermissionTask();

    Livewire::test(ManageTimesheets::class, ['record' => $task->getKey()])
        ->callAction('create', data: [
            'date'        => now()->toDateString(),
            'user_id'     => $other->getKey(),
            'name'        => 'Not mine',
            'unit_amount' => 2,
        ])
        ->assertHasFormErrors(['user_id']);

    expect(Timesheet::where('name', 'Not mine')->exists())->toBeFalse();
});

it('shows the minutes of a partial hour entry on the task timesheets tab', function () {
    $user = FilamentHelper::actingAs([
        'view_any_project_task',
        'view_project_task',
        'view_any_timesheet_timesheet',
    ]);

    $task = timesheetPermissionTask();
    $entry = timesheetPermissionEntry($task, $user, 1.5);

    Livewire::test(ManageTimesheets::class, ['record' => $task->getKey()])
        ->assertTableColumnFormattedStateSet('unit_amount', '1:30', $entry);
});
