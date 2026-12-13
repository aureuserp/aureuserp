<?php

declare(strict_types=1);

namespace Webkul\Shifts\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Webkul\Shifts\Filament\Resources\VaultResource\Pages\ManageVaults;
use Webkul\Shifts\Filament\Resources\VaultResource\Schemas\VaultForm;
use Webkul\Shifts\Filament\Resources\VaultResource\Tables\VaultsTable;
use Webkul\Shifts\Models\Vault;
use Webkul\Support\Enums\NavigationGroup;

class VaultResource extends Resource
{
    protected static ?string $model = Vault::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-building-library';

    protected static ?int $navigationSort = 2;

    public static function getNavigationLabel(): string
    {
        return __('shifts::filament.resources.vault.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('shifts::filament.resources.vault.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('shifts::filament.resources.vault.plural_model_label');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::Shifts;
    }

    public static function form(Schema $schema): Schema
    {
        return VaultForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VaultsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageVaults::route('/'),
        ];
    }
}
