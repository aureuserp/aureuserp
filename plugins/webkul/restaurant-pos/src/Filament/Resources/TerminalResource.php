<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Webkul\RestaurantPos\Filament\Resources\TerminalResource\Pages\ManageTerminals;
use Webkul\RestaurantPos\Filament\Resources\TerminalResource\Schemas\TerminalForm;
use Webkul\RestaurantPos\Filament\Resources\TerminalResource\Tables\TerminalsTable;
use Webkul\RestaurantPos\Models\Terminal;
use Webkul\Support\Enums\NavigationGroup;

class TerminalResource extends Resource
{
    protected static ?string $model = Terminal::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-computer-desktop';

    protected static ?int $navigationSort = 16;

    public static function getNavigationLabel(): string
    {
        return __('admin.plugins.restaurant_pos.terminals');
    }

    public static function getModelLabel(): string
    {
        return __('admin.plugins.restaurant_pos.terminal');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantPos;
    }

    public static function form(Schema $schema): Schema
    {
        return TerminalForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TerminalsTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageTerminals::route('/')];
    }
}
