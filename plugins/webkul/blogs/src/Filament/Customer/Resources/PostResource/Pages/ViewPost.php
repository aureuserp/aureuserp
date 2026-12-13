<?php

namespace Webkul\Blog\Filament\Customer\Resources\PostResource\Pages;

use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;
use Webkul\Blog\Filament\Customer\Resources\PostResource;

class ViewPost extends ViewRecord
{
    protected static string $resource = PostResource::class;

    protected string $view = 'blogs::filament.customer.resources.post.pages.view-record';

    public function mount(int|string $record): void
    {
        parent::mount($record);
        abort_unless($this->getRecord()->category?->slug === request()->route('category'), 404);
    }

    protected function authorizeAccess(): void
    {
        parent::authorizeAccess();
        abort_unless(PostResource::getEloquentQuery()->whereKey($this->getRecord()->getKey())->exists(), 404);
    }

    public function getBreadcrumbs(): array
    {
        return [];
    }

    public function getTitle(): string|Htmlable
    {
        return $this->getRecord()->title;
    }
}
