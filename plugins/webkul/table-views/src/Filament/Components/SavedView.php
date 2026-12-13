<?php

namespace Webkul\TableViews\Filament\Components;

use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class SavedView extends PresetView
{
    protected Model|array|string|Closure|null $model = null;

    public function model(Model|array|string|Closure|null $model = null): static
    {
        $this->model = $model;

        return $this;
    }

    public function getModel(): ?string
    {
        return $this->getRecord()::class;
    }

    public function isFavorite(string|int|null $id = null): bool
    {
        $tableViewFavorite = $this->getCachedFavoriteTableViews()
            ->where('view_type', 'saved')
            ->where('view_key', $id ?? $this->model->id)
            ->first();

        return (bool) ($tableViewFavorite?->is_favorite ?? $this->isFavorite);
    }

    public function isPublic(): bool
    {
        return $this->getRecord()->shared_role_id !== null;
    }

    public function isEditable(): bool
    {
        return $this->getRecord()->user_id === Auth::id();
    }

    public function isReplaceable(): bool
    {
        return $this->getRecord()->user_id === Auth::id();
    }

    public function isDeletable(): bool
    {
        return $this->getRecord()->user_id === Auth::id();
    }

    public function getVisibilityIcon(): string
    {
        return $this->isPublic() ? 'heroicon-o-eye' : 'heroicon-o-user';
    }
}
