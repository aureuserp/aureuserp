<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Webkul\RestaurantTables\Filament\Resources\RestaurantTableResource\Pages\ManageRestaurantTables;
use Webkul\RestaurantTables\Filament\Resources\RestaurantTableResource\Schemas\RestaurantTableForm;
use Webkul\RestaurantTables\Filament\Resources\RestaurantTableResource\Tables\RestaurantTablesTable;
use Webkul\RestaurantTables\Models\RestaurantTable;
use Webkul\Support\Enums\NavigationGroup;

class RestaurantTableResource extends Resource
{
    protected static ?string $model = RestaurantTable::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-table-cells';

    protected static ?int $navigationSort = 2;

    public static function getNavigationLabel(): string
    {
        return __('restaurant-tables::filament.resources.table.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('restaurant-tables::filament.resources.table.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('restaurant-tables::filament.resources.table.plural_model_label');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantTables;
    }

    public static function form(Schema $schema): Schema
    {
        return RestaurantTableForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return RestaurantTablesTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageRestaurantTables::route('/')];
    }
}
