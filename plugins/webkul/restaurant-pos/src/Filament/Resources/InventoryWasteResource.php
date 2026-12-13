<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Webkul\RestaurantPos\Filament\Resources\InventoryWasteResource\Pages\ListInventoryWaste;
use Webkul\RestaurantPos\Models\RestaurantInventoryWaste;
use Webkul\Support\Enums\NavigationGroup;

class InventoryWasteResource extends Resource
{
    protected static ?string $model = RestaurantInventoryWaste::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-trash';

    protected static ?int $navigationSort = 5;

    public static function getNavigationLabel(): string
    {
        return __('restaurant-pos::filament.waste.navigation');
    }

    public static function getModelLabel(): string
    {
        return __('restaurant-pos::filament.waste.model');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantPos;
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('reference')->label(__('restaurant-pos::filament.waste.fields.reference'))->searchable()->placeholder('—'),
            TextColumn::make('product.name')->label(__('restaurant-pos::filament.common.product'))->searchable()->sortable(),
            TextColumn::make('quantity')->label(__('restaurant-pos::filament.common.quantity'))->numeric(decimalPlaces: 4)->sortable(),
            TextColumn::make('reason')->label(__('restaurant-pos::filament.waste.fields.reason'))->formatStateUsing(fn (string $state): string => __('restaurant-pos::filament.waste.reasons.'.$state))->badge(),
            TextColumn::make('cost_amount')->label(__('restaurant-pos::filament.waste.fields.cost'))->numeric(decimalPlaces: 2)->sortable(),
            TextColumn::make('logged_by')->label(__('restaurant-pos::filament.waste.fields.logged_by'))->placeholder('—'),
            TextColumn::make('approved_by')->label(__('restaurant-pos::filament.waste.fields.approved_by'))->placeholder('—'),
            TextColumn::make('created_at')->label(__('restaurant-pos::filament.common.created_at'))->dateTime()->sortable(),
        ])->filters([
            SelectFilter::make('reason')->label(__('restaurant-pos::filament.waste.fields.reason'))->options([
                'expired'      => __('restaurant-pos::filament.waste.reasons.expired'),
                'burned'       => __('restaurant-pos::filament.waste.reasons.burned'),
                'spilled'      => __('restaurant-pos::filament.waste.reasons.spilled'),
                'quality_fail' => __('restaurant-pos::filament.waste.reasons.quality_fail'),
                'prep_waste'   => __('restaurant-pos::filament.waste.reasons.prep_waste'),
            ]),
        ])->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListInventoryWaste::route('/')];
    }
}
