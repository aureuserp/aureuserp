<?php

declare(strict_types=1);

namespace Webkul\Shifts\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Tables\Table;
use Webkul\Shifts\Filament\Resources\ShiftResource\Pages\ManageShifts;
use Webkul\Shifts\Filament\Resources\ShiftResource\Tables\ShiftsTable;
use Webkul\Shifts\Models\Shift;
use Webkul\Support\Enums\NavigationGroup;

class ShiftResource extends Resource
{
    protected static ?string $model = Shift::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __('shifts::filament.resources.shift.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('shifts::filament.resources.shift.model_label');
    }

    public static function getPluralModelLabel(): string
    {
        return __('shifts::filament.resources.shift.plural_model_label');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::Shifts;
    }

    public static function table(Table $table): Table
    {
        return ShiftsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageShifts::route('/'),
        ];
    }
}
