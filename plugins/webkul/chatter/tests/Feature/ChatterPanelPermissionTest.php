<?php

use Livewire\Livewire;
use Webkul\Chatter\Livewire\ChatterPanel;
use Webkul\Chatter\Models\Message;
use Webkul\Partner\Filament\Resources\PartnerResource;
use Webkul\Partner\Models\Partner;
use Webkul\Security\Models\User;
use Webkul\Support\Models\ActivityType;

require_once __DIR__.'/../../../support/tests/Helpers/TestBootstrapHelper.php';
require_once __DIR__.'/../../../support/tests/Helpers/FilamentHelper.php';
require_once __DIR__.'/../../../support/tests/Helpers/SecurityHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensureERPInstalled();
    SecurityHelper::disableUserEvents();
});

afterEach(fn () => SecurityHelper::restoreUserEvents());

class ChatterPermissionOpenResource extends PartnerResource
{
    protected static bool $shouldSkipAuthorization = true;
}

function chatterPermissionPartner(): Partner
{
    return Partner::factory()->create();
}

function chatterPermissionActivity(Partner $partner, User $owner): Message
{
    return $partner->addMessage([
        'type'             => 'activity',
        'activity_type_id' => ActivityType::query()->value('id'),
        'summary'          => 'Owner activity',
        'date_deadline'    => now()->addDay()->toDateString(),
        'assigned_to'      => $owner->id,
        'causer_type'      => $owner->getMorphClass(),
        'causer_id'        => $owner->id,
    ]);
}

function chatterPermissionMessage(Partner $partner, User $owner, string $type): Message
{
    return $partner->addMessage([
        'type'        => $type,
        'body'        => 'Owner message',
        'causer_type' => $owner->getMorphClass(),
        'causer_id'   => $owner->id,
    ]);
}

function callChatterPanelAction(Partner $partner, string $action, int $id): void
{
    rescue(fn () => Livewire::test(ChatterPanel::class, [
        'record'        => $partner,
        'resourceClass' => PartnerResource::class,
        'activityPlans' => collect(),
    ])
        ->call('mountAction', $action, ['id' => $id])
        ->set('mountedActions.0.data.summary', 'Changed')
        ->call('callMountedAction'), report: false);
}

it('refuses a view-only user acting on an activity of another user', function (string $action) {
    $owner = User::factory()->create();
    $partner = chatterPermissionPartner();
    $activity = chatterPermissionActivity($partner, $owner);

    FilamentHelper::actingAs(['view_any_partner_partner', 'view_partner_partner']);

    callChatterPanelAction($partner, $action, $activity->id);

    expect(Message::query()->find($activity->id))->not->toBeNull()
        ->and(Message::query()->find($activity->id)->summary)->toBe('Owner activity');
})->with(['cancelActivity', 'editActivity']);

it('refuses a view-only user opening mark as done on an activity of another user', function () {
    $owner = User::factory()->create();
    $partner = chatterPermissionPartner();
    $activity = chatterPermissionActivity($partner, $owner);

    FilamentHelper::actingAs(['view_any_partner_partner', 'view_partner_partner']);

    $component = Livewire::test(ChatterPanel::class, [
        'record'        => $partner,
        'resourceClass' => PartnerResource::class,
        'activityPlans' => collect(),
    ]);

    rescue(fn () => $component->call('mountAction', 'markAsDone', ['id' => $activity->id]), report: false);

    expect($component->get('mountedActions'))->toBeEmpty();
});

it('lets a view-only user cancel an activity assigned to them', function () {
    $partner = chatterPermissionPartner();

    $user = FilamentHelper::actingAs(['view_any_partner_partner', 'view_partner_partner']);

    $activity = chatterPermissionActivity($partner, $user);

    callChatterPanelAction($partner, 'cancelActivity', $activity->id);

    expect(Message::query()->find($activity->id))->toBeNull();
});

it('refuses a view-only user deleting a note of another user', function () {
    $owner = User::factory()->create();
    $partner = chatterPermissionPartner();
    $note = chatterPermissionMessage($partner, $owner, 'note');

    FilamentHelper::actingAs(['view_any_partner_partner', 'view_partner_partner']);

    callChatterPanelAction($partner, 'deleteMessage', $note->id);

    expect(Message::query()->find($note->id))->not->toBeNull();
});

it('refuses deleting the automatic change log even for a user who can edit the record', function () {
    $owner = User::factory()->create();
    $partner = chatterPermissionPartner();
    $log = chatterPermissionMessage($partner, $owner, 'notification');

    FilamentHelper::actingAs(['view_any_partner_partner', 'view_partner_partner', 'update_partner_partner']);

    callChatterPanelAction($partner, 'deleteMessage', $log->id);

    expect(Message::query()->find($log->id))->not->toBeNull();
});

it('refuses changing the resource class the chatter permission check uses', function () {
    $owner = User::factory()->create();
    $partner = chatterPermissionPartner();
    $note = chatterPermissionMessage($partner, $owner, 'note');

    FilamentHelper::actingAs(['view_any_partner_partner', 'view_partner_partner']);

    rescue(fn () => Livewire::test(ChatterPanel::class, [
        'record'        => $partner,
        'resourceClass' => PartnerResource::class,
        'activityPlans' => collect(),
    ])
        ->set('resourceClass', ChatterPermissionOpenResource::class)
        ->call('mountAction', 'deleteMessage', ['id' => $note->id])
        ->call('callMountedAction'), report: false);

    expect(Message::query()->find($note->id))->not->toBeNull();
});

it('refuses a view-only user pinning a message of another user', function () {
    $owner = User::factory()->create();
    $partner = chatterPermissionPartner();
    $note = chatterPermissionMessage($partner, $owner, 'note');

    FilamentHelper::actingAs(['view_any_partner_partner', 'view_partner_partner']);

    Livewire::test(ChatterPanel::class, [
        'record'        => $partner,
        'resourceClass' => PartnerResource::class,
        'activityPlans' => collect(),
    ])->call('pinMessage', $note->id);

    expect(Message::query()->find($note->id)->pinned_at)->toBeNull();
});

it('lets a user who can edit the record pin a message of another user', function () {
    $owner = User::factory()->create();
    $partner = chatterPermissionPartner();
    $note = chatterPermissionMessage($partner, $owner, 'note');

    FilamentHelper::actingAs(['view_any_partner_partner', 'view_partner_partner', 'update_partner_partner']);

    Livewire::test(ChatterPanel::class, [
        'record'        => $partner,
        'resourceClass' => PartnerResource::class,
        'activityPlans' => collect(),
    ])->call('pinMessage', $note->id);

    expect(Message::query()->find($note->id)->pinned_at)->not->toBeNull();
});

it('refuses a view-only user removing another follower but lets them unfollow', function () {
    $partner = chatterPermissionPartner();
    $other = Partner::factory()->create();

    $user = FilamentHelper::actingAs(['view_any_partner_partner', 'view_partner_partner']);
    $self = Partner::factory()->create();
    $user->forceFill(['partner_id' => $self->id])->saveQuietly();

    $partner->addFollower($other);
    $partner->addFollower($self);

    Livewire::test(ChatterPanel::class, [
        'record'        => $partner,
        'resourceClass' => PartnerResource::class,
        'activityPlans' => collect(),
    ])
        ->call('removeFollower', $other->id)
        ->call('removeFollower', $self->id);

    $followerIds = $partner->followers()->pluck('partner_id')->all();

    expect($followerIds)->toContain($other->id)
        ->not->toContain($self->id);
});

it('refuses a view-only user marking another user activity as done through the inner done step', function (string $step) {
    $owner = User::factory()->create();
    $partner = chatterPermissionPartner();
    $activity = chatterPermissionActivity($partner, $owner);

    FilamentHelper::actingAs(['view_any_partner_partner', 'view_partner_partner']);

    rescue(fn () => Livewire::test(ChatterPanel::class, [
        'record'        => $partner,
        'resourceClass' => PartnerResource::class,
        'activityPlans' => collect(),
    ])
        ->set('mountedActions', [
            ['name' => 'markAsDone', 'arguments' => ['id' => $activity->id], 'context' => [], 'data' => []],
            ['name' => $step, 'arguments' => [], 'context' => [], 'data' => []],
        ])
        ->call('callMountedAction'), report: false);

    expect(Message::query()->find($activity->id))->not->toBeNull();
})->with(['done', 'doneAndScheduleNext']);
