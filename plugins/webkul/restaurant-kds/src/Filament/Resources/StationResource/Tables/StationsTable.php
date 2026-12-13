<?php

declare(strict_types=1);

namespace Webkul\RestaurantKds\Filament\Resources\StationResource\Tables;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class StationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->columns([
                TextColumn::make('name')->label(__('restaurant-kds::filament.stations.table.name'))->searchable()->sortable(),
                TextColumn::make('code')->label(__('restaurant-kds::filament.stations.table.code'))->badge()->searchable(),
                TextColumn::make('profile.name')->label(__('restaurant-kds::filament.stations.table.profile'))->sortable(),
                TextColumn::make('display_mode')
                    ->label(__('restaurant-kds::filament.stations.table.type'))
                    ->formatStateUsing(fn (string $state): string => __('restaurant-kds::filament.stations.table.'.($state === 'expo' ? 'expo' : 'station'))),
                TextColumn::make('routing_rules_count')->counts('routingRules')->label(__('restaurant-kds::filament.stations.table.routes')),
                TextColumn::make('settings.printer_ip')->label(__('restaurant-kds::filament.stations.table.printer'))->placeholder('—'),
                IconColumn::make('is_active')->label(__('restaurant-kds::filament.stations.table.active'))->boolean(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
