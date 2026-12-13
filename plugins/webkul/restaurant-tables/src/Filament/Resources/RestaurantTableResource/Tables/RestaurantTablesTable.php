<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources\RestaurantTableResource\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RestaurantTablesTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('floor.name')->label(__('restaurant-tables::filament.resources.table.fields.floor'))->searchable()->sortable(),
            TextColumn::make('code')->label(__('restaurant-tables::filament.resources.table.fields.code'))->badge()->searchable()->sortable(),
            TextColumn::make('name')->label(__('restaurant-tables::filament.resources.table.fields.name'))->searchable()->sortable(),
            TextColumn::make('capacity')->label(__('restaurant-tables::filament.resources.table.fields.capacity'))->sortable(),
            TextColumn::make('shape')->label(__('restaurant-tables::filament.resources.table.fields.shape'))->formatStateUsing(fn (string $state): string => __("restaurant-tables::filament.resources.table.shapes.{$state}")),
            TextColumn::make('reservations_count')->counts('reservations')->label(__('restaurant-tables::filament.resources.table.fields.reservations_count'))->badge(),
            IconColumn::make('is_active')->label(__('restaurant-tables::filament.resources.table.fields.is_active'))->boolean(),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }
}
