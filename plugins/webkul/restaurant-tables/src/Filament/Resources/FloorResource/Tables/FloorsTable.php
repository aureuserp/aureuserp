<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources\FloorResource\Tables;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FloorsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('company.name')->label(__('restaurant-tables::filament.resources.floor.fields.company'))->sortable()->searchable(),
                TextColumn::make('code')->label(__('restaurant-tables::filament.resources.floor.fields.code'))->badge()->sortable()->searchable(),
                TextColumn::make('name')->label(__('restaurant-tables::filament.resources.floor.fields.name'))->sortable()->searchable(),
                TextColumn::make('tables_count')->counts('tables')->label(__('restaurant-tables::filament.resources.floor.fields.tables_count'))->badge()->color('info'),
                TextColumn::make('sort')->label(__('restaurant-tables::filament.resources.floor.fields.sort'))->sortable(),
                IconColumn::make('is_active')->label(__('restaurant-tables::filament.resources.floor.fields.is_active'))->boolean()->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->emptyStateActions([CreateAction::make()]);
    }
}
