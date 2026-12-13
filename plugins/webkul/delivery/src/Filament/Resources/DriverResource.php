<?php

declare(strict_types=1);

namespace Webkul\Delivery\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Webkul\Delivery\Filament\Resources\DriverResource\Pages\ManageDrivers;
use Webkul\Delivery\Filament\Resources\DriverResource\Schemas\DriverForm;
use Webkul\Delivery\Filament\Resources\DriverResource\Tables\DriversTable;
use Webkul\Delivery\Models\Driver;
use Webkul\Support\Enums\NavigationGroup;

class DriverResource extends Resource
{
    protected static ?string $model = Driver::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __('admin.plugins.delivery.drivers');
    }

    public static function getModelLabel(): string
    {
        return __('admin.plugins.delivery.driver');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::Delivery;
    }

    public static function form(Schema $schema): Schema
    {
        return DriverForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return DriversTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageDrivers::route('/')];
    }
}
