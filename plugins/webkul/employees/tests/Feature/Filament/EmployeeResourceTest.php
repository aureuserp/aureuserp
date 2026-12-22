<?php

use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Employee\Enums\DistanceUnit;
use Webkul\Employee\Filament\Resources\EmployeeResource\Pages\EditEmployee;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../Helpers/EmployeeHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('employees');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    FilamentHelper::actingAs([
        'view_any_employee_employee',
        'view_employee_employee',
        'update_employee_employee',
    ]);
});

it('saves an employee holding the default distance unit without touching that field', function () {
    $employee = EmployeeHelper::employee(['job_title' => 'Project Manager'])->refresh();

    Livewire::test(EditEmployee::class, ['record' => $employee->id])
        ->fillForm(['job_title' => 'Accountant'])
        ->call('save')
        ->assertHasNoFormErrors();

    $employee->refresh();

    expect($employee->job_title)->toBe('Accountant')
        ->and($employee->distance_home_work_unit)->toBe(DistanceUnit::KILOMETER->value);
});
