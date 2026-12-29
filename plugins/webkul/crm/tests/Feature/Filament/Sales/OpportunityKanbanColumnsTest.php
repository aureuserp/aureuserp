<?php

use Illuminate\Support\Js;
use Livewire\Livewire;
use Webkul\Crm\Filament\Clusters\Sales\Resources\OpportunityResource\Pages\ListOpportunities;
use Webkul\Crm\Models\Stage;

require_once __DIR__.'/../../../Helpers/CRMHelper.php';

beforeEach(fn () => CRMHelper::bootstrap());

/**
 * Signs in a user who can use the pipeline board and has the given stage abilities.
 *
 * @param  array<int, string>  $stageAffixes
 */
function actingAsStageColumnManager(array $stageAffixes = CRMHelper::ALL_AFFIXES): void
{
    CRMHelper::actingAs([
        ...CRMHelper::permissionsFor(['opportunity']),
        ...CRMHelper::permissionsFor(['stage'], $stageAffixes),
    ]);
}

it('adds a stage from the board just before the won stage(s)', function (): void {
    actingAsStageColumnManager();

    CRMHelper::wonStage();

    Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->call('addKanbanColumn', '  Negotiation (board test)  ')
        ->assertNotified(__('crm::filament/kanban.add-column.created', ['name' => 'Negotiation (board test)']));

    $stage = Stage::query()->where('name', 'Negotiation (board test)')->firstOrFail();

    $stages = Stage::query()->orderBy('sort')->get();

    expect($stage->is_won)->toBeFalse()
        ->and($stages->where('is_won', true)->min('sort'))->toBeGreaterThan($stage->sort)
        ->and($stages->where('is_won', false)->max('sort'))->toEqual($stage->sort)
        ->and($stages->last()->is_won)->toBeTrue();
});

it('adds a stage from the add stage modal', function (): void {
    actingAsStageColumnManager();

    CRMHelper::wonStage();

    Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->callAction('addKanbanColumn', data: ['name' => 'Modal stage'])
        ->assertHasNoActionErrors()
        ->assertNotified(__('crm::filament/kanban.add-column.created', ['name' => 'Modal stage']));

    $stage = Stage::query()->where('name', 'Modal stage')->firstOrFail();

    expect($stage->is_won)->toBeFalse()
        ->and(Stage::query()->where('is_won', true)->min('sort'))->toBeGreaterThan($stage->sort);
});

it('adds a won stage from the modal at the end of the board', function (): void {
    actingAsStageColumnManager();

    CRMHelper::wonStage();

    Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->callAction('addKanbanColumn', data: ['name' => 'Modal won stage', 'is_won' => true])
        ->assertHasNoActionErrors();

    $stage = Stage::query()->where('name', 'Modal won stage')->firstOrFail();

    expect($stage->is_won)->toBeTrue()
        ->and(Stage::query()->orderBy('sort')->get()->last()->is($stage))->toBeTrue();
});

it('keeps the add stage modal open on a duplicate name', function (): void {
    actingAsStageColumnManager();

    Stage::factory()->create(['name' => 'Modal duplicate stage']);

    Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->callAction('addKanbanColumn', data: ['name' => 'Modal duplicate stage'])
        ->assertNotified(__('crm::filament/kanban.add-column.exists', ['name' => 'Modal duplicate stage']))
        ->assertActionMounted('addKanbanColumn');

    expect(Stage::query()->where('name', 'Modal duplicate stage')->count())->toBe(1);
});

it('hides the add stage modal without the create stage permission', function (): void {
    actingAsStageColumnManager(['view_any', 'view']);

    Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->assertActionHidden('addKanbanColumn');
});

it('shows the new stage as a board column right away', function (): void {
    actingAsStageColumnManager();

    $component = Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->call('addKanbanColumn', 'Fresh column stage');

    $stage = Stage::query()->where('name', 'Fresh column stage')->firstOrFail();

    expect(collect($component->instance()->getKanbanColumns())->pluck('value')->all())
        ->toContain((string) $stage->id);
});

it('rejects an invalid stage name from the board', function (string $name): void {
    actingAsStageColumnManager();

    $countBefore = Stage::query()->count();

    Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->call('addKanbanColumn', $name)
        ->assertNotified();

    expect(Stage::query()->count())->toBe($countBefore);
})->with([
    'blank'        => ['   '],
    'empty'        => [''],
    'too long'     => [str_repeat('a', 256)],
]);

it('rejects a duplicate stage name from the board', function (): void {
    actingAsStageColumnManager();

    Stage::factory()->create(['name' => 'Duplicate board stage']);

    Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->call('addKanbanColumn', 'Duplicate board stage')
        ->assertNotified(__('crm::filament/kanban.add-column.exists', ['name' => 'Duplicate board stage']));

    expect(Stage::query()->where('name', 'Duplicate board stage')->count())->toBe(1);
});

it('forbids adding a stage without the create stage permission', function (): void {
    actingAsStageColumnManager(['view_any', 'view', 'update', 'delete']);

    $component = Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class);

    expect($component->instance()->canAddKanbanColumn())->toBeFalse();

    $component->call('addKanbanColumn', 'Not allowed stage')->assertForbidden();

    expect(Stage::query()->where('name', 'Not allowed stage')->exists())->toBeFalse();
});

it('edits a stage from the board', function (): void {
    actingAsStageColumnManager();

    $stage = Stage::factory()->create(['name' => 'Editable board stage']);

    Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->callAction('editKanbanColumn', data: [
            'name'         => '  Renamed board stage  ',
            'is_won'       => true,
            'requirements' => 'Signed contract',
        ], arguments: ['column' => (string) $stage->id])
        ->assertHasNoActionErrors()
        ->assertNotified(__('crm::filament/kanban.column-actions.saved', ['name' => 'Renamed board stage']));

    $stage->refresh();

    expect($stage->name)->toBe('Renamed board stage')
        ->and($stage->is_won)->toBeTrue()
        ->and($stage->requirements)->toBe('Signed contract');
});

it('pre-fills the edit form with the stage', function (): void {
    actingAsStageColumnManager();

    $stage = Stage::factory()->create(['name' => 'Prefilled board stage', 'requirements' => 'Budget known']);

    Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->mountAction('editKanbanColumn', ['column' => (string) $stage->id])
        ->assertActionDataSet([
            'name'         => 'Prefilled board stage',
            'requirements' => 'Budget known',
        ]);
});

it('rejects renaming a stage to a name that already exists', function (): void {
    actingAsStageColumnManager();

    Stage::factory()->create(['name' => 'Existing board stage']);

    $stage = Stage::factory()->create(['name' => 'Stage to rename']);

    Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->callAction('editKanbanColumn', data: ['name' => 'Existing board stage'], arguments: ['column' => (string) $stage->id])
        ->assertNotified(__('crm::filament/kanban.add-column.exists', ['name' => 'Existing board stage']));

    expect($stage->refresh()->name)->toBe('Stage to rename')
        ->and(Stage::query()->where('name', 'Existing board stage')->count())->toBe(1);
});

it('keeps the name when saving a stage under its own name', function (): void {
    actingAsStageColumnManager();

    $stage = Stage::factory()->create(['name' => 'Unchanged board stage']);

    Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->callAction('editKanbanColumn', data: ['name' => 'Unchanged board stage', 'requirements' => 'New note'], arguments: ['column' => (string) $stage->id])
        ->assertHasNoActionErrors();

    expect($stage->refresh()->requirements)->toBe('New note');
});

it('forbids editing a stage from the board without the update permission', function (): void {
    actingAsStageColumnManager(['view_any', 'view', 'create', 'delete']);

    $stage = Stage::factory()->create(['name' => 'Locked board stage']);

    Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->callAction('editKanbanColumn', data: ['name' => 'Hacked name'], arguments: ['column' => (string) $stage->id])
        ->assertForbidden();

    expect($stage->refresh()->name)->toBe('Locked board stage');
});

it('deletes an empty stage from the board', function (): void {
    actingAsStageColumnManager();

    $stage = Stage::factory()->create(['name' => 'Empty board stage']);

    Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->mountAction('deleteKanbanColumn', arguments: ['column' => (string) $stage->id])
        ->assertActionMounted('deleteKanbanColumn')
        ->callMountedAction()
        ->assertNotified(__('crm::filament/kanban.column-actions.deleted', ['name' => 'Empty board stage']));

    expect(Stage::query()->whereKey($stage->id)->exists())->toBeFalse();
});

it('refuses to delete a stage that still holds records', function (string $holder): void {
    actingAsStageColumnManager();

    $stage = Stage::factory()->create(['name' => 'Busy board stage']);

    match ($holder) {
        'opportunity'      => CRMHelper::opportunity(['stage_id' => $stage->id]),
        'lead'             => CRMHelper::lead(['stage_id' => $stage->id]),
        'lost opportunity' => CRMHelper::opportunity(['stage_id' => $stage->id])->markAsLost(null),
        'lost lead'        => CRMHelper::lead(['stage_id' => $stage->id])->markAsLost(null),
    };

    $component = Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->mountAction('deleteKanbanColumn', arguments: ['column' => (string) $stage->id])
        ->assertActionNotMounted('deleteKanbanColumn')
        ->assertNotified(__('crm::filament/kanban.column-actions.in-use.title', ['name' => 'Busy board stage']));

    expect($component->effects)->not->toHaveKey('html')
        ->and(Stage::query()->whereKey($stage->id)->exists())->toBeTrue();
})->with(['opportunity', 'lead', 'lost opportunity', 'lost lead']);

it('renders the in-use warning on the board so deleting a stage with cards needs no request', function (): void {
    actingAsStageColumnManager();

    $stage = Stage::factory()->create(['name' => 'Busy board stage']);

    Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->assertSeeHtml('new FilamentNotification()')
        ->assertSeeHtml(e(Js::from(__('crm::filament/kanban.column-actions.in-use.title', ['name' => 'Busy board stage']))))
        ->assertSeeHtml('$wire.mountAction(\'deleteKanbanColumn\', { column: '.e(Js::from((string) $stage->id)).' })');
});

it('forbids deleting a stage from the board without the delete permission', function (): void {
    actingAsStageColumnManager(['view_any', 'view', 'create', 'update']);

    $stage = Stage::factory()->create(['name' => 'Undeletable board stage']);

    Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)
        ->callAction('deleteKanbanColumn', arguments: ['column' => (string) $stage->id])
        ->assertForbidden();

    expect(Stage::query()->whereKey($stage->id)->exists())->toBeTrue();
});

it('shows the column settings according to the stage permissions', function (array $affixes, bool $canEdit, bool $canDelete): void {
    actingAsStageColumnManager($affixes);

    $stage = Stage::factory()->create(['name' => 'Permission board stage']);

    $page = Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class)->instance();

    expect($page->canEditKanbanColumn((string) $stage->id))->toBe($canEdit)
        ->and($page->canDeleteKanbanColumn((string) $stage->id))->toBe($canDelete);
})->with([
    'update and delete' => [['view_any', 'update', 'delete'], true, true],
    'update only'       => [['view_any', 'update'], true, false],
    'delete only'       => [['view_any', 'delete'], false, true],
    'neither'           => [['view_any', 'view', 'create'], false, false],
]);

it('rejects column values that are not stage ids', function (string $value): void {
    actingAsStageColumnManager();

    $component = Livewire::withQueryParams(['activeTableView' => 'default'])->test(ListOpportunities::class);

    expect($component->instance()->canEditKanbanColumn($value))->toBeFalse()
        ->and($component->instance()->canDeleteKanbanColumn($value))->toBeFalse();

    $component
        ->callAction('deleteKanbanColumn', arguments: ['column' => $value])
        ->assertForbidden();
})->with([
    'text'           => ['abc'],
    'negative'       => ['-1'],
    'decimal'        => ['1.5'],
    'sql'            => ['1 OR 1=1'],
    'empty'          => [''],
    'unknown number' => ['999999999'],
]);
