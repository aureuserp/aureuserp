<?php

declare(strict_types=1);

namespace Webkul\Delivery\Filament\Resources\DriverResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class DriverForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('delivery::filament.drivers.section'))->columns(2)->schema([
                Select::make('company_id')->label(__('delivery::filament.common.company'))->relationship('company', 'name')->searchable()->preload()->required(),
                TextInput::make('name')->label(__('delivery::filament.drivers.name'))->required()->maxLength(255),
                TextInput::make('phone')->label(__('delivery::filament.drivers.phone'))->tel()->maxLength(50),
                TextInput::make('external_reference')->label(__('delivery::filament.drivers.external_reference'))->maxLength(100),
                Select::make('status')->label(__('delivery::filament.common.status'))->options(__('delivery::filament.drivers.statuses'))->default('idle')->required(),
                Toggle::make('is_active')->label(__('delivery::filament.common.active'))->default(true),
            ]),
        ]);
    }
}
