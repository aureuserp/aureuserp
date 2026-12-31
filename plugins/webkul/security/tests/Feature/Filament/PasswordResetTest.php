<?php

use Filament\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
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

beforeEach(function () {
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

it('shows the forgot password link on the admin login page when password reset is enabled', function () {
    setAdminPasswordReset(true);

    $response = $this->get('/admin/login')->assertOk();

    expect(str_contains($response->getContent(), 'admin/password-reset/request'))->toBeTrue();
});

it('hides the forgot password link on the admin login page when password reset is disabled', function () {
    setAdminPasswordReset(false);

    $response = $this->get('/admin/login')->assertOk();

    expect(str_contains($response->getContent(), 'admin/password-reset/request'))->toBeFalse();
});

it('opens the password reset pages when password reset is enabled', function () {
    setAdminPasswordReset(true);

    $url = Filament::getResetPasswordUrl('token', makePasswordResetUser());

    $this->get('/admin/password-reset/request')->assertOk();

    $this->get($url)->assertOk();
});

it('returns not found for the password reset request page when password reset is disabled', function () {
    setAdminPasswordReset(false);

    $this->get('/admin/password-reset/request')->assertNotFound();
});

it('returns not found for an already issued reset link when password reset is disabled', function () {
    $url = Filament::getResetPasswordUrl('token', makePasswordResetUser());

    setAdminPasswordReset(false);

    $this->get($url)->assertNotFound();
});

it('sends a reset link when password reset is enabled', function () {
    Notification::fake();

    setAdminPasswordReset(true);

    $user = makePasswordResetUser();

    Livewire::test(RequestPasswordReset::class)
        ->fillForm(['email' => $user->email])
        ->call('request')
        ->assertHasNoFormErrors();

    Notification::assertSentTo($user, ResetPasswordNotification::class);
});

it('sends no reset link from a request page that was open before password reset was disabled', function () {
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

it('keeps the password when a reset form that was open is submitted after password reset was disabled', function () {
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

it('sends a signed reset link using the configured public URL and the forced scheme', function (string $appUrl, string $publicUrl): void {
    Notification::fake();

    setAdminPasswordReset(true);

    URL::forceScheme('https');

    $loginUrl = route('filament.admin.auth.login');
    config(['app.url' => $appUrl]);

    $user = makePasswordResetUser();

    Livewire::test(RequestPasswordReset::class)
        ->fillForm(['email' => $user->email])
        ->call('request')
        ->assertHasNoFormErrors();

    Notification::assertSentTo($user, ResetPasswordNotification::class, function (ResetPasswordNotification $notification) use ($publicUrl): bool {
        expect($notification->url)->toStartWith($publicUrl.'/admin/password-reset/reset?');

        return URL::hasValidSignature(Request::create($notification->url));
    });

    expect(route('filament.admin.auth.login'))->toBe($loginUrl);
})->with([
    'https URL'           => ['https://erp.example.com/', 'https://erp.example.com'],
    'http URL'            => ['http://erp.example.com', 'https://erp.example.com'],
    'port and sub-folder' => ['https://erp.example.com:8443/erp/', 'https://erp.example.com:8443/erp'],
]);

it('mails the canonical reset link when the request host is poisoned', function (string $requestRoot, array $headers): void {
    Notification::fake();

    setAdminPasswordReset(true);

    config(['app.url' => 'https://erp.example.com']);

    $user = makePasswordResetUser();

    $page = $this->withHeaders($headers)
        ->get($requestRoot.'/admin/password-reset/request')
        ->assertOk()
        ->getContent();

    preg_match('/wire:snapshot="([^"]+)"/', $page, $matches);

    $this->withHeaders($headers + ['X-Livewire' => '1'])
        ->postJson($requestRoot.app('livewire')->getUpdateUri(), [
            'components' => [[
                'snapshot' => html_entity_decode($matches[1]),
                'updates'  => ['data.email' => $user->email],
                'calls'    => [['path' => '', 'method' => 'request', 'params' => []]],
            ]],
        ])
        ->assertOk();

    Notification::assertSentTo($user, ResetPasswordNotification::class, function (ResetPasswordNotification $notification) use ($user): bool {
        $mail = $notification->toMail($user);

        expect($mail->actionUrl)->toStartWith('https://erp.example.com/admin/password-reset/reset?')
            ->and((string) $mail->render())->not->toContain('attacker.tld');

        return URL::hasValidSignature(Request::create($mail->actionUrl));
    });
})->with([
    'Host header'             => ['https://attacker.tld', []],
    'X-Forwarded-Host header' => ['https://erp.example.com', ['X-Forwarded-Host' => 'attacker.tld']],
]);

it('refuses to send a reset link when the public URL is not a valid absolute URL', function (?string $appUrl): void {
    Notification::fake();

    setAdminPasswordReset(true);

    config(['app.url' => $appUrl]);

    $user = makePasswordResetUser();

    expect(fn () => Livewire::test(RequestPasswordReset::class)
        ->fillForm(['email' => $user->email])
        ->call('request'))
        ->toThrow(RuntimeException::class, 'APP_URL must be an absolute http(s) URL');

    Notification::assertNothingSent();
})->with([
    'blank'          => [''],
    'missing'        => [null],
    'without scheme' => ['erp.example.com'],
    'other scheme'   => ['ftp://erp.example.com'],
]);
