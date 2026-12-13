<?php

declare(strict_types=1);

namespace Webkul\RestaurantKds\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Webkul\RestaurantKds\Filament\Resources\StationResource\Pages\ManageStations;
use Webkul\RestaurantKds\Filament\Resources\StationResource\Schemas\StationForm;
use Webkul\RestaurantKds\Filament\Resources\StationResource\Tables\StationsTable;
use Webkul\RestaurantKds\Models\Station;
use Webkul\Support\Enums\NavigationGroup;

class StationResource extends Resource
{
    protected static ?string $model = Station::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-tv';

    protected static ?int $navigationSort = 20;

    public static function getNavigationLabel(): string
    {
        return __('admin.plugins.restaurant_kds.stations');
    }

    public static function getModelLabel(): string
    {
        return __('admin.plugins.restaurant_kds.station');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.plugins.restaurant_kds.stations');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantKds;
    }

    public static function form(Schema $schema): Schema
    {
        return StationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return StationsTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageStations::route('/')];
    }
}
