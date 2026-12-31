<?php

use Webkul\Security\Bouncer;
use Webkul\Security\Enums\PermissionType;
use Webkul\Security\Models\Team;
use Webkul\Security\Models\User;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensureERPInstalled();

    Bouncer::flushState();
});

afterEach(fn () => Bouncer::flushState());

function makeGroupAccessUser(): User
{
    return User::withoutEvents(fn (): User => User::factory()->create([
        'resource_permission' => PermissionType::GROUP,
    ]));
}

it('limits a group access user in no team to their own records', function () {
    $user = makeGroupAccessUser();

    $this->actingAs($user);

    expect(bouncer()->getAuthorizedUserIds())->toBe([$user->id]);
});

it('limits a group access user in a team to the members of that team', function () {
    $user = makeGroupAccessUser();
    $teammate = makeGroupAccessUser();
    makeGroupAccessUser();

    $team = Team::create(['name' => 'Group Access Team']);
    $team->users()->attach([$user->id, $teammate->id]);

    $this->actingAs($user);

    expect(bouncer()->getAuthorizedUserIds())->toEqualCanonicalizing([$user->id, $teammate->id]);
});
