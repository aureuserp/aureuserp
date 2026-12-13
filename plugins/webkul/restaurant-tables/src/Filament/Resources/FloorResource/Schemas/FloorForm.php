<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources\FloorResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FloorForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('restaurant-tables::filament.resources.floor.form.section'))
                ->columns(2)
                ->schema([
                    Select::make('company_id')
                        ->label(__('restaurant-tables::filament.resources.floor.fields.company'))
                        ->relationship('company', 'name')
                        ->searchable()
                        ->preload(),
                    TextInput::make('code')
                        ->label(__('restaurant-tables::filament.resources.floor.fields.code'))
                        ->required()
                        ->maxLength(50),
                    TextInput::make('name')
                        ->label(__('restaurant-tables::filament.resources.floor.fields.name'))
                        ->required()
                        ->maxLength(255),
                    TextInput::make('sort')
                        ->label(__('restaurant-tables::filament.resources.floor.fields.sort'))
                        ->numeric()
                        ->default(0),
                    Toggle::make('is_active')
                        ->label(__('restaurant-tables::filament.resources.floor.fields.is_active'))
                        ->default(true),
                ]),
        ]);
    }
}
