<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Webkul\RestaurantPos\Filament\Resources\OrderTypeResource\Pages\ManageOrderTypes;
use Webkul\RestaurantPos\Filament\Resources\OrderTypeResource\Schemas\OrderTypeForm;
use Webkul\RestaurantPos\Filament\Resources\OrderTypeResource\Tables\OrderTypesTable;
use Webkul\RestaurantPos\Models\OrderType;
use Webkul\Support\Enums\NavigationGroup;

class OrderTypeResource extends Resource
{
    protected static ?string $model = OrderType::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-tag';

    protected static ?int $navigationSort = 15;

    public static function getNavigationLabel(): string
    {
        return __('admin.plugins.restaurant_pos.order_types');
    }

    public static function getModelLabel(): string
    {
        return __('admin.plugins.restaurant_pos.order_type');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.plugins.restaurant_pos.order_types');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantPos;
    }

    public static function form(Schema $schema): Schema
    {
        return OrderTypeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OrderTypesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageOrderTypes::route('/'),
        ];
    }
}
