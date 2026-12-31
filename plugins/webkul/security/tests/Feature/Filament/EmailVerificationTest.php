<?php

use Filament\Facades\Filament;
use Illuminate\Support\Facades\URL;
use Webkul\Security\Models\User;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensureERPInstalled();

    URL::resolveMissingNamedRoutesUsing(fn () => '#');

    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

function makeEmailVerificationUser(bool $verified): User
{
    return User::withoutEvents(fn (): User => User::factory()->create([
        'is_active'         => true,
        'email_verified_at' => $verified ? now() : null,
    ]));
}

it('shows the email verification page to an unverified user', function () {
    $user = makeEmailVerificationUser(verified: false);

    $this->actingAs($user)
        ->get('/admin/email-verification/prompt')
        ->assertOk()
        ->assertSee($user->email);
});

it('redirects a verified user from the email verification page to the dashboard', function () {
    $this->actingAs(makeEmailVerificationUser(verified: true))
        ->get('/admin/email-verification/prompt')
        ->assertRedirect(Filament::getUrl());
});

it('does not lock an unverified user out of the admin panel', function () {
    $this->actingAs(makeEmailVerificationUser(verified: false))
        ->get('/admin/profile')
        ->assertOk();
});
