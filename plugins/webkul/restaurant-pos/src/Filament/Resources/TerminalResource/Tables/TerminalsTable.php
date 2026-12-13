<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources\TerminalResource\Tables;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TerminalsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('company.name')->label('Branch')->sortable()->searchable(),
                TextColumn::make('code')->badge()->sortable()->searchable(),
                TextColumn::make('name')->sortable()->searchable(),
                TextColumn::make('edgeDevice.name')->label('Edge server')->placeholder('Any server in branch'),
                TextColumn::make('order_type_codes')->label('Order types')->badge(),
                TextColumn::make('source_channels')->label('Sources')->badge(),
                TextColumn::make('users_count')->counts('users')->label('Users')->badge(),
                IconColumn::make('requires_user_assignment')->boolean()->label('Restricted'),
                IconColumn::make('is_active')->boolean()->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->emptyStateActions([CreateAction::make()]);
    }
}
