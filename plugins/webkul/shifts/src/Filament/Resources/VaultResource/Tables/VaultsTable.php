<?php

declare(strict_types=1);

namespace Webkul\Shifts\Filament\Resources\VaultResource\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VaultsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('company.name')
                    ->label(__('shifts::filament.resources.vault.table.columns.company'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('name')
                    ->label(__('shifts::filament.resources.vault.table.columns.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('code')
                    ->label(__('shifts::filament.resources.vault.table.columns.code'))
                    ->badge()
                    ->searchable(),
                TextColumn::make('type')
                    ->label(__('shifts::filament.resources.vault.table.columns.type'))
                    ->badge()
                    ->sortable(),
                TextColumn::make('shifts_count')
                    ->counts('shifts')
                    ->label(__('shifts::filament.resources.vault.table.columns.shifts_count'))
                    ->badge()
                    ->color('info'),
                IconColumn::make('is_active')
                    ->label(__('shifts::filament.resources.vault.table.columns.is_active'))
                    ->boolean()
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->defaultSort('name');
    }
}
