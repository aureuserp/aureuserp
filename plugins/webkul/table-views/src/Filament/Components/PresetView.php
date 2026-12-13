<?php

namespace Webkul\TableViews\Filament\Components;

use Closure;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Support\Facades\Auth;
use Webkul\TableViews\Models\TableViewFavorite;

class PresetView extends Tab
{
    protected string|Closure|null $id = null;

    protected string|Closure|null $color = null;

    protected bool|Closure $isDefault = false;

    protected bool|Closure $isFavorite = false;

    protected bool|Closure $isEditable = false;

    protected bool|Closure $isReplaceable = false;

    protected bool|Closure $isDeletable = false;

    private ?string $viewPage = null;

    public function forPage(string $page): static
    {
        $this->viewPage = $page;

        return $this;
    }

    public function getFavoriteTableViews(): mixed
    {
        return TableViewFavorite::query()
            ->where('filterable_type', $this->viewPage)
            ->where('user_id', Auth::id())
            ->get();
    }

    public function getCachedFavoriteTableViews(): mixed
    {
        $key = implode('|', ['favorites', tenant('id'), Auth::id(), $this->viewPage]);
        $attributes = request()->attributes;
        if (! $attributes->has($key)) {
            $attributes->set($key, $this->getFavoriteTableViews());
        }

        return $attributes->get($key);
    }

    public function color(string|Closure|null $color): static
    {
        $this->color = $color;

        return $this;
    }

    public function getModel(): ?string
    {
        return null;
    }

    public function favorite(bool|Closure $condition = true): static
    {
        $this->isFavorite = $condition;

        return $this;
    }

    public function setAsDefault(bool|Closure $condition = true): static
    {
        $this->isDefault = $condition;

        return $this;
    }

    public function isDefault(): bool
    {
        return (bool) $this->evaluate($this->isDefault);
    }

    public function isFavorite(string|int|null $id = null): bool
    {
        $tableViewFavorite = $this->getCachedFavoriteTableViews()
            ->where('view_type', 'preset')
            ->where('view_key', $id)
            ->first();

        return (bool) ($tableViewFavorite?->is_favorite ?? $this->evaluate($this->isFavorite));
    }

    public function isEditable(): bool
    {
        return $this->isEditable;
    }

    public function isReplaceable(): bool
    {
        return $this->isReplaceable;
    }

    public function isDeletable(): bool
    {
        return $this->isDeletable;
    }

    public function getVisibilityIcon(): string
    {
        return 'heroicon-o-lock-closed';
    }

    public function getColor(): string|array|null
    {
        return $this->evaluate($this->color);
    }
}
