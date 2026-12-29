<?php

use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Recruitment\Filament\Clusters\Applications\Resources\ApplicantResource;
use Webkul\Recruitment\Filament\Clusters\Applications\Resources\ApplicantResource\Pages\EditApplicant;
use Webkul\Recruitment\Mail\InterviewerAssignedMail;
use Webkul\Recruitment\Models\Applicant;
use Webkul\Recruitment\Models\Candidate;
use Webkul\Security\Models\User;
use Webkul\Support\Services\EmailService;

require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('recruitments');

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    $this->user = FilamentHelper::actingAs([
        'view_any_recruitment_applicant',
        'view_recruitment_applicant',
        'update_recruitment_applicant',
    ]);

    Mail::fake();

    $candidate = Candidate::create(['name' => 'Jane Doe', 'email_from' => 'jane.doe@example.com', 'is_active' => true]);

    $this->applicant = Applicant::create(['candidate_id' => $candidate->id, 'create_date' => now(), 'is_active' => true]);
});

function interviewerUser(): User
{
    return User::withoutEvents(fn (): User => User::factory()->create());
}

function saveInterviewers(Applicant $applicant, array $interviewerIds, array $data = []): void
{
    Livewire::test(EditApplicant::class, ['record' => $applicant->getRouteKey()])
        ->fillForm(['recruitments_applicant_interviewers' => $interviewerIds, ...$data])
        ->call('save')
        ->assertHasNoFormErrors();
}

it('saves the chosen interviewers and emails each of them', function () {
    $interviewers = collect([interviewerUser(), interviewerUser()]);

    saveInterviewers($this->applicant, $interviewers->pluck('id')->all(), ['salary_expected' => 9700]);

    expect($this->applicant->refresh()->salary_expected)->toBe(9700.0)
        ->and($this->applicant->interviewer()->pluck('users.id')->all())->toEqualCanonicalizing($interviewers->pluck('id')->all());

    Mail::assertSentCount(2);

    $applicantUrl = ApplicantResource::getUrl('view', ['record' => $this->applicant]);

    foreach ($interviewers as $interviewer) {
        Mail::assertSent(
            InterviewerAssignedMail::class,
            fn (InterviewerAssignedMail $mail): bool => $mail->hasTo($interviewer->email) && str_contains($mail->render(), $applicantUrl),
        );
    }
});

it('shows the saved interviewers when the applicant is opened again', function () {
    $interviewer = interviewerUser();

    $this->applicant->interviewer()->attach($interviewer);

    Livewire::test(EditApplicant::class, ['record' => $this->applicant->getRouteKey()])
        ->assertSchemaStateSet(['recruitments_applicant_interviewers' => [$interviewer->id]]);
});

it('emails only the interviewers added by a save', function () {
    [$kept, $removed, $added] = [interviewerUser(), interviewerUser(), interviewerUser()];

    $this->applicant->interviewer()->attach([$kept->id, $removed->id]);

    saveInterviewers($this->applicant, [$kept->id, $added->id]);

    expect($this->applicant->interviewer()->pluck('users.id')->all())->toEqualCanonicalizing([$kept->id, $added->id]);

    Mail::assertSentCount(1);
    Mail::assertSent(InterviewerAssignedMail::class, fn (InterviewerAssignedMail $mail): bool => $mail->hasTo($added->email));
});

it('removes every interviewer when the field is emptied', function () {
    $this->applicant->interviewer()->attach(interviewerUser());

    saveInterviewers($this->applicant, []);

    expect($this->applicant->interviewer()->exists())->toBeFalse();

    Mail::assertNothingSent();
});

it('does not email a user who assigns themselves', function () {
    saveInterviewers($this->applicant, [$this->user->id]);

    expect($this->applicant->interviewer()->pluck('users.id')->all())->toBe([$this->user->id]);

    Mail::assertNothingSent();
});

it('keeps the interviewers and reports it when their email cannot be sent', function () {
    $interviewer = interviewerUser();

    $this->mock(EmailService::class)->shouldReceive('send')->once()->andThrow(new Exception('Connection refused'));

    saveInterviewers($this->applicant, [$interviewer->id]);

    Notification::assertNotified(__('recruitments::filament/clusters/applications/resources/applicant/pages/edit-applicant.mail.interviewer-assigned.notification.title'));

    expect($this->applicant->interviewer()->pluck('users.id')->all())->toBe([$interviewer->id]);
});
