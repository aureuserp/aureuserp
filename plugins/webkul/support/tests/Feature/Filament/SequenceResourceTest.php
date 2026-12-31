<?php

use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Facades\URL;
use Livewire\Livewire;
use Webkul\Support\Filament\Resources\SequenceResource\Pages\ManageSequences;
use Webkul\Support\Models\Sequence;

require_once __DIR__.'/../../Helpers/FilamentHelper.php';
require_once __DIR__.'/../../Helpers/TestBootstrapHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensureERPInstalled();

    SecurityHelper::disableUserEvents();

    URL::resolveMissingNamedRoutesUsing(fn () => '#');
});

afterEach(fn () => SecurityHelper::restoreUserEvents());

function newSequence(): Sequence
{
    return Sequence::create([
        'code'            => 'tst.'.uniqid(),
        'name'            => 'Test Sequence',
        'prefix'          => 'TST/',
        'padding'         => 5,
        'next_number'     => 1,
        'step'            => 1,
        'reset_frequency' => 'never',
    ]);
}

it('refuses the sequences page to a user without sequence permissions', function () {
    FilamentHelper::actingAs(['view_any_support_currency']);

    Livewire::test(ManageSequences::class)->assertForbidden();
});

it('refuses editing and deleting a sequence without update and delete permissions', function () {
    FilamentHelper::actingAs(['view_any_support_sequence', 'view_support_sequence']);

    $sequence = newSequence();

    Livewire::test(ManageSequences::class)
        ->assertSuccessful()
        ->assertActionHidden(TestAction::make('edit')->table($sequence))
        ->assertActionHidden(TestAction::make('delete')->table($sequence));
});

it('lets a user with update and delete permissions edit and delete a sequence', function () {
    FilamentHelper::actingAs(['view_any_support_sequence', 'view_support_sequence', 'update_support_sequence', 'delete_support_sequence']);

    $sequence = newSequence();

    Livewire::test(ManageSequences::class)
        ->assertActionVisible(TestAction::make('edit')->table($sequence))
        ->assertActionVisible(TestAction::make('delete')->table($sequence));
});

it('does not delete a sequence when the delete action is mounted directly without delete permission', function () {
    FilamentHelper::actingAs(['view_any_support_sequence', 'view_support_sequence', 'update_support_sequence']);

    $sequence = newSequence();

    Livewire::test(ManageSequences::class)
        ->call('mountAction', 'delete', [], ['table' => true, 'recordKey' => $sequence->getKey()])
        ->call('callMountedAction');

    expect(Sequence::find($sequence->id))->not->toBeNull();
});

it('hides bulk delete from a user without delete_any permission', function () {
    FilamentHelper::actingAs(['view_any_support_sequence', 'view_support_sequence', 'delete_support_sequence']);

    $sequence = newSequence();

    Livewire::test(ManageSequences::class)
        ->assertActionHidden(TestAction::make('delete')->table()->bulk());

    expect(Sequence::find($sequence->id))->not->toBeNull();
});

it('deletes a sequence for a user with delete permission', function () {
    FilamentHelper::actingAs(['view_any_support_sequence', 'view_support_sequence', 'delete_support_sequence']);

    $sequence = newSequence();

    Livewire::test(ManageSequences::class)
        ->callAction(TestAction::make('delete')->table($sequence))
        ->assertNotified();

    expect(Sequence::find($sequence->id))->toBeNull();
});
