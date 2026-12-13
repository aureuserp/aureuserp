<?php

declare(strict_types=1);

namespace Webkul\Delivery\Filament\Resources\DriverResource\Tables;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DriversTable
{
    public static function configure(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('company.name')->label(__('delivery::filament.common.company'))->sortable()->searchable(),
            TextColumn::make('name')->label(__('delivery::filament.drivers.name'))->sortable()->searchable(),
            TextColumn::make('phone')->label(__('delivery::filament.drivers.phone'))->searchable(),
            TextColumn::make('status')->label(__('delivery::filament.common.status'))->badge()->formatStateUsing(fn (string $state): string => __('delivery::filament.drivers.statuses.'.$state))->colors(['success' => 'idle', 'warning' => 'assigned', 'info' => 'delivering', 'gray' => 'offline']),
            IconColumn::make('is_active')->label(__('delivery::filament.common.active'))->boolean()->sortable(),
        ])->recordActions([EditAction::make(), DeleteAction::make()])->emptyStateActions([CreateAction::make()]);
    }
}
