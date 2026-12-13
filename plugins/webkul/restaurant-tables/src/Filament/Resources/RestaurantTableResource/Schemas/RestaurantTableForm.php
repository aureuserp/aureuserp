<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources\RestaurantTableResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class RestaurantTableForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('restaurant-tables::filament.resources.table.form.section'))->columns(2)->schema([
                Select::make('floor_id')->label(__('restaurant-tables::filament.resources.table.fields.floor'))->relationship('floor', 'name')->searchable()->preload()->required(),
                TextInput::make('name')->label(__('restaurant-tables::filament.resources.table.fields.name'))->required()->maxLength(255),
                TextInput::make('capacity')->label(__('restaurant-tables::filament.resources.table.fields.capacity'))->numeric()->minValue(1)->default(1)->required(),
                Select::make('shape')->label(__('restaurant-tables::filament.resources.table.fields.shape'))->options([
                    'square'    => __('restaurant-tables::filament.resources.table.shapes.square'),
                    'round'     => __('restaurant-tables::filament.resources.table.shapes.round'),
                    'rectangle' => __('restaurant-tables::filament.resources.table.shapes.rectangle'),
                ])->default('square')->required(),
                Toggle::make('is_active')->label(__('restaurant-tables::filament.resources.table.fields.is_active'))->default(true),
            ]),
        ]);
    }
}
