<?php

use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Employee\Models\Employee;
use Webkul\Partner\Models\Partner;
use Webkul\Recruitment\Filament\Clusters\Applications\Resources\ApplicantResource\Pages\ViewApplicant;
use Webkul\Recruitment\Filament\Clusters\Applications\Resources\CandidateResource\Pages\ViewCandidate;
use Webkul\Recruitment\Models\Applicant;
use Webkul\Recruitment\Models\Candidate;
use Webkul\Support\Models\Company;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('recruitments');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');
});

function permissionTestCandidate(): Candidate
{
    return Candidate::query()->create([
        'name'       => 'Permission Test Candidate',
        'email_from' => 'permission-candidate@example.com',
        'partner_id' => Partner::query()->value('id'),
        'company_id' => Company::query()->value('id'),
    ]);
}

function permissionTestApplicant(): Applicant
{
    return Applicant::query()->create([
        'candidate_id' => permissionTestCandidate()->id,
        'company_id'   => Company::query()->value('id'),
    ]);
}

it('hides the applicant actions from a view-only user and refuses a crafted create employee', function () {
    FilamentHelper::actingAs(['view_any_recruitment_applicant', 'view_recruitment_applicant']);

    $applicant = permissionTestApplicant();
    $employees = Employee::query()->count();

    Livewire::test(ViewApplicant::class, ['record' => $applicant->getKey()])
        ->assertOk()
        ->assertActionHidden('createEmployee')
        ->assertActionHidden('Refuse')
        ->assertActionHidden('state')
        ->call('mountAction', 'createEmployee')
        ->call('callMountedAction');

    expect(Employee::query()->count())->toBe($employees)
        ->and($applicant->candidate->refresh()->employee_id)->toBeNull();
});

it('refuses create employee from a candidate to a view-only user', function () {
    FilamentHelper::actingAs(['view_any_recruitment_candidate', 'view_recruitment_candidate']);

    $candidate = permissionTestCandidate();
    $employees = Employee::query()->count();

    Livewire::test(ViewCandidate::class, ['record' => $candidate->getKey()])
        ->assertOk()
        ->assertActionHidden('createEmployee')
        ->call('mountAction', 'createEmployee')
        ->call('callMountedAction');

    expect(Employee::query()->count())->toBe($employees);
});

it('lets a user who may update applicants and create employees create the employee', function () {
    FilamentHelper::actingAs([
        'view_any_recruitment_applicant',
        'view_recruitment_applicant',
        'update_recruitment_applicant',
        'create_employee_employee',
    ]);

    $applicant = permissionTestApplicant();

    Livewire::test(ViewApplicant::class, ['record' => $applicant->getKey()])
        ->assertActionVisible('createEmployee')
        ->callAction('createEmployee');

    expect($applicant->candidate->refresh()->employee_id)->not->toBeNull();
});
