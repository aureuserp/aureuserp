<?php

namespace Webkul\Website\Filament\Admin\Widgets;

use Filament\Support\Enums\FontWeight;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Webkul\Blog\Models\Category;

class TopCategoriesTable extends TableWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 3;

    public function getHeading(): ?string
    {
        return __('website::filament/admin/widgets/blog-chart.top-5-categories-with-most-blogs');
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordClasses('dashboard-table-row');
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableQuery(): Builder
    {
        $filters = $this->filters;

        return Category::query()
            ->withCount([
                'posts as filtered_posts_count' => function ($query) use ($filters): void {
                    if (! empty($filters['from_date'])) {
                        $query->whereDate('created_at', '>=', $filters['from_date']);
                    }

                    if (! empty($filters['to_date'])) {
                        $query->whereDate('created_at', '<=', $filters['to_date']);
                    }

                    if (! empty($filters['author_id'])) {
                        $query->where('author_id', $filters['author_id']);
                    }
                },
            ])
            ->orderByDesc('filtered_posts_count')
            ->limit(5);
    }

    protected function getTableColumns(): array
    {
        return [
            Tables\Columns\TextColumn::make('name')
                ->label(__('website::filament/admin/widgets/blog-chart.category'))
                ->weight(FontWeight::Bold)
                ->color('primary')
                ->sortable(),

            Tables\Columns\TextColumn::make('filtered_posts_count')
                ->label(__('website::filament/admin/widgets/blog-chart.number-of-blogs'))
                ->numeric()
                ->sortable()
                ->alignEnd(),
        ];
    }
}
