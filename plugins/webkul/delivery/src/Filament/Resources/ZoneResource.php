<?php

declare(strict_types=1);

namespace Webkul\Delivery\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Webkul\Delivery\Filament\Resources\ZoneResource\Pages\ManageZones;
use Webkul\Delivery\Filament\Resources\ZoneResource\Schemas\ZoneForm;
use Webkul\Delivery\Filament\Resources\ZoneResource\Tables\ZonesTable;
use Webkul\Delivery\Models\Zone;
use Webkul\Support\Enums\NavigationGroup;

class ZoneResource extends Resource
{
    protected static ?string $model = Zone::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-map-pin';

    protected static ?int $navigationSort = 2;

    public static function getNavigationLabel(): string
    {
        return __('admin.plugins.delivery.zones');
    }

    public static function getModelLabel(): string
    {
        return __('admin.plugins.delivery.zone');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::Delivery;
    }

    public static function form(Schema $schema): Schema
    {
        return ZoneForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ZonesTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageZones::route('/')];
    }
}
