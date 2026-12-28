<?php

use Filament\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Filament\Auth\Pages\PasswordReset\RequestPasswordReset;
use Filament\Facades\Filament;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Security\Models\User;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensureERPInstalled();

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

function makePasswordResetUser(): User
{
    return User::withoutEvents(fn (): User => User::factory()->create(['is_active' => true]));
}

it('sends a signed reset link using the configured public URL and the forced scheme', function (string $appUrl, string $publicUrl): void {
    Notification::fake();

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
