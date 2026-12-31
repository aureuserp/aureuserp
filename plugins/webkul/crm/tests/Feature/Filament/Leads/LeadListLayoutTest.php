<?php

use Filament\Tables\Columns\TextColumn;
use Livewire\Livewire;
use Webkul\Crm\Enums\ViewLayout;
use Webkul\Crm\Filament\Clusters\Leads\Resources\LeadResource;
use Webkul\Crm\Filament\Clusters\Leads\Resources\LeadResource\Pages\ListLeads;
use Webkul\Crm\Filament\Support\LeadTableFilters;
use Webkul\Sale\Models\Team;
use Webkul\Support\Models\UTMMedium;

require_once __DIR__.'/../../../Helpers/CRMHelper.php';

beforeEach(fn () => CRMHelper::bootstrap());

it('opens the leads list as the index page without a kanban board', function (): void {
    expect(LeadResource::getPages()['index']->getPage())->toBe(ListLeads::class)
        ->and(LeadResource::getPages())->not->toHaveKey('list');
});

it('forbids the leads list without the lead permission', function (): void {
    CRMHelper::actingAs([]);

    Livewire::test(ListLeads::class)->assertForbidden();
});

it('shows lead, email, city, country, salesperson and sales team in the list', function (): void {
    CRMHelper::actingAsCRMUser(['lead']);

    $lead = CRMHelper::lead(['name' => 'List layout lead', 'city' => 'Pune']);

    $component = Livewire::test(ListLeads::class)
        ->assertCanSeeTableRecords([$lead])
        ->assertTableColumnVisible('name')
        ->assertTableColumnVisible('email')
        ->assertTableColumnVisible('city')
        ->assertTableColumnVisible('country.name')
        ->assertTableColumnVisible('user.name')
        ->assertTableColumnVisible('team.name')
        ->assertTableColumnExists('contact_name', fn (TextColumn $column): bool => $column->isToggledHidden());

    expect($component->instance()->getViewLayout())->toBe(ViewLayout::LIST);
});

it('offers the medium in the column manager, hidden until toggled on', function (): void {
    CRMHelper::actingAsCRMUser(['lead']);

    $lead = CRMHelper::lead(['utm_medium_id' => UTMMedium::query()->firstOrCreate(['name' => 'Website'])->getKey()]);

    Livewire::test(ListLeads::class)
        ->assertTableColumnExists('medium.name', fn (TextColumn $column): bool => $column->isToggledHidden())
        ->toggleAllTableColumns()
        ->assertTableColumnExists('medium.name', fn (TextColumn $column): bool => ! $column->isToggledHidden())
        ->assertTableColumnStateSet('medium.name', 'Website', $lead);
});

it('opens the kanban grouped by sales team and asks for a group by once it is cleared', function (): void {
    CRMHelper::actingAsCRMUser(['lead']);

    $component = Livewire::withQueryParams(['layout' => 'kanban'])
        ->test(ListLeads::class)
        ->assertSet('tableGrouping', 'team.name:asc')
        ->assertDontSee(__('crm::filament/kanban.choose-group.heading'));

    expect($component->instance()->getBoardGroup())->toBe(ListLeads::BOARD_GROUPS['team.name']);

    $component->call('loadView', 'all')->assertSet('tableGrouping', 'team.name:asc');

    $component->set('tableGrouping', null)
        ->assertSee(__('crm::filament/kanban.choose-group.heading'));

    expect($component->instance()->needsBoardGroup())->toBeTrue()
        ->and($component->instance()->getTableRecords())->toBeEmpty();
});

it('falls back to the list for an unknown or removed layout', function (string $layout): void {
    CRMHelper::actingAsCRMUser(['lead']);

    expect(Livewire::withQueryParams(['layout' => $layout])->test(ListLeads::class)->instance()->getViewLayout())->toBe(ViewLayout::LIST);
})->with(['grid', 'nope']);

it('switches list, kanban and graph from the toolbar icons without reloading the page', function (): void {
    CRMHelper::actingAsCRMUser(['lead']);

    $lead = CRMHelper::lead(['name' => 'Switcher lead']);

    $component = Livewire::test(ListLeads::class)
        ->assertSeeHtml('crm-layout-switcher')
        ->assertSeeHtml('aria-label="'.ViewLayout::KANBAN->getLabel().'"')
        ->assertSet('tableGrouping', null)
        ->call('switchViewLayout', 'kanban')
        ->assertSet('viewLayout', 'kanban')
        ->assertSet('tableGrouping', 'team.name:asc');

    expect($component->instance()->getViewLayouts())->toBe([ViewLayout::LIST, ViewLayout::KANBAN, ViewLayout::GRAPH])
        ->and($component->instance()->getTableRecords())->toBeEmpty()
        ->and(method_exists($component->instance(), 'getRecordNavigationTabs'))->toBeFalse();

    $component->call('switchViewLayout', 'graph')
        ->assertSet('viewLayout', 'graph')
        ->assertSee(__('crm::filament/clusters/leads/resources/lead/pages/list-leads.graph.heading.team'));

    $component->call('switchViewLayout', 'list')
        ->assertSet('viewLayout', 'list')
        ->assertCanSeeTableRecords([$lead]);

    $component->call('switchViewLayout', 'grid')
        ->assertSet('viewLayout', 'list');
});

it('heads the graph by its group like the dashboard charts', function (): void {
    CRMHelper::actingAsCRMUser(['lead']);

    $component = Livewire::withQueryParams(['layout' => 'graph'])->test(ListLeads::class);

    expect($component->instance()->getRecordsGraphHeading())->toBe('Leads by Month');

    $component->assertSee('Leads by Month')
        ->set('tableGrouping', 'user.name');

    expect($component->instance()->getRecordsGraphHeading())->toBe('Leads by Salesperson');
});

it('shows every month between the first and last lead with short month names', function (): void {
    CRMHelper::actingAsCRMUser(['lead']);

    CRMHelper::lead(['created_at' => '2019-01-15 10:00:00']);
    CRMHelper::lead(['created_at' => '2019-03-02 10:00:00']);

    $chart = Livewire::withQueryParams(['layout' => 'graph'])->test(ListLeads::class)->instance()->getRecordsGraph()['data'];
    $counts = array_combine($chart['labels'], $chart['datasets'][0]['data']);

    expect($chart['labels'])->toContain('Jan 2019', 'Feb 2019', 'Mar 2019')
        ->and($counts['Feb 2019'])->toBe(0)
        ->and($counts['Jan 2019'])->toBeGreaterThanOrEqual(1);
});

it('counts the leads per group in the graph layout', function (): void {
    $user = CRMHelper::actingAsCRMUser(['lead']);

    CRMHelper::lead(['name' => 'Graph lead mine', 'user_id' => $user->id]);
    $unassigned = CRMHelper::lead(['name' => 'Graph lead unassigned']);
    $unassigned->forceFill(['user_id' => null])->saveQuietly();

    $component = Livewire::withQueryParams(['layout' => 'graph', 'activeTableView' => 'all'])
        ->test(ListLeads::class)
        ->set('tableGrouping', 'user.name');

    $chart = $component->instance()->getRecordsGraph()['data'];
    $counts = array_combine($chart['labels'], $chart['datasets'][0]['data']);

    expect($counts[$user->name] ?? 0)->toBeGreaterThanOrEqual(1)
        ->and($counts[__('crm::filament/clusters/reporting/report.none')] ?? 0)->toBeGreaterThanOrEqual(1)
        ->and($component->instance()->getKanbanColumns())->toBe([]);
});

it('shows the leads as a board with one column per group on the kanban', function (): void {
    $user = CRMHelper::actingAsCRMUser(['lead']);

    $mine = CRMHelper::lead(['name' => 'Grouped lead mine', 'user_id' => $user->id]);
    $unassigned = CRMHelper::lead(['name' => 'Grouped lead unassigned']);
    $unassigned->forceFill(['user_id' => null])->saveQuietly();

    expect(Livewire::test(ListLeads::class)->set('tableGrouping', 'user.name')->instance()->getKanbanColumns())->toBe([]);

    $component = Livewire::withQueryParams(['layout' => 'kanban', 'activeTableView' => 'all'])->test(ListLeads::class)->set('tableGrouping', 'user.name');

    $columns = collect($component->instance()->getKanbanColumns())->keyBy('value');

    expect($columns->get('none')?->records->modelKeys())->toContain($unassigned->id)
        ->and($columns->get((string) $user->id)?->records->modelKeys())->toContain($mine->id);

    $component->call('moveRecord', (string) $unassigned->id, (string) $user->id, []);

    expect($unassigned->fresh()->user_id)->toBe($user->id);
});

it('limits the cards in each lead kanban column and loads more on request', function (): void {
    $user = CRMHelper::actingAsCRMUser(['lead']);

    $total = ListLeads::KANBAN_RECORDS_PER_COLUMN + 5;

    $recordIds = collect(range(1, $total))
        ->map(fn () => CRMHelper::lead(['user_id' => $user->id, 'name' => 'Same lead name'])->id)
        ->reverse()
        ->values()
        ->all();

    $component = Livewire::withQueryParams(['layout' => 'kanban', 'activeTableView' => 'all'])->test(ListLeads::class)->set('tableGrouping', 'user.name');

    $column = collect($component->instance()->getKanbanColumns())->firstWhere('value', (string) $user->id);

    $firstPageIds = $column->records->modelKeys();

    expect($column->count)->toBe($total)
        ->and($column->records)->toHaveCount(ListLeads::KANBAN_RECORDS_PER_COLUMN);

    $component->assertSee('Load more (5 remaining)')
        ->call('loadMoreKanbanRecords', (string) $user->id)
        ->assertOk();

    $partials = $component->effects['partials'] ?? [];
    $partialKey = 'kanban-column-'.$user->id;

    expect($component->effects)->not->toHaveKey('html')
        ->and(array_keys($partials))->toBe([$partialKey])
        ->and($partials[$partialKey])->toContain('data-kanban-count="'.$total.'"')
        ->not->toContain('Load more (5 remaining)');

    $column = collect($component->instance()->getKanbanColumns())->firstWhere('value', (string) $user->id);

    expect($column->records->modelKeys())->toBe($recordIds)
        ->and(array_slice($column->records->modelKeys(), 0, ListLeads::KANBAN_RECORDS_PER_COLUMN))->toBe($firstPageIds);
});

it('keeps the list when no group is chosen', function (): void {
    CRMHelper::actingAsCRMUser(['lead']);

    $lead = CRMHelper::lead(['name' => 'Plain list lead']);

    Livewire::test(ListLeads::class)->assertCanSeeTableRecords([$lead]);
});

it('opens on My Leads and shows unassigned leads on the Unassigned and All views', function (): void {
    CRMHelper::actingAsCRMUser(['lead']);

    $unassigned = CRMHelper::lead(['name' => 'Unassigned website lead']);
    $unassigned->forceFill(['user_id' => null])->saveQuietly();

    Livewire::test(ListLeads::class)
        ->assertSet('activeTableView', 'my_leads')
        ->assertCanNotSeeTableRecords([$unassigned])
        ->call('loadView', 'unassigned')
        ->assertCanSeeTableRecords([$unassigned])
        ->call('loadView', 'all')
        ->assertCanSeeTableRecords([$unassigned]);
});

it('opens the All Leads view with the team as a table filter for a sales team link', function (): void {
    CRMHelper::actingAsCRMUser(['lead']);

    $team = Team::factory()->create(['company_id' => CRMHelper::companyId()]);

    $component = Livewire::withQueryParams(['activeTableView' => 'all', 'filters' => ['queryBuilder' => ['rules' => ['team' => LeadTableFilters::teamRule($team->id)]]]])
        ->test(ListLeads::class)
        ->assertSet('activeTableView', 'all');

    expect($component->instance()->getTable()->getFilter('queryBuilder')->getIndicators())->toHaveCount(1);
});
