<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use Webkul\Crm\Enums\QuotationBoardGroup;
use Webkul\Crm\Enums\TeamOrderScope;
use Webkul\Crm\Enums\ViewLayout;
use Webkul\Crm\Filament\Clusters\Sales\Resources\OpportunityResource;
use Webkul\Crm\Filament\Clusters\Sales\Resources\QuotationResource;
use Webkul\Crm\Filament\Clusters\Sales\Resources\QuotationResource\Pages\ListQuotations;
use Webkul\Crm\Filament\Clusters\Sales\Resources\QuotationResource\Pages\ManageOpportunity;
use Webkul\Crm\Filament\Clusters\Sales\Resources\QuotationResource\Pages\ViewQuotation;
use Webkul\Partner\Models\Partner;
use Webkul\Product\Models\Product;
use Webkul\Sale\Enums\OrderState;
use Webkul\Sale\Models\Order;
use Webkul\Sale\Models\Team;
use Webkul\Security\Models\User;

require_once __DIR__.'/../../../Helpers/CRMHelper.php';
require_once __DIR__.'/../../../../../sales/tests/Helpers/SaleHelper.php';

beforeEach(fn () => CRMHelper::bootstrap());

function boardQuotation(array $attributes = []): Order
{
    $uom = SaleHelper::unitsUom();

    $product = Product::factory()->create([
        'uom_id'     => $uom->id,
        'uom_po_id'  => $uom->id,
        'company_id' => SaleHelper::company()->id,
        ...(Schema::hasColumn('products_products', 'is_storable') ? ['is_storable' => true] : []),
    ]);

    $order = SaleHelper::order([
        'state'   => OrderState::DRAFT,
        'user_id' => auth()->id(),
        ...$attributes,
    ]);

    SaleHelper::line($order, $product, qty: 2, priceUnit: 100);

    return $order->refresh();
}

it('switches quotations between list, kanban and graph without leaving the page', function (): void {
    CRMHelper::actingAsCRMUser(['quotation']);

    $component = Livewire::test(ListQuotations::class)
        ->assertOk()
        ->assertSeeHtml('crm-layout-switcher');

    expect($component->instance()->getViewLayouts())->toBe([ViewLayout::LIST, ViewLayout::KANBAN, ViewLayout::GRAPH])
        ->and($component->instance()->getViewLayout())->toBe(ViewLayout::LIST);

    $component->call('switchViewLayout', 'kanban')
        ->assertSet('viewLayout', 'kanban')
        ->assertSet('tableGrouping', 'medium.name:asc');

    expect($component->instance()->getBoardGroup())->toBe(QuotationBoardGroup::MEDIUM);

    $component->call('switchViewLayout', 'graph')->assertSet('viewLayout', 'graph');

    expect($component->instance()->getBoardGroup())->toBeNull();
});

it('shows the board with one column per status on the kanban page', function (): void {
    CRMHelper::actingAsCRMUser(['quotation']);

    boardQuotation();
    boardQuotation(['state' => OrderState::SENT]);

    $component = Livewire::withQueryParams(['layout' => 'kanban'])->test(ListQuotations::class)->set('tableGrouping', null);

    $columns = collect($component->instance()->getKanbanColumns());

    expect($component->instance()->getBoardGroup())->toBe(QuotationBoardGroup::STATUS)
        ->and($columns->pluck('value')->all())->toContain(OrderState::DRAFT->value, OrderState::SENT->value)
        ->and($component->instance()->getTableRecords())->toHaveCount(0);
});

it('shows a kanban grouped by salesperson and moves cards between salespeople', function (): void {
    $user = CRMHelper::actingAsCRMUser(['quotation']);

    $other = User::factory()->create();
    $quotation = boardQuotation(['user_id' => $other->id]);
    boardQuotation(['user_id' => $user->id]);

    expect(Livewire::test(ListQuotations::class)->set('tableGrouping', 'user.name')->instance()->getBoardGroup())->toBeNull();

    $component = Livewire::withQueryParams(['layout' => 'kanban'])->test(ListQuotations::class)
        ->set('tableGrouping', 'user.name');

    expect($component->instance()->getBoardGroup())->toBe(QuotationBoardGroup::SALESPERSON);

    $component->call('moveRecord', (string) $quotation->id, (string) $user->id, []);

    expect($quotation->refresh()->user_id)->toBe($user->id);
});

it('does not move cards on a status board', function (): void {
    CRMHelper::actingAsCRMUser(['quotation']);

    $quotation = boardQuotation();

    Livewire::withQueryParams(['layout' => 'kanban'])->test(ListQuotations::class)
        ->call('moveRecord', (string) $quotation->id, OrderState::SALE->value, []);

    expect($quotation->refresh()->state)->toBe(OrderState::DRAFT);
});

it('counts quotations per status in the graph when grouped by status', function (): void {
    CRMHelper::actingAsCRMUser(['quotation']);

    boardQuotation();

    $chart = Livewire::withQueryParams(['layout' => 'graph'])->test(ListQuotations::class)
        ->set('tableGrouping', QuotationBoardGroup::STATUS->value)
        ->instance()
        ->getRecordsGraph()['data'];

    expect($chart['labels'])->toContain(OrderState::DRAFT->getLabel());
});

it('offers the quotation bulk actions on the list', function (): void {
    CRMHelper::actingAsCRMUser(['quotation']);

    $component = Livewire::test(ListQuotations::class);

    foreach (['export', 'delete', 'restore', 'forceDelete', 'sendQuotationsEmail', 'markQuotationsAsSent', 'confirmQuotations'] as $name) {
        $component->assertTableBulkActionExists($name);
    }

    $component->assertTableBulkActionDoesNotExist('duplicateQuotations');
});

it('marks only draft quotations as sent in bulk', function (): void {
    CRMHelper::actingAsCRMUser(['quotation']);

    $draft = boardQuotation();
    $order = boardQuotation(['state' => OrderState::SALE]);

    Livewire::test(ListQuotations::class)
        ->callTableBulkAction('markQuotationsAsSent', [$draft, $order]);

    expect($draft->refresh()->state)->toBe(OrderState::SENT)
        ->and($order->refresh()->state)->toBe(OrderState::SALE);
});

it('shows the sales header actions on the quotation page without an actions menu', function (): void {
    CRMHelper::actingAsCRMUser(['quotation']);

    $quotation = boardQuotation();

    Livewire::test(ViewQuotation::class, ['record' => $quotation->id])
        ->assertActionVisible('delete')
        ->assertActionDoesNotExist('duplicateQuotation')
        ->assertActionDoesNotExist('markQuotationAsSent');
});

it('shows the opportunity as a record tab that opens on the quotation like the deliveries tab', function (): void {
    CRMHelper::actingAsCRMUser(['quotation', 'opportunity']);

    $opportunity = CRMHelper::opportunity();
    $quotation = boardQuotation(['opportunity_id' => $opportunity->id]);

    Livewire::test(ViewQuotation::class, ['record' => $quotation->id])
        ->assertActionDoesNotExist('openOpportunity')
        ->assertSee(__('crm::filament/clusters/sales/resources/quotation.tabs.opportunity'))
        ->assertSeeHtml(e(QuotationResource::getUrl('opportunity', ['record' => $quotation])));
});

it('lists the quotation\'s opportunity on the opportunity tab and links it to the opportunity page', function (): void {
    CRMHelper::actingAsCRMUser(['quotation', 'opportunity']);

    $opportunity = CRMHelper::opportunity(['name' => 'Quotation tab opportunity']);
    $other = CRMHelper::opportunity();
    $quotation = boardQuotation(['opportunity_id' => $opportunity->id]);

    Livewire::test(ManageOpportunity::class, ['record' => $quotation->id])
        ->assertOk()
        ->assertCanSeeTableRecords([$opportunity])
        ->assertCanNotSeeTableRecords([$other])
        ->assertSee('Quotation tab opportunity')
        ->assertSeeHtml(e(OpportunityResource::getUrl('view', ['record' => $opportunity])));
});

it('forbids the opportunity tab when the quotation has no opportunity', function (): void {
    CRMHelper::actingAsCRMUser(['quotation', 'opportunity']);

    Livewire::test(ManageOpportunity::class, ['record' => boardQuotation()->id])->assertForbidden();
});

it('hides the opportunity tab when the quotation has no opportunity', function (): void {
    CRMHelper::actingAsCRMUser(['quotation', 'opportunity']);

    $quotation = boardQuotation();

    Livewire::test(ViewQuotation::class, ['record' => $quotation->id])
        ->assertOk()
        ->assertDontSeeHtml(e(QuotationResource::getUrl('opportunity', ['record' => $quotation])));
});

it('limits the quotations to one sales team from the team card links', function (): void {
    CRMHelper::actingAsCRMUser(['quotation']);

    $team = Team::factory()->create(['company_id' => CRMHelper::companyId()]);
    $otherTeam = Team::factory()->create(['company_id' => CRMHelper::companyId()]);

    $teamQuotation = boardQuotation(['team_id' => $team->id]);
    $teamOrder = boardQuotation(['team_id' => $team->id, 'state' => OrderState::SALE]);
    $otherQuotation = boardQuotation(['team_id' => $otherTeam->id]);

    $component = Livewire::withQueryParams(QuotationResource::getTeamOrdersParameters($team->id, TeamOrderScope::QUOTATIONS))
        ->test(ListQuotations::class)
        ->assertCanSeeTableRecords([$teamQuotation])
        ->assertCanNotSeeTableRecords([$teamOrder, $otherQuotation]);

    expect($component->instance()->getTable()->getFilter('queryBuilder')->getIndicators())->toHaveCount(2);

    Livewire::withQueryParams(QuotationResource::getTeamOrdersParameters($team->id, TeamOrderScope::SALES_ORDERS))
        ->test(ListQuotations::class)
        ->assertCanSeeTableRecords([$teamOrder])
        ->assertCanNotSeeTableRecords([$teamQuotation, $otherQuotation]);

    Livewire::withQueryParams(QuotationResource::getTeamOrdersParameters($team->id))
        ->test(ListQuotations::class)
        ->assertCanSeeTableRecords([$teamQuotation, $teamOrder])
        ->assertCanNotSeeTableRecords([$otherQuotation])
        ->call('removeTableFilters')
        ->assertCanSeeTableRecords([$teamQuotation, $teamOrder, $otherQuotation]);
});

it('limits the cards in each kanban column and loads more on request', function (): void {
    $user = CRMHelper::actingAsCRMUser(['quotation']);

    $total = ListQuotations::KANBAN_RECORDS_PER_COLUMN + 5;

    $recordIds = collect(range(1, $total))
        ->map(fn () => SaleHelper::order(['user_id' => $user->id, 'date_order' => '2026-12-01 12:00:00'])->id)
        ->reverse()
        ->values()
        ->all();

    $component = Livewire::withQueryParams(['layout' => 'kanban'])->test(ListQuotations::class)->set('tableGrouping', 'user.name');

    $draft = collect($component->instance()->getKanbanColumns())->firstWhere('value', (string) $user->id);

    $firstPageIds = $draft->records->modelKeys();

    expect($draft->count)->toBe($total)
        ->and($draft->records)->toHaveCount(ListQuotations::KANBAN_RECORDS_PER_COLUMN);

    $component->assertSee('Load more (5 remaining)')
        ->call('loadMoreKanbanRecords', (string) $user->id)
        ->assertOk();

    $partials = $component->effects['partials'] ?? [];
    $partialKey = 'kanban-column-'.$user->id;

    expect($component->effects)->not->toHaveKey('html')
        ->and(array_keys($partials))->toBe([$partialKey])
        ->and($partials[$partialKey])->toContain('data-kanban-count="'.$total.'"')
        ->not->toContain('Load more (5 remaining)');

    $draft = collect($component->instance()->getKanbanColumns())->firstWhere('value', (string) $user->id);

    expect($draft->records->modelKeys())->toBe($recordIds)
        ->and(array_slice($draft->records->modelKeys(), 0, ListQuotations::KANBAN_RECORDS_PER_COLUMN))->toBe($firstPageIds);
});

it('keeps a card dropped into a full kanban column on the board', function (): void {
    $user = CRMHelper::actingAsCRMUser(['quotation']);

    $newer = collect(range(1, ListQuotations::KANBAN_RECORDS_PER_COLUMN + 1))
        ->map(fn () => SaleHelper::order(['user_id' => $user->id, 'date_order' => now()]));

    $old = SaleHelper::order(['user_id' => User::factory()->create()->id, 'date_order' => now()->subYear()]);

    $component = Livewire::withQueryParams(['layout' => 'kanban'])->test(ListQuotations::class)
        ->set('tableGrouping', 'user.name')
        ->call('moveKanbanRecords', [[(string) $old->id, (string) $user->id, [(string) $old->id, ...$newer->map(fn (Order $order): string => (string) $order->id)]]]);

    expect($old->refresh()->user_id)->toBe($user->id);

    $column = collect($component->instance()->getKanbanColumns())->firstWhere('value', (string) $user->id);

    expect($column->records->modelKeys())->toContain($old->id);
});

it('loads the cards of small kanban columns together instead of one query per column', function (): void {
    $actor = CRMHelper::actingAsCRMUser(['quotation']);

    $partners = collect(range(1, 6))->map(fn () => Partner::factory()->create());

    $partners->each(fn (Partner $partner) => SaleHelper::order(['user_id' => $actor->id, 'partner_id' => $partner->id, 'date_order' => now()]));

    $component = Livewire::withQueryParams(['layout' => 'kanban'])->test(ListQuotations::class)->set('tableGrouping', 'partner.name');

    DB::enableQueryLog();

    $columns = collect($component->instance()->getKanbanColumns());

    $queries = collect(DB::getQueryLog())->filter(fn (array $query): bool => str_contains($query['query'], 'sales_orders') && str_starts_with($query['query'], 'select *') && str_contains($query['query'], 'order by'));

    DB::disableQueryLog();

    expect($queries)->toHaveCount(1)
        ->and($columns->firstWhere('value', (string) $partners->first()->id)->records)->toHaveCount(1);
});
