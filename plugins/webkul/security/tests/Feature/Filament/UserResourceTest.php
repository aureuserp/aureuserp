<?php

use Illuminate\Support\Facades\URL;
use Livewire\Features\SupportLockedProperties\CannotUpdateLockedPropertyException;
use Livewire\Livewire;
use Webkul\Security\Livewire\AcceptInvitation;
use Webkul\Security\Models\Invitation;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensureERPInstalled();

    URL::resolveMissingNamedRoutesUsing(fn () => '#');
});

it('locks the invitation selected by the signed link', function (): void {
    FilamentHelper::bootAdminPanel();
    $invitation = Invitation::query()->create(['email' => fake()->safeEmail()]);

    $page = Livewire::test(AcceptInvitation::class, ['invitation' => $invitation->id]);

    expect(fn () => $page->set('invitation', 0))->toThrow(CannotUpdateLockedPropertyException::class);
});

it('rejects an open form once its invitation is gone', function (): void {
    FilamentHelper::bootAdminPanel();
    $invitation = Invitation::query()->create(['email' => fake()->safeEmail()]);
    $page = Livewire::test(AcceptInvitation::class, ['invitation' => $invitation->id]);

    $invitation->delete();

    $page->call('create')->assertNotFound();
});
