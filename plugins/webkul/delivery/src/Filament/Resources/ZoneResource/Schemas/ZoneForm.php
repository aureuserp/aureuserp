<?php

declare(strict_types=1);

namespace Webkul\Delivery\Filament\Resources\ZoneResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ZoneForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('delivery::filament.zones.section'))->columns(2)->schema([
                Select::make('company_id')->label(__('delivery::filament.common.company'))->relationship('company', 'name')->searchable()->preload()->required(),
                TextInput::make('name')->label(__('delivery::filament.zones.name'))->required()->maxLength(255),
                TextInput::make('delivery_fee')->label(__('delivery::filament.zones.delivery_fee'))->numeric()->default(0),
                TextInput::make('minimum_order')->label(__('delivery::filament.zones.minimum_order'))->numeric()->default(0),
                Toggle::make('is_active')->label(__('delivery::filament.common.active'))->default(true),
            ]),
        ]);
    }
}
