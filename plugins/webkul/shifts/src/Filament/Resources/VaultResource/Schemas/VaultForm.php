<?php

declare(strict_types=1);

namespace Webkul\Shifts\Filament\Resources\VaultResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VaultForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('shifts::filament.resources.vault.form.sections.details'))
                ->columns(2)
                ->schema([
                    Select::make('company_id')
                        ->label(__('shifts::filament.resources.vault.form.fields.company'))
                        ->relationship('company', 'name')
                        ->searchable()
                        ->preload(),
                    TextInput::make('name')
                        ->label(__('shifts::filament.resources.vault.form.fields.name'))
                        ->required()
                        ->maxLength(255),
                    TextInput::make('code')
                        ->label(__('shifts::filament.resources.vault.form.fields.code'))
                        ->maxLength(50),
                    Select::make('type')
                        ->label(__('shifts::filament.resources.vault.form.fields.type'))
                        ->options([
                            'CASH_DRAWER' => __('shifts::filament.resources.vault.types.cash_drawer'),
                            'SAFE'        => __('shifts::filament.resources.vault.types.safe'),
                        ])
                        ->default('CASH_DRAWER')
                        ->required(),
                    Toggle::make('is_active')
                        ->label(__('shifts::filament.resources.vault.form.fields.is_active'))
                        ->default(true),
                    Textarea::make('description')
                        ->label(__('shifts::filament.resources.vault.form.fields.description'))
                        ->columnSpanFull(),
                ]),
        ]);
    }
}
