<?php

use Illuminate\Support\Facades\Auth;
use Livewire\Livewire;
use Webkul\Maintenance\Enums\MaintenanceRepeatType;
use Webkul\Maintenance\Enums\MaintenanceRepeatUnit;
use Webkul\Maintenance\Enums\MaintenanceRequestType;
use Webkul\Maintenance\Filament\Clusters\Maintenance\Resources\MaintenanceRequestResource\Pages\EditMaintenanceRequest;
use Webkul\Maintenance\Models\MaintenanceRequest;
use Webkul\Maintenance\Models\Stage;
use Webkul\Maintenance\Models\Team;

require_once __DIR__.'/../../../../support/tests/Helpers/SecurityHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';

beforeEach(function (): void {
    TestBootstrapHelper::ensurePluginInstalled('maintenance');

    $user = SecurityHelper::authenticateWithPermissions(array_map(
        fn (string $ability): string => "{$ability}_maintenance_maintenance::request",
        ['view_any', 'view', 'create', 'update'],
    ));

    Auth::shouldUse('web');

    test()->actingAs($user, 'web');

    $this->openStage = Stage::factory()->create(['done' => false, 'sort' => -1]);
    $this->repairedStage = Stage::factory()->create(['done' => true, 'sort' => 90]);
    $this->scrapStage = Stage::factory()->create(['done' => true, 'sort' => 91]);
    $this->team = Team::factory()->create();
});

function closedDateRequest(array $attributes = []): MaintenanceRequest
{
    return MaintenanceRequest::factory()->create($attributes + [
        'stage_id'            => test()->openStage->id,
        'maintenance_team_id' => test()->team->id,
    ]);
}

it('sets the closed date when a request moves to a done stage and clears it when reopened', function (): void {
    $request = closedDateRequest();

    expect($request->closed_at)->toBeNull();

    $request->update(['stage_id' => $this->repairedStage->id]);

    expect($request->fresh()->closed_at->toDateString())->toBe(now()->toDateString());

    $request->update(['stage_id' => $this->openStage->id]);

    expect($request->fresh()->closed_at)->toBeNull();
});

it('restamps the closed date when a request moves between done stages only', function (): void {
    $request = closedDateRequest(['stage_id' => $this->repairedStage->id, 'closed_at' => now()->subDays(5)]);

    $request->update(['name' => 'Renamed request']);

    expect($request->fresh()->closed_at->toDateString())->toBe(now()->subDays(5)->toDateString());

    $request->update(['stage_id' => $this->scrapStage->id]);

    expect($request->fresh()->closed_at->toDateString())->toBe(now()->toDateString());
});

it('sets the closed date according to the stage a request is created in', function (): void {
    expect(closedDateRequest(['stage_id' => $this->repairedStage->id])->fresh()->closed_at->toDateString())
        ->toBe(now()->toDateString())
        ->and(closedDateRequest(['closed_at' => now()])->fresh()->closed_at)
        ->toBeNull();
});

it('leaves the next recurring request without a closed date', function (): void {
    $request = closedDateRequest([
        'maintenance_type'      => MaintenanceRequestType::PREVENTIVE,
        'recurring_maintenance' => true,
        'repeat_interval'       => 1,
        'repeat_unit'           => MaintenanceRepeatUnit::MONTH,
        'repeat_type'           => MaintenanceRepeatType::FOREVER,
    ]);

    $request->update(['stage_id' => $this->repairedStage->id]);

    $next = MaintenanceRequest::query()->where('name', $request->name)->whereKeyNot($request->id)->sole();

    expect($request->fresh()->closed_at)->not->toBeNull()
        ->and($next->closed_at)->toBeNull();
});

it('shows the closed date on the edit page after saving a done stage', function (): void {
    $request = closedDateRequest();

    Livewire::test(EditMaintenanceRequest::class, ['record' => $request->getKey()])
        ->assertFormFieldIsHidden('closed_at')
        ->fillForm(['stage_id' => $this->repairedStage->id])
        ->call('save')
        ->assertHasNoFormErrors()
        ->assertFormFieldIsVisible('closed_at')
        ->assertSet('data.closed_at', fn (mixed $state): bool => filled($state));
});
