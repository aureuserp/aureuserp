<?php

use Illuminate\Support\Facades\Auth;
use Livewire\Exceptions\MethodNotFoundException;
use Livewire\Livewire;
use Webkul\Maintenance\Filament\Widgets\MaintenanceCalendarWidget;
use Webkul\Maintenance\Models\MaintenanceRequest;
use Webkul\Maintenance\Models\Stage;
use Webkul\Maintenance\Models\Team;

require_once __DIR__.'/../../../../support/tests/Helpers/SecurityHelper.php';
require_once __DIR__.'/../../../../support/tests/Helpers/TestBootstrapHelper.php';

beforeEach(function () {
    TestBootstrapHelper::ensurePluginInstalled('maintenance');
});

function actingAsMaintenanceCalendarUser(array $abilities = []): void
{
    SecurityHelper::authenticateWithPermissions(array_map(
        fn (string $ability): string => "{$ability}_maintenance_maintenance::request",
        ['view_any', 'view', ...$abilities],
    ));

    Auth::shouldUse('web');

    Stage::query()->exists() || Stage::query()->create(['name' => 'New Request', 'sort' => 1]);

    Team::query()->where('company_id', current_company_id())->exists()
        || Team::query()->create(['name' => 'Internal Maintenance', 'company_id' => current_company_id()]);
}

function maintenanceCalendarEditAction(): bool
{
    $widget = new MaintenanceCalendarWidget;

    $widget->record = new MaintenanceRequest;

    return $widget->modalActions()[0]->isVisible();
}

it('does not let a view-only user create a request from the calendar', function () {
    actingAsMaintenanceCalendarUser();

    Livewire::test(MaintenanceCalendarWidget::class)
        ->assertActionHidden('create')
        ->call('onDateSelect', '2026-12-17', null, true, null, null)
        ->assertActionNotMounted();

    expect((new MaintenanceCalendarWidget)->config()['selectable'])->toBeFalse();
});

it('refuses a direct create call from a view-only user', function () {
    actingAsMaintenanceCalendarUser();

    $count = MaintenanceRequest::query()->count();

    expect(fn () => Livewire::test(MaintenanceCalendarWidget::class)
        ->call('createMaintenanceRequest', ['name' => 'Viewer request']))
        ->toThrow(MethodNotFoundException::class);

    expect(MaintenanceRequest::query()->count())->toBe($count);
});

it('hides the edit action from a view-only user', function () {
    actingAsMaintenanceCalendarUser();

    expect(maintenanceCalendarEditAction())->toBeFalse();
});

it('lets a permitted user create and edit requests from the calendar', function () {
    actingAsMaintenanceCalendarUser(['create', 'update']);

    Livewire::test(MaintenanceCalendarWidget::class)
        ->assertActionVisible('create')
        ->call('onDateSelect', '2026-12-17', null, true, null, null)
        ->assertActionMounted('create')
        ->setActionData(['name' => 'Permitted request'])
        ->callMountedAction()
        ->assertHasNoActionErrors();

    expect(MaintenanceRequest::query()->where('name', 'Permitted request')->exists())->toBeTrue()
        ->and((new MaintenanceCalendarWidget)->config()['selectable'])->toBeTrue()
        ->and(maintenanceCalendarEditAction())->toBeTrue();
});
