<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Webkul\RestaurantTables\Filament\Resources\ReservationResource\Pages\ManageReservations;
use Webkul\RestaurantTables\Filament\Resources\ReservationResource\Schemas\ReservationForm;
use Webkul\RestaurantTables\Filament\Resources\ReservationResource\Tables\ReservationsTable;
use Webkul\RestaurantTables\Models\Reservation;
use Webkul\Support\Enums\NavigationGroup;

class ReservationResource extends Resource
{
    protected static ?string $model = Reservation::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?int $navigationSort = 2;

    public static function getNavigationLabel(): string
    {
        return __('restaurant-tables::filament.resources.reservation.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('restaurant-tables::filament.resources.reservation.model_label');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantTables;
    }

    public static function form(Schema $schema): Schema
    {
        return ReservationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ReservationsTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageReservations::route('/')];
    }
}
