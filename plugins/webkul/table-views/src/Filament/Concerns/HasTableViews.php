<?php

namespace Webkul\TableViews\Filament\Concerns;

use Closure;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Notifications\Notification;
use Filament\Support\Concerns\EvaluatesClosures;
use Filament\Support\Enums\Width;
use Filament\Tables\Filters\QueryBuilder;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Url;
use Webkul\TableViews\Filament\Actions\CreateViewAction;
use Webkul\TableViews\Filament\Actions\EditViewAction;
use Webkul\TableViews\Filament\Components\PresetView;
use Webkul\TableViews\Filament\Components\SavedView;
use Webkul\TableViews\Models\TableView as TableViewModel;
use Webkul\TableViews\Models\TableViewFavorite as TableViewFavoriteModel;

trait HasTableViews
{
    use EvaluatesClosures;

    #[Url]
    public ?string $activeTableView = null;

    /**
     * @var array<string | int, TableView>
     */
    protected array $cachedTableViews;

    /**
     * @var array<string | int, PresetView | TableView>
     */
    protected array $cachedFavoriteTableViews;

    protected string|Closure|null $tableViewsFormMaxHeight = '500px';

    protected Width|string|Closure|null $tableViewsFormWidth = null;

    public function bootedInteractsWithTable(): void
    {
        parent::bootedInteractsWithTable();

        $this->loadDefaultActiveTableView();
    }

    protected function loadDefaultActiveTableView(): void
    {
        if (filled($this->activeTableView)) {
            if (is_numeric($this->activeTableView) && ! isset($this->getCachedTableViews()[$this->activeTableView])) {
                $this->activeTableView = $this->getDefaultActiveTableView();
                $this->tableSearch = '';
                $this->tableColumnSearches = [];
                $this->tableSort = $this->tableGrouping = null;
                $this->tableFilters = [];
                $this->tableDeferredFilters = [];

                return;
            }

            if ($this->shouldMountInteractsWithTable) {
                $this->applyTableViewFilters();
            }

            return;
        }

        $this->activeTableView = $this->getDefaultActiveTableView();
    }

    public function loadView($tabKey): void
    {
        $this->resetTableViews();

        $this->activeTableView = $tabKey;

        $this->applyTableViewFilters();
    }

    public function resetTableViews(): void
    {
        $this->resetTable();

        $this->resetPage();

        $this->resetTableSearch();
        $this->tableColumnSearches = [];

        $this->resetTableSort();

        $this->resetTableGrouping();

        $this->activeTableView = $this->getDefaultActiveTableView();
    }

    public function resetTableSort(): void
    {
        $this->tableSort = null;
    }

    public function resetTableGrouping(): void
    {
        $this->tableGrouping = null;

    }

    public function applyTableViewFilters(): void
    {
        $tableViews = $this->getAllTableViews();

        if (! array_key_exists($this->activeTableView, $tableViews)) {
            return;
        }

        if (! $tableViews[$this->activeTableView] instanceof SavedView) {
            return;
        }

        $saved = $tableViews[$this->activeTableView]->getRecord()->filters ?? [];
        $table = $this->getTable();
        $filters = $table->getFilters();
        $state = $saved['tableFilters'] ?? [];
        $sort = $saved['tableSort'] ?? null;
        $group = $saved['tableGrouping'] ?? null;
        $searches = $saved['tableColumnSearches'] ?? [];

        $valid = is_array($state) && is_array($searches)
            && ($sort === null || (is_string($sort) && preg_match('/^[^:]+(?::(?:asc|desc))?$/D', $sort)))
            && ($group === null || (is_string($group) && preg_match('/^[^:]+(?::(?:asc|desc))?$/D', $group)))
            && (! filled($sort) || (is_string($sort) && $table->getSortableVisibleColumn(explode(':', $sort)[0])))
            && (! filled($group) || (is_string($group) && $table->getGroup(explode(':', $group)[0])));
        if ($valid) {
            foreach ($state as $name => $value) {
                $filter = $filters[$name] ?? null;
                if (! $filter || ! is_array($value)
                    || ($filter instanceof QueryBuilder && ! $this->validSavedRules($filter, $value['rules'] ?? []))) {
                    $valid = false;
                    break;
                }
            }

            foreach ($searches as $name => $term) {
                $column = $table->getColumn((string) $name);
                if (! $column || $column->isHidden() || ! $column->isIndividuallySearchable() || ! is_scalar($term)) {
                    $valid = false;
                    break;
                }
            }
        }

        if (! $valid) {
            $this->activeTableView = $this->getDefaultActiveTableView();
            Notification::make()->warning()
                ->title(__('table-views::filament/concerns/has-table-views.stale'))->send();

            return;
        }

        $this->tableFilters = $state;
        $this->tableGrouping = $group ?: null;
        $this->tableSort = $sort ?: null;
        $this->tableSearch = is_string($saved['tableSearch'] ?? null) ? $saved['tableSearch'] : '';
        $this->tableColumnSearches = $searches;
        $perPage = $saved['tableRecordsPerPage'] ?? null;
        if (is_numeric($perPage) && in_array((int) $perPage, $table->getPaginationPageOptions(), true)) {
            $this->tableRecordsPerPage = (int) $perPage;
        }
        if (is_array($saved['columns'] ?? null)) {
            $this->applyTableColumnManager($this->restoreViewColumns($this->getDefaultTableColumnState(), $saved['columns']), true);
        }

        $this->getTableFiltersForm()->fill($this->tableFilters);

        if ($this->getTable()->hasDeferredFilters()) {
            $this->tableFilters = $this->tableDeferredFilters;
        }
    }

    private function validSavedRules(QueryBuilder $filter, mixed $rules, int $depth = 0): bool
    {
        if (! is_array($rules) || $depth > 8 || count($rules) > 100) {
            return false;
        }
        foreach ($rules as $rule) {
            if (! is_string($rule['type'] ?? null) || ! is_array($rule['data'] ?? null)) {
                return false;
            }
            if ($rule['type'] === 'or') {
                if (! is_array($rule['data']['groups'] ?? null)) {
                    return false;
                }
                foreach ($rule['data']['groups'] as $group) {
                    if (! $this->validSavedRules($filter, $group['rules'] ?? null, $depth + 1)) {
                        return false;
                    }
                }

                continue;
            }

            $constraint = $filter->getConstraint($rule['type']);
            if (! $constraint) {
                return false;
            }
            $operator = $rule['data'][$constraint::OPERATOR_SELECT_NAME] ?? null;
            if (! is_string($operator) || ! $constraint->getOperator($constraint->parseOperatorString($operator)[0])) {
                return false;
            }
        }

        return true;
    }

    private function restoreViewColumns(array $defaults, array $selection): array
    {
        $result = [];
        $byName = array_column($defaults, null, 'name');
        foreach ($selection as $name => $choice) {
            $column = $byName[$name] ?? null;
            if (! $column || ($column['isHidden'] ?? false)) {
                continue;
            }

            if (isset($column['columns']) && is_array($choice)) {
                $column['columns'] = $this->restoreViewColumns($column['columns'], $choice);
            } elseif (($column['isToggleable'] ?? false) && is_bool($choice)) {
                $column['isToggled'] = $choice;
            }

            $result[] = $column;
            unset($byName[$name]);
        }

        return [...$result, ...array_values($byName)];
    }

    private function viewColumnSelection(array $columns): array
    {
        $selection = [];
        foreach ($columns as $column) {
            if (! isset($column['name']) || ($column['isHidden'] ?? false)) {
                continue;
            }
            $selection[$column['name']] = isset($column['columns'])
                ? $this->viewColumnSelection($column['columns'])
                : (bool) ($column['isToggled'] ?? true);
        }

        return $selection;
    }

    private function savedViewState(): array
    {
        return [
            'tableFilters'        => $this->tableFilters,
            'tableGrouping'       => $this->tableGrouping,
            'tableSearch'         => $this->tableSearch,
            'tableColumnSearches' => $this->tableColumnSearches,
            'tableSort'           => $this->tableSort,
            'tableRecordsPerPage' => $this->tableRecordsPerPage,
            'columns'             => $this->viewColumnSelection($this->tableColumns),
        ];
    }

    /**
     * @return array<string>
     */
    public function getPresetTableViews(): array
    {
        return [];
    }

    /**
     * @return array<string | int, Tab>
     */
    public function getSavedTableViews(): array
    {
        return TableViewModel::query()->accessibleOn(static::class)
            ->with(['sharedRole', 'user'])
            ->get()
            ->mapWithKeys(function (TableViewModel $tableView) {
                return [
                    $tableView->id => SavedView::make($tableView->getKey())
                        ->model($tableView)
                        ->label($tableView->name)
                        ->icon($tableView->icon)
                        ->color($tableView->color),
                ];
            })->all();
    }

    /**
     * @return array<string | int, Tab>
     */
    public function getFavoriteTableViews(): array
    {
        return collect($this->getAllTableViews())
            ->filter(function (PresetView $presetView, string|int $id) {
                return $presetView->isFavorite($id);
            })
            ->all();
    }

    /**
     * @return array<string | int, Tab>
     */
    public function getAllTableViews(): array
    {
        $views = $this->getPresetTableViews() + $this->getCachedTableViews();
        foreach ($views as $view) {
            $view->forPage(static::class);
        }

        return $views;
    }

    /**
     * @return array<string | int, Tab>
     */
    public function getCachedFavoriteTableViews(): array
    {
        return $this->cachedFavoriteTableViews ??= (
            [
                'default' => PresetView::make('default')
                    ->label(__('table-views::filament/concerns/has-table-views.default'))
                    ->icon('heroicon-m-queue-list')
                    ->favorite(),
            ] + $this->getFavoriteTableViews()
        );
    }

    /**
     * @return array<string | int, Tab>
     */
    public function getCachedTableViews(): array
    {
        return $this->cachedTableViews ??= $this->getSavedTableViews();
    }

    public function getDefaultActiveTableView(): string|int|null
    {
        $defaultViewKey = array_key_first(array_filter($this->getCachedFavoriteTableViews(), function ($view) {
            return $view->isDefault() === true;
        }));

        return $defaultViewKey ?? array_key_first($this->getCachedFavoriteTableViews());
    }

    public function updatedActiveTableView(): void
    {
        $this->resetPage();
    }

    public function isActiveTableViewModified(): bool
    {
        $tableViews = $this->getAllTableViews();

        if (! array_key_exists($this->activeTableView, $tableViews)) {
            return false;
        }

        if (! $tableViews[$this->activeTableView] instanceof SavedView) {
            return false;
        }

        return $this->savedViewState() != $tableViews[$this->activeTableView]->getRecord()->filters;
    }

    protected function modifyQueryWithActiveTab(Builder $query, bool $isResolvingRecord = false): Builder
    {
        if (blank(filled($this->activeTableView))) {
            return $query;
        }

        $tableViews = $this->getAllTableViews();

        if (! array_key_exists($this->activeTableView, $tableViews)) {
            return $query;
        }

        return $tableViews[$this->activeTableView]->modifyQuery($query);
    }

    public function setTableViewsFormMaxHeight(string|Closure|null $height): static
    {
        $this->tableViewsFormMaxHeight = $height;

        return $this;
    }

    public function setTableViewsFormWidth(Width|string|Closure|null $width): static
    {
        $this->tableViewsFormWidth = $width;

        return $this;
    }

    public function getPresetTableViewsFormMaxHeight(): ?string
    {
        return $this->evaluate($this->tableViewsFormMaxHeight);
    }

    public function getPresetTableViewsFormWidth(): Width|string|null
    {
        return $this->evaluate($this->tableViewsFormWidth) ?? Width::ExtraSmall;
    }

    public function getActiveTableView()
    {
        return $this->activeTableView;
    }

    public function getTableViewsTriggerAction(): Action
    {
        return Action::make('openTableViews')
            ->label(__('table-views::filament/concerns/has-table-views.title'))
            ->iconButton()
            ->icon('heroicon-m-ellipsis-vertical')
            ->livewireClickHandlerEnabled(false)
            ->modalSubmitAction(false);
    }

    public function createTableViewAction(): Action
    {
        return CreateViewAction::make('createTableView')
            ->mutateDataUsing(function (array $data): array {
                $data['user_id'] = Auth::id();

                $data['filterable_type'] = static::class;

                $data['filters'] = $this->savedViewState();

                return $data;
            })
            ->after(function (TableViewModel $record): void {
                request()->attributes->remove(implode('|', ['favorites', tenant('id'), Auth::id(), static::class]));
                unset($this->cachedTableViews);
                unset($this->cachedFavoriteTableViews);

                $this->getCachedTableViews();
                $this->getCachedFavoriteTableViews();

                $this->dispatch('filtered-list-updated');

                $this->activeTableView = (string) $record->id;
            });
    }

    public function resetTableViewAction(): Action
    {
        return Action::make('resetTableView')
            ->label(__('table-views::filament/concerns/has-table-views.reset'))
            ->color('danger')
            ->link()
            ->action(function () {
                $this->resetTableViews();
            });
    }

    public function applyTableViewAction(): Action
    {
        return Action::make('applyTableView')
            ->label(__('table-views::filament/concerns/has-table-views.apply-view'))
            ->icon('heroicon-s-arrow-small-right')
            ->action(function (array $arguments) {
                $this->resetTableViews();

                $this->activeTableView = $arguments['view_key'];

                $this->applyTableViewFilters();
            });
    }

    public function addTableViewToFavoritesAction(): Action
    {
        return Action::make('addTableViewToFavorites')
            ->label(__('table-views::filament/concerns/has-table-views.add-to-favorites'))
            ->icon('heroicon-o-star')
            ->action(function (array $arguments) {
                $view = $this->getAllTableViews()[$arguments['view_key']] ?? null;
                abort_unless($view && $arguments['view_type'] === ($view instanceof SavedView ? 'saved' : 'preset'), 403);
                TableViewFavoriteModel::updateOrCreate(
                    [
                        'view_type'       => $arguments['view_type'],
                        'view_key'        => $arguments['view_key'],
                        'filterable_type' => static::class,
                        'user_id'         => Auth::id(),
                    ],
                    [
                        'is_favorite' => true,
                    ]
                );

                request()->attributes->remove(implode('|', ['favorites', tenant('id'), Auth::id(), static::class]));
                unset($this->cachedTableViews);
                unset($this->cachedFavoriteTableViews);
            });
    }

    public function removeTableViewFromFavoritesAction(): Action
    {
        return Action::make('removeTableViewFromFavorites')
            ->label(__('table-views::filament/concerns/has-table-views.remove-from-favorites'))
            ->icon('heroicon-o-minus-circle')
            ->action(function (array $arguments) {
                $view = $this->getAllTableViews()[$arguments['view_key']] ?? null;
                abort_unless($view && $arguments['view_type'] === ($view instanceof SavedView ? 'saved' : 'preset'), 403);
                TableViewFavoriteModel::updateOrCreate(
                    [
                        'view_type'       => $arguments['view_type'],
                        'view_key'        => $arguments['view_key'],
                        'filterable_type' => static::class,
                        'user_id'         => Auth::id(),
                    ],
                    [
                        'is_favorite' => false,
                    ]
                );

                request()->attributes->remove(implode('|', ['favorites', tenant('id'), Auth::id(), static::class]));
                unset($this->cachedTableViews);
                unset($this->cachedFavoriteTableViews);
            });
    }

    public function editTableViewAction(): Action
    {
        return EditViewAction::make('editTableView')
            ->after(function (): void {
                request()->attributes->remove(implode('|', ['favorites', tenant('id'), Auth::id(), static::class]));
                unset($this->cachedTableViews);
                unset($this->cachedFavoriteTableViews);

                $this->getCachedTableViews();
                $this->getCachedFavoriteTableViews();
            });
    }

    public function deleteTableViewAction(): Action
    {
        return Action::make('deleteTableView')
            ->label(__('table-views::filament/concerns/has-table-views.delete-view'))
            ->icon('heroicon-m-trash')
            ->color('danger')
            ->requiresConfirmation()
            ->databaseTransaction()
            ->action(function (array $arguments) {
                TableViewModel::query()->accessibleOn(static::class, true)->findOrFail($arguments['view_key'])->delete();

                TableViewFavoriteModel::where('view_type', 'saved')->where('view_key', $arguments['view_key'])
                    ->where('filterable_type', (string) static::class)
                    ->delete();

                request()->attributes->remove(implode('|', ['favorites', tenant('id'), Auth::id(), static::class]));
                unset($this->cachedTableViews);
                unset($this->cachedFavoriteTableViews);

                $this->activeTableView = $this->getDefaultActiveTableView();
            });
    }

    public function replaceTableViewAction(): Action
    {
        return Action::make('replaceTableView')
            ->label(__('table-views::filament/concerns/has-table-views.replace-view'))
            ->icon('heroicon-m-arrows-right-left')
            ->color('danger')
            ->requiresConfirmation()
            ->databaseTransaction()
            ->action(function (array $arguments) {
                TableViewModel::query()->accessibleOn(static::class, true)->findOrFail($arguments['view_key'])->update([
                    'filters' => $this->savedViewState(),
                ]);

                request()->attributes->remove(implode('|', ['favorites', tenant('id'), Auth::id(), static::class]));
                unset($this->cachedTableViews);
                unset($this->cachedFavoriteTableViews);
            });
    }

    public function getTableViewActionGroup(string $key, string $type, mixed $tableView): ActionGroup
    {
        $args = [
            'view_key'  => $key,
            'view_type' => $type,
        ];

        return ActionGroup::make([
            ($this->applyTableViewAction())($args)
                ->visible(fn () => $key != $this->activeTableView),

            ($this->addTableViewToFavoritesAction())($args)
                ->visible(fn () => ! $tableView->isFavorite($key)),

            ($this->removeTableViewFromFavoritesAction())($args)
                ->visible(fn () => $tableView->isFavorite($key)),

            ($this->editTableViewAction())($args)
                ->visible(fn () => $tableView->isEditable()),

            ActionGroup::make([
                ($this->replaceTableViewAction())($args)
                    ->visible(fn () => $tableView->isReplaceable() && $key == $this->activeTableView && $this->isActiveTableViewModified()),

                ($this->deleteTableViewAction())($args)
                    ->visible(fn () => $tableView->isDeletable()),
            ])->dropdown(false),
        ])->dropdownPlacement('bottom-end');
    }
}
