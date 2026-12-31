<?php

use App\Http\Middleware\SetLocale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Webkul\Security\Models\User;

require_once __DIR__.'/../../Helpers/SecurityHelper.php';
require_once __DIR__.'/../../Helpers/TestBootstrapHelper.php';

beforeEach(function (): void {
    TestBootstrapHelper::ensureERPInstalled();

    config()->set('app.supported_locales', [
        'en' => ['label' => 'English', 'native' => 'English', 'flag' => 'en', 'rtl' => false],
        'ar' => ['label' => 'Arabic',  'native' => 'العربية',  'flag' => 'ar', 'rtl' => true],
    ]);

    config()->set('app.locale', 'en');
    config()->set('app.fallback_locale', 'en');

    Session::flush();
    Auth::logout();
    App::setLocale('en');
});

function runSetLocale(array $query = [], array $sessionData = []): string
{
    foreach ($sessionData as $k => $v) {
        Session::put($k, $v);
    }

    $request = Request::create('/admin', 'GET', $query);
    $request->setLaravelSession(app('session.store'));
    $request->setUserResolver(fn () => Auth::user());

    (new SetLocale)->handle($request, fn () => response('ok'));

    return App::getLocale();
}

it('falls back to config app.locale when no preference exists', function (): void {
    config()->set('app.locale', 'en');

    expect(runSetLocale())->toBe('en');
});

it('uses APP_LOCALE env value via config when set', function (): void {
    config()->set('app.locale', 'ar');

    expect(runSetLocale())->toBe('ar');
});

it('falls back to fallback_locale when primary is unsupported', function (): void {
    config()->set('app.locale', 'fr');
    config()->set('app.fallback_locale', 'ar');

    expect(runSetLocale())->toBe('ar');
});

it('falls back to first supported locale when both primary and fallback are unsupported', function (): void {
    config()->set('app.locale', 'fr');
    config()->set('app.fallback_locale', 'de');

    expect(runSetLocale())->toBe('en');
});

it('honors ?lang= query parameter for guests', function (): void {
    expect(runSetLocale(['lang' => 'ar']))->toBe('ar');
});

it('ignores unsupported ?lang= query parameter', function (): void {
    expect(runSetLocale(['lang' => 'fr']))->toBe('en');
});

it('stores guest locale in session when ?lang= is used', function (): void {
    runSetLocale(['lang' => 'ar']);

    expect(Session::get('locale'))->toBe('ar');
});

it('reads guest locale from session on subsequent requests', function (): void {
    expect(runSetLocale([], ['locale' => 'ar']))->toBe('ar');
});

it('ignores unsupported locale stored in session', function (): void {
    expect(runSetLocale([], ['locale' => 'fr']))->toBe('en');
});

it('prefers explicit session locale over authenticated user language preference', function (): void {
    $user = User::withoutEvents(fn () => User::factory()->create(['language' => 'ar']));
    Auth::login($user);

    expect(runSetLocale([], ['locale' => 'en']))->toBe('en');
});

it('uses authenticated user language preference when no session locale exists', function (): void {
    $user = User::withoutEvents(fn () => User::factory()->create(['language' => 'ar']));
    Auth::login($user);

    expect(runSetLocale())->toBe('ar');
});

it('keeps session locale across authenticated requests', function (): void {
    $user = User::withoutEvents(fn () => User::factory()->create(['language' => null]));
    Auth::login($user);

    expect(runSetLocale([], ['locale' => 'ar']))->toBe('ar')
        ->and(Session::get('locale'))->toBe('ar');
});

it('does not persist ?lang= into the user language column', function (): void {
    $user = User::withoutEvents(fn () => User::factory()->create(['language' => null]));
    Auth::login($user);

    runSetLocale(['lang' => 'ar']);

    expect($user->fresh()->language)->toBeNull();
});

it('gives authenticated users config fallback when their language is null', function (): void {
    config()->set('app.locale', 'ar');
    $user = User::withoutEvents(fn () => User::factory()->create(['language' => null]));
    Auth::login($user);

    expect(runSetLocale())->toBe('ar');
});

it('lets ?lang= override user preference and persists the choice in session', function (): void {
    $user = User::withoutEvents(fn () => User::factory()->create(['language' => 'ar']));
    Auth::login($user);

    expect(runSetLocale(['lang' => 'en']))->toBe('en')
        ->and(Session::get('locale'))->toBe('en')
        ->and($user->fresh()->language)->toBe('ar');
});
