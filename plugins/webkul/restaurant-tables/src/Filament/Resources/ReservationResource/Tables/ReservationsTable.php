<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources\ReservationResource\Tables;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Webkul\RestaurantTables\Actions\SaveReservation;

class ReservationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('uuid')->label(__('restaurant-tables::filament.resources.reservation.fields.reference'))->limit(12)->copyable()->searchable(),
                TextColumn::make('company.name')->label(__('restaurant-tables::filament.resources.reservation.fields.company'))->sortable(),
                TextColumn::make('guest_name')->label(__('restaurant-tables::filament.resources.reservation.fields.guest_name'))->sortable()->searchable(),
                TextColumn::make('guest_phone')->label(__('restaurant-tables::filament.resources.reservation.fields.guest_phone'))->searchable(),
                TextColumn::make('party_size')->label(__('restaurant-tables::filament.resources.reservation.fields.party_size'))->badge(),
                TextColumn::make('table.name')->label(__('restaurant-tables::filament.resources.reservation.fields.table'))->badge()->placeholder(__('restaurant-tables::filament.common.not_assigned')),
                TextColumn::make('starts_at')->label(__('restaurant-tables::filament.resources.reservation.fields.starts_at'))->dateTime()->sortable(),
                TextColumn::make('status')
                    ->label(__('restaurant-tables::filament.resources.reservation.fields.status'))
                    ->formatStateUsing(fn (string $state): string => __("restaurant-tables::filament.resources.reservation.status.{$state}"))
                    ->badge()
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'confirmed',
                        'info'    => 'seated',
                        'danger'  => 'cancelled',
                    ]),
                TextColumn::make('deposit_amount')->label(__('restaurant-tables::filament.resources.reservation.fields.deposit_amount'))->money(),
            ])
            ->filters([
                SelectFilter::make('company')->label(__('restaurant-tables::filament.resources.reservation.fields.company'))->relationship('company', 'name'),
                SelectFilter::make('status')->label(__('restaurant-tables::filament.resources.reservation.fields.status'))
                    ->options(__('restaurant-tables::filament.resources.reservation.status')),
            ])
            ->recordActions([
                EditAction::make()->using(fn ($record, array $data) => app(SaveReservation::class)->execute($data, $record)),
                DeleteAction::make(),
            ])
            ->emptyStateActions([
                CreateAction::make()->using(fn (array $data) => app(SaveReservation::class)->execute($data)),
            ]);
    }
}
