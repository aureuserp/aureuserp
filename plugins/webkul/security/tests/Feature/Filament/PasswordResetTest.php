<?php

use Filament\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Security\Filament\Auth\PasswordReset\RequestPasswordReset;
use Webkul\Security\Filament\Auth\PasswordReset\ResetPassword;
use Webkul\Security\Models\User;
use Webkul\Security\Settings\UserSettings;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';

beforeEach(function (): void {
    TestBootstrapHelper::ensureERPInstalled();

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

function setAdminPasswordReset(bool $enabled): void
{
    $settings = settings(UserSettings::class);

    $settings->enable_reset_password = $enabled;

    $settings->save();
}

function makePasswordResetUser(): User
{
    return User::withoutEvents(fn (): User => User::factory()->create(['is_active' => true]));
}

it('shows the forgot password link on the admin login page when password reset is enabled', function (): void {
    setAdminPasswordReset(true);

    $response = $this->get('/admin/login')->assertOk();

    expect(str_contains($response->getContent(), 'admin/password-reset/request'))->toBeTrue();
});

it('hides the forgot password link on the admin login page when password reset is disabled', function (): void {
    setAdminPasswordReset(false);

    $response = $this->get('/admin/login')->assertOk();

    expect(str_contains($response->getContent(), 'admin/password-reset/request'))->toBeFalse();
});

it('opens the password reset pages when password reset is enabled', function (): void {
    setAdminPasswordReset(true);

    $url = Filament::getResetPasswordUrl('token', makePasswordResetUser());

    $this->get('/admin/password-reset/request')->assertOk();

    $this->get($url)->assertOk();
});

it('returns not found for the password reset request page when password reset is disabled', function (): void {
    setAdminPasswordReset(false);

    $this->get('/admin/password-reset/request')->assertNotFound();
});

it('returns not found for an already issued reset link when password reset is disabled', function (): void {
    $url = Filament::getResetPasswordUrl('token', makePasswordResetUser());

    setAdminPasswordReset(false);

    $this->get($url)->assertNotFound();
});

it('sends a reset link when password reset is enabled', function (): void {
    Notification::fake();

    setAdminPasswordReset(true);

    $user = makePasswordResetUser();

    Livewire::test(RequestPasswordReset::class)
        ->fillForm(['email' => $user->email])
        ->call('request')
        ->assertHasNoFormErrors();

    Notification::assertSentTo($user, ResetPasswordNotification::class);
});

it('sends no reset link from a request page that was open before password reset was disabled', function (): void {
    Notification::fake();

    setAdminPasswordReset(true);

    $user = makePasswordResetUser();

    $page = Livewire::test(RequestPasswordReset::class)
        ->fillForm(['email' => $user->email]);

    setAdminPasswordReset(false);

    $page->call('request')->assertStatus(404);

    Notification::assertNothingSent();

    expect(Password::broker()->getRepository()->recentlyCreatedToken($user))->toBeFalse();
});

it('keeps the password when a reset form that was open is submitted after password reset was disabled', function (): void {
    setAdminPasswordReset(true);

    $user = makePasswordResetUser();

    $originalPassword = $user->password;

    $page = Livewire::test(ResetPassword::class, [
        'email' => $user->email,
        'token' => Password::broker()->createToken($user),
    ])
        ->set('password', 'New-strict-pass-123')
        ->set('passwordConfirmation', 'New-strict-pass-123');

    setAdminPasswordReset(false);

    $page->call('resetPassword')->assertStatus(404);

    expect($user->refresh()->password)->toBe($originalPassword)
        ->and(Hash::check('New-strict-pass-123', $user->password))->toBeFalse();
});
