<?php

namespace Webkul\RestaurantPos\Filament\Resources\Profiles;

use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Webkul\RestaurantPos\Filament\Resources\Profiles\Pages\ManageProfiles;
use Webkul\RestaurantPos\Filament\Resources\Profiles\Schemas\ProfileForm;
use Webkul\RestaurantPos\Filament\Resources\Profiles\Tables\ProfilesTable;
use Webkul\RestaurantPos\Models\Profile;
use Webkul\Support\Enums\NavigationGroup;

class ProfileResource extends Resource
{
    protected static ?string $model = Profile::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __('restaurant-pos::filament.profiles.navigation');
    }

    public static function getModelLabel(): string
    {
        return __('restaurant-pos::filament.profiles.model');
    }

    public static function getPluralModelLabel(): string
    {
        return __('restaurant-pos::filament.profiles.navigation');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantPos;
    }

    public static function form(Schema $schema): Schema
    {
        return ProfileForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProfilesTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageProfiles::route('/'),
        ];
    }
}
