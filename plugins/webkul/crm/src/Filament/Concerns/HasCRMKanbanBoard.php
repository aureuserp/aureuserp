<?php

namespace Webkul\Crm\Filament\Concerns;

use Filament\Actions\Action;
use Illuminate\Database\Eloquent\Model;
use Wezlo\FilamentKanban\Concerns\HasKanbanBoard;
use Wezlo\FilamentKanban\KanbanBoard;

trait HasCRMKanbanBoard
{
    use HasKanbanBoard {
        kanbanCardFooterAction as baseKanbanCardFooterAction;
    }

    protected ?KanbanBoard $cachedKanbanBoard = null;

    public function getKanbanBoard(): KanbanBoard
    {
        return $this->cachedKanbanBoard ??= $this->kanban(KanbanBoard::make());
    }

    public function kanbanCardFooterAction(): Action
    {
        $records = [];

        return $this->baseKanbanCardFooterAction()
            ->record(function (array $arguments) use (&$records): Model {
                return $records[$arguments['record']] ??= static::getResource()::getModel()::findOrFail($arguments['record']);
            });
    }

    public function updatedHasCRMKanbanBoard(): void
    {
        $this->cachedKanbanBoard = null;
    }

    public function renderingHasCRMKanbanBoard(): void
    {
        $this->cachedKanbanBoard = null;
    }
}
