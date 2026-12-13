<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources\ReservationResource\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Webkul\Support\Services\CompanyContext;

class ReservationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('restaurant-tables::filament.resources.reservation.form.section'))
                ->columns(2)
                ->schema([
                    Select::make('company_id')
                        ->label(__('restaurant-tables::filament.resources.reservation.fields.company'))
                        ->relationship('company', 'name', modifyQueryUsing: fn ($query) => $query->whereKey(app(CompanyContext::class)->activeIds()))->searchable()->preload()->required(),
                    TextInput::make('guest_name')
                        ->label(__('restaurant-tables::filament.resources.reservation.fields.guest_name'))
                        ->required()
                        ->maxLength(255),
                    TextInput::make('guest_phone')
                        ->label(__('restaurant-tables::filament.resources.reservation.fields.guest_phone'))
                        ->tel()
                        ->maxLength(50),
                    TextInput::make('party_size')
                        ->label(__('restaurant-tables::filament.resources.reservation.fields.party_size'))
                        ->integer()
                        ->minValue(1)
                        ->maxValue(1000)
                        ->default(2)
                        ->required(),
                    Select::make('table_id')
                        ->label(__('restaurant-tables::filament.resources.reservation.fields.table'))
                        ->relationship('table', 'name', modifyQueryUsing: fn ($query) => $query->whereHas('floor', fn ($floor) => $floor->whereIn('company_id', app(CompanyContext::class)->activeIds())))
                        ->searchable()
                        ->preload(),
                    DateTimePicker::make('starts_at')
                        ->label(__('restaurant-tables::filament.resources.reservation.fields.starts_at'))
                        ->required(),
                    DateTimePicker::make('ends_at')
                        ->label(__('restaurant-tables::filament.resources.reservation.fields.ends_at'))
                        ->required()
                        ->after('starts_at'),
                    Select::make('status')
                        ->label(__('restaurant-tables::filament.resources.reservation.fields.status'))
                        ->options([
                            'pending'   => __('restaurant-tables::filament.resources.reservation.status.pending'),
                            'confirmed' => __('restaurant-tables::filament.resources.reservation.status.confirmed'),
                            'seated'    => __('restaurant-tables::filament.resources.reservation.status.seated'),
                            'cancelled' => __('restaurant-tables::filament.resources.reservation.status.cancelled'),
                            'completed' => __('restaurant-tables::filament.resources.reservation.status.completed'),
                            'no_show'   => __('restaurant-tables::filament.resources.reservation.status.no_show'),
                        ])
                        ->default('pending')
                        ->required(),
                    TextInput::make('deposit_amount')
                        ->label(__('restaurant-tables::filament.resources.reservation.fields.deposit_amount'))
                        ->numeric()
                        ->prefix(config('app.currency', '$')),
                    Textarea::make('notes')
                        ->label(__('restaurant-tables::filament.resources.reservation.fields.notes'))
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
