<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources;

use App\Models\EdgeDevice;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Webkul\RestaurantPos\Filament\Resources\BranchSyncCenterResource\Pages\ManageBranchSyncCenter;
use Webkul\RestaurantPos\Filament\Resources\BranchSyncCenterResource\Tables\BranchSyncCenterTable;
use Webkul\Support\Enums\NavigationGroup;

class BranchSyncCenterResource extends Resource
{
    protected static ?string $model = EdgeDevice::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrow-path-rounded-square';

    protected static ?int $navigationSort = 5;

    public static function getNavigationLabel(): string
    {
        return __('admin.plugins.restaurant_pos.branch_sync_center');
    }

    public static function getModelLabel(): string
    {
        return __('admin.plugins.restaurant_pos.branch_edge');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.plugins.restaurant_pos.branch_sync_center');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantPos;
    }

    public static function table(Table $table): Table
    {
        return BranchSyncCenterTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageBranchSyncCenter::route('/')];
    }
}
