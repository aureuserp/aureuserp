<?php

namespace Webkul\Crm\Filament\Concerns;

use Filament\Support\Livewire\Partials\PartialsComponentHook;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as SupportCollection;
use Webkul\Crm\Filament\Support\Reports\Sql;

trait LimitsKanbanColumns
{
    public const KANBAN_RECORDS_PER_COLUMN = 40;

    public array $kanbanColumnLimits = [];

    public function loadMoreKanbanRecords(string $value): void
    {
        $this->kanbanColumnLimits[$value] = ($this->kanbanColumnLimits[$value] ?? static::KANBAN_RECORDS_PER_COLUMN) + static::KANBAN_RECORDS_PER_COLUMN;

        $column = collect($this->getKanbanColumns())->firstWhere('value', '===', $value);

        if (! $column) {
            return;
        }

        app(PartialsComponentHook::class)->renderPartial($this, fn (): array => [
            "kanban-column-{$value}" => view($this->getKanbanBoard()->getBoardView(), ['kanbanColumn' => $column]),
        ]);
    }

    protected function kanbanColumnCounts(Builder $query, string $field): SupportCollection
    {
        $field = $query->getModel()->qualifyColumn($field);

        return (clone $query)
            ->reorder()
            ->toBase()
            ->select($field.' as board_value')
            ->selectRaw('count(*) as aggregate')
            ->groupBy($field)
            ->get()
            ->groupBy(fn (object $row): string => filled($row->board_value) ? (string) $row->board_value : 'none')
            ->map(fn (SupportCollection $rows): int => (int) $rows->sum('aggregate'));
    }

    protected function kanbanColumnRecords(Builder $query, string $field, SupportCollection $counts): SupportCollection
    {
        $field = $query->getModel()->qualifyColumn($field);
        $query = (clone $query)->orderByDesc($query->getModel()->getQualifiedKeyName());

        return $counts->map(function (int $count, string $value) use ($query, $field): Collection {
            $columnQuery = (clone $query)->when(
                $value === 'none',
                fn (Builder $query) => $query->where(fn (Builder $query) => $query->whereNull($field)->orWhereRaw(Sql::text($field)." = ''")),
                fn (Builder $query) => $query->where($field, $value),
            );

            $records = (clone $columnQuery)
                ->limit($this->kanbanColumnLimits[$value] ?? static::KANBAN_RECORDS_PER_COLUMN)
                ->get();

            $dropped = array_diff($this->kanbanDropOrders[$value] ?? [], array_map('strval', $records->modelKeys()));

            return $dropped ? $records->merge($columnQuery->whereKey($dropped)->get()) : $records;
        });
    }
}
