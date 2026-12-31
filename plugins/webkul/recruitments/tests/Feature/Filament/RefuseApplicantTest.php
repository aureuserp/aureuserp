<?php

use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Recruitment\Filament\Clusters\Applications\Resources\ApplicantResource\Pages\EditApplicant;
use Webkul\Recruitment\Filament\Clusters\Applications\Resources\ApplicantResource\Pages\ViewApplicant;
use Webkul\Recruitment\Mail\ApplicantRefuseMail;
use Webkul\Recruitment\Models\Applicant;
use Webkul\Recruitment\Models\Candidate;
use Webkul\Recruitment\Models\RefuseReason;
use Webkul\Support\Services\EmailService;

require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('recruitments');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    FilamentHelper::actingAs([
        'view_any_recruitment_applicant',
        'view_recruitment_applicant',
        'update_recruitment_applicant',
    ]);

    Mail::fake();

    $this->reason = RefuseReason::create(['name' => 'Duplicate', 'template' => 'applicant-refuse', 'is_active' => true]);
});

dataset('refuse pages', [
    'edit' => [EditApplicant::class, 'refuse'],
    'view' => [ViewApplicant::class, 'Refuse'],
]);

function applicantWithEmail(?string $email): Applicant
{
    $candidate = Candidate::create(['name' => 'Jane Doe', 'email_from' => $email, 'is_active' => true]);

    return Applicant::create(['candidate_id' => $candidate->id, 'create_date' => now(), 'is_active' => true]);
}

it('turns the notification off for a candidate without an email', function (string $page, string $action) {
    $applicant = applicantWithEmail(null);

    Livewire::test($page, ['record' => $applicant->getRouteKey()])
        ->mountAction($action)
        ->assertActionDataSet(['notify' => false])
        ->setActionData(['refuse_reason_id' => $this->reason->id])
        ->assertMountedActionModalSee(__('recruitments::filament/clusters/applications/resources/applicant/pages/edit-applicant.header-actions.refuse.form.fields.no-email'))
        ->callMountedAction()
        ->assertHasNoActionErrors();

    expect($applicant->refresh()->refuse_reason_id)->toBe($this->reason->id);

    Mail::assertNothingSent();
})->with('refuse pages');

it('does not refuse the applicant when the notification has no valid address', function (string $page, string $action, ?string $email, string $rule) {
    $applicant = applicantWithEmail(null);

    Livewire::test($page, ['record' => $applicant->getRouteKey()])
        ->callAction($action, ['refuse_reason_id' => $this->reason->id, 'notify' => true, 'email' => $email])
        ->assertHasActionErrors(['email' => $rule]);

    expect($applicant->refresh()->refuse_reason_id)->toBeNull()
        ->and($applicant->is_active)->toBeTrue();

    Mail::assertNothingSent();
})->with('refuse pages')->with([
    'empty'   => [null, 'required'],
    'invalid' => ['jane.doe', 'email'],
]);

it('emails a refused candidate by default', function (string $page, string $action) {
    $applicant = applicantWithEmail('jane.doe@example.com');

    Livewire::test($page, ['record' => $applicant->getRouteKey()])
        ->callAction($action, ['refuse_reason_id' => $this->reason->id])
        ->assertHasNoActionErrors();

    expect($applicant->refresh()->refuse_reason_id)->toBe($this->reason->id);

    Mail::assertSent(ApplicantRefuseMail::class, fn (ApplicantRefuseMail $mail): bool => $mail->hasTo('jane.doe@example.com'));
})->with('refuse pages');

it('reports it when the refusal is saved but its email cannot be sent', function (string $page, string $action) {
    $applicant = applicantWithEmail('jane.doe@example.com');

    $this->mock(EmailService::class)->shouldReceive('send')->once()->andThrow(new Exception('Connection refused'));

    Livewire::test($page, ['record' => $applicant->getRouteKey()])
        ->callAction($action, ['refuse_reason_id' => $this->reason->id])
        ->assertHasNoActionErrors();

    Notification::assertNotified(__('recruitments::filament/clusters/applications/resources/applicant/pages/edit-applicant.header-actions.refuse.email-failed.title'));

    expect($applicant->refresh()->refuse_reason_id)->toBe($this->reason->id);
})->with('refuse pages');
