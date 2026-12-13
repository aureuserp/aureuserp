<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Webkul\RestaurantTables\Filament\Resources\FloorResource\Pages\ManageFloors;
use Webkul\RestaurantTables\Filament\Resources\FloorResource\Schemas\FloorForm;
use Webkul\RestaurantTables\Filament\Resources\FloorResource\Tables\FloorsTable;
use Webkul\RestaurantTables\Models\Floor;
use Webkul\Support\Enums\NavigationGroup;

class FloorResource extends Resource
{
    protected static ?string $model = Floor::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __('restaurant-tables::filament.resources.floor.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('restaurant-tables::filament.resources.floor.model_label');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantTables;
    }

    public static function form(Schema $schema): Schema
    {
        return FloorForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FloorsTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageFloors::route('/')];
    }
}
