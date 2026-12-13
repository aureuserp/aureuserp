<?php

namespace Webkul\RestaurantPos\Filament\Resources\Profiles\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ProfilesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label(__('restaurant-pos::filament.profiles.fields.name'))->searchable()->sortable(),
                TextColumn::make('code')->label(__('restaurant-pos::filament.profiles.fields.code'))->badge()->searchable(),
                TextColumn::make('company.name')->label(__('restaurant-pos::filament.profiles.fields.company'))->sortable(),
                TextColumn::make('default_order_type')
                    ->label(__('restaurant-pos::filament.profiles.fields.default_order_type'))
                    ->formatStateUsing(fn (string $state): string => __('restaurant-pos::filament.order_types.'.$state))
                    ->badge(),
                TextColumn::make('menus_count')->counts('menus')->label(__('restaurant-pos::filament.profiles.fields.menus')),
                TextColumn::make('published_at')->label(__('restaurant-pos::filament.profiles.fields.published_at'))->dateTime()->placeholder('—')->sortable(),
                IconColumn::make('is_active')->label(__('restaurant-pos::filament.profiles.fields.active'))->boolean(),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label(__('restaurant-pos::filament.profiles.fields.active')),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
