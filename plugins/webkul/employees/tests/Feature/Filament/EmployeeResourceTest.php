<?php

use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Employee\Enums\DistanceUnit;
use Webkul\Employee\Filament\Resources\EmployeeResource\Pages\EditEmployee;
use Webkul\Partner\Models\Partner;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../Helpers/EmployeeHelper.php';

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('employees');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    FilamentHelper::actingAs([
        'view_any_employee_employee',
        'view_employee_employee',
        'update_employee_employee',
    ]);
});

it('saves an employee holding the default distance unit without touching that field', function (): void {
    $employee = EmployeeHelper::employee(['job_title' => 'Project Manager'])->refresh();

    Livewire::test(EditEmployee::class, ['record' => $employee->id])
        ->fillForm(['job_title' => 'Accountant'])
        ->call('save')
        ->assertHasNoFormErrors();

    $employee->refresh();

    expect($employee->job_title)->toBe('Accountant')
        ->and($employee->distance_home_work_unit)->toBe(DistanceUnit::KILOMETER->value);
});

it('adds the user who creates an employee as a follower', function () {
    $user = auth()->user();
    $user->forceFill(['partner_id' => Partner::factory()->create()->id])->saveQuietly();

    $employee = EmployeeHelper::employee(['name' => 'Follower Check']);

    expect($employee->fresh()->creator_id)->toBe($user->id)
        ->and($employee->followers()->pluck('partner_id')->all())->toContain($user->partner_id);
});
