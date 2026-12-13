<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Tables\Table;
use Webkul\RestaurantPos\Filament\Resources\OrderTypeAssignmentResource\Pages\ManageOrderTypeAssignments;
use Webkul\RestaurantPos\Filament\Resources\OrderTypeAssignmentResource\Tables\OrderTypeAssignmentsTable;
use Webkul\RestaurantPos\Models\OrderTypeAssignment;
use Webkul\Support\Enums\NavigationGroup;

class OrderTypeAssignmentResource extends Resource
{
    protected static ?string $model = OrderTypeAssignment::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?int $navigationSort = 16;

    public static function getNavigationLabel(): string
    {
        return __('admin.plugins.restaurant_pos.order_type_assignments');
    }

    public static function getModelLabel(): string
    {
        return __('admin.plugins.restaurant_pos.order_type_assignment');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.plugins.restaurant_pos.order_type_assignments');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantPos;
    }

    public static function table(Table $table): Table
    {
        return OrderTypeAssignmentsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageOrderTypeAssignments::route('/'),
        ];
    }
}
