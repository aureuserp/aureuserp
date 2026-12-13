<?php

namespace Webkul\RestaurantPos\Filament\Resources\Profiles\Schemas;

use DateTimeZone;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProfileForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('restaurant-pos::filament.profiles.form.details'))
                    ->columns(2)
                    ->schema([
                        Select::make('company_id')
                            ->label(__('restaurant-pos::filament.profiles.fields.company'))
                            ->relationship('company', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('name')
                            ->label(__('restaurant-pos::filament.profiles.fields.name'))
                            ->required()
                            ->maxLength(255),
                        TextInput::make('code')
                            ->label(__('restaurant-pos::filament.profiles.fields.code'))
                            ->required()
                            ->regex('/^[a-z0-9][a-z0-9-]*$/')
                            ->unique(ignoreRecord: true)
                            ->maxLength(100),
                        Select::make('default_order_type')
                            ->label(__('restaurant-pos::filament.profiles.fields.default_order_type'))
                            ->options(self::orderTypes())
                            ->required(),
                        CheckboxList::make('enabled_order_types')
                            ->label(__('restaurant-pos::filament.profiles.fields.enabled_order_types'))
                            ->options(self::orderTypes())
                            ->columns(3)
                            ->required()
                            ->columnSpanFull(),
                        Toggle::make('is_active')
                            ->label(__('restaurant-pos::filament.profiles.fields.active'))
                            ->default(true),
                    ]),
                Section::make(__('restaurant-pos::filament.scheduling.title'))
                    ->columns(3)
                    ->schema([
                        TextInput::make('settings.scheduling.opens_at')
                            ->label(__('restaurant-pos::filament.scheduling.opens_at'))
                            ->placeholder('09:00')
                            ->rules(['nullable', 'date_format:H:i'])
                            ->requiredWith('settings.scheduling.closes_at'),
                        TextInput::make('settings.scheduling.closes_at')
                            ->label(__('restaurant-pos::filament.scheduling.closes_at'))
                            ->placeholder('23:00')
                            ->rules(['nullable', 'date_format:H:i'])
                            ->requiredWith('settings.scheduling.opens_at')
                            ->different('settings.scheduling.opens_at')
                            ->helperText(__('restaurant-pos::filament.scheduling.overnight')),
                        TextInput::make('settings.scheduling.capacity')
                            ->label(__('restaurant-pos::filament.scheduling.capacity'))
                            ->integer()
                            ->minValue(1)
                            ->maxValue(1000),
                        Select::make('settings.scheduling.timezone')
                            ->label(__('restaurant-pos::filament.scheduling.timezone'))
                            ->options(fn (): array => array_combine(DateTimeZone::listIdentifiers(), DateTimeZone::listIdentifiers()))
                            ->rules(['nullable', 'timezone'])
                            ->searchable(),
                        CheckboxList::make('settings.scheduling.working_days')
                            ->label(__('restaurant-pos::filament.scheduling.working_days'))
                            ->options(__('restaurant-pos::filament.scheduling.days'))
                            ->helperText(__('restaurant-pos::filament.scheduling.all_days'))
                            ->columns(4)
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    private static function orderTypes(): array
    {
        return [
            'dine_in'  => __('restaurant-pos::filament.order_types.dine_in'),
            'takeaway' => __('restaurant-pos::filament.order_types.takeaway'),
            'delivery' => __('restaurant-pos::filament.order_types.delivery'),
        ];
    }
}
