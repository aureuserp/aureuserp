<?php

declare(strict_types=1);

namespace Webkul\Shifts\Filament\Resources\ShiftResource\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ShiftsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('shift_number')
                    ->label(__('shifts::filament.resources.shift.table.columns.shift_number'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('company.name')
                    ->label(__('shifts::filament.resources.shift.table.columns.company'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('user.name')
                    ->label(__('shifts::filament.resources.shift.table.columns.user'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('vault.name')
                    ->label(__('shifts::filament.resources.shift.table.columns.vault'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('opening_float')
                    ->label(__('shifts::filament.resources.shift.table.columns.opening_float'))
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('shifts::filament.resources.shift.table.columns.status'))
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'OPEN'   => 'success',
                        'CLOSED' => 'gray',
                        default  => 'warning',
                    })
                    ->sortable(),
                TextColumn::make('opened_at')
                    ->label(__('shifts::filament.resources.shift.table.columns.opened_at'))
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('closed_at')
                    ->label(__('shifts::filament.resources.shift.table.columns.closed_at'))
                    ->dateTime()
                    ->placeholder('—')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(__('shifts::filament.resources.shift.table.filters.status.label'))
                    ->options([
                        'OPEN'   => __('shifts::filament.resources.shift.status.open'),
                        'CLOSED' => __('shifts::filament.resources.shift.status.closed'),
                    ]),
            ])
            ->defaultSort('opened_at', 'desc');
    }
}
