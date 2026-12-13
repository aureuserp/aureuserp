<?php

declare(strict_types=1);

namespace Webkul\Delivery\Filament\Resources\ZoneResource\Tables;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ZonesTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('company.name')->label(__('delivery::filament.common.company'))->sortable()->searchable(),
            TextColumn::make('name')->label(__('delivery::filament.zones.name'))->sortable()->searchable(),
            TextColumn::make('delivery_fee')->label(__('delivery::filament.zones.delivery_fee'))->money(),
            TextColumn::make('minimum_order')->label(__('delivery::filament.zones.minimum_order'))->money(),
            IconColumn::make('is_active')->label(__('delivery::filament.common.active'))->boolean()->sortable(),
        ])->recordActions([EditAction::make(), DeleteAction::make()])->emptyStateActions([CreateAction::make()]);
    }
}
