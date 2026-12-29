<?php

use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Contact\Filament\Resources\PartnerResource\Pages\ViewPartner;
use Webkul\Partner\Models\Partner;
use Webkul\Website\Filament\Admin\Actions\Portal\ChangePortalPasswordAction;
use Webkul\Website\Filament\Admin\Actions\Portal\GrantPortalAccessAction;

require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/FilamentHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('website');
    TestBootstrapHelper::ensurePluginInstalled('contacts');

    Mail::fake();

    URL::resolveMissingNamedRoutesUsing(fn () => '#');
});

function portalViewOnlyPermissions(): array
{
    return ['view_any_contact_partner', 'view_contact_partner'];
}

it('hides and refuses granting portal access for a user who may only view contacts', function () {
    FilamentHelper::actingAs(portalViewOnlyPermissions());

    $partner = Partner::factory()->create(['email' => 'portal-grant@example.com', 'password' => null]);

    Livewire::test(ViewPartner::class, ['record' => $partner->getKey()])
        ->assertActionHidden(TestAction::make(GrantPortalAccessAction::getDefaultName()))
        ->call('mountAction', GrantPortalAccessAction::getDefaultName())
        ->call('callMountedAction');

    expect($partner->refresh()->password)->toBeNull();
});

it('hides and refuses changing the portal password for a user who may only view contacts', function () {
    FilamentHelper::actingAs(portalViewOnlyPermissions());

    $partner = Partner::factory()->create(['email' => 'portal-change@example.com']);
    $partner->forceFill(['password' => Hash::make('original-password')])->save();

    Livewire::test(ViewPartner::class, ['record' => $partner->getKey()])
        ->assertActionHidden(TestAction::make(ChangePortalPasswordAction::getDefaultName()))
        ->call('mountAction', ChangePortalPasswordAction::getDefaultName())
        ->set('mountedActions.0.data.password', 'chosen-by-viewer')
        ->set('mountedActions.0.data.passwordConfirmation', 'chosen-by-viewer')
        ->call('callMountedAction');

    expect(Hash::check('original-password', $partner->refresh()->password))->toBeTrue();
});

it('shows portal access actions to a user who may update contacts', function () {
    FilamentHelper::actingAs([...portalViewOnlyPermissions(), 'update_contact_partner']);

    $partner = Partner::factory()->create(['email' => 'portal-editor@example.com', 'password' => null]);

    Livewire::test(ViewPartner::class, ['record' => $partner->getKey()])
        ->assertActionVisible(TestAction::make(GrantPortalAccessAction::getDefaultName()));
});
