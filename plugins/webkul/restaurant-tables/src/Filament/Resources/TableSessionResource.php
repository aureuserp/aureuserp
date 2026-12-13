<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Webkul\RestaurantTables\Filament\Resources\TableSessionResource\Pages\ListTableSessions;
use Webkul\RestaurantTables\Models\TableSessionProjection;
use Webkul\Support\Enums\NavigationGroup;

class TableSessionResource extends Resource
{
    protected static ?string $model = TableSessionProjection::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?int $navigationSort = 3;

    public static function getNavigationLabel(): string
    {
        return __('restaurant-tables::filament.resources.session.navigation_label');
    }

    public static function getModelLabel(): string
    {
        return __('restaurant-tables::filament.resources.session.model_label');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantTables;
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('table.name')->label(__('restaurant-tables::filament.resources.session.fields.table'))->searchable()->sortable(),
            TextColumn::make('table.floor.name')->label(__('restaurant-tables::filament.resources.session.fields.floor'))->sortable(),
            TextColumn::make('status')->label(__('restaurant-tables::filament.resources.session.fields.status'))->formatStateUsing(fn (string $state): string => __('restaurant-tables::filament.resources.session.status.'.$state))->badge(),
            TextColumn::make('guest_count')->label(__('restaurant-tables::filament.resources.session.fields.guests'))->numeric()->sortable(),
            TextColumn::make('payload.reservation_conflict')->label(__('restaurant-tables::filament.resources.reservation.fields.reference'))
                ->formatStateUsing(fn ($state): string => $state ? __('restaurant-tables::filament.resources.reservation.errors.seating_conflict') : '')
                ->badge()->color('warning')->placeholder('—'),
            TextColumn::make('waiter_reference')->label(__('restaurant-tables::filament.resources.session.fields.waiter'))->placeholder('—')->searchable(),
            TextColumn::make('edge_order_id')->label(__('restaurant-tables::filament.resources.session.fields.order'))->copyable()->placeholder('—')->toggleable(),
            TextColumn::make('version')->label(__('restaurant-tables::filament.resources.session.fields.version'))->numeric()->sortable()->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('source_updated_at')->label(__('restaurant-tables::filament.resources.session.fields.source_updated_at'))->dateTime()->sortable(),
            TextColumn::make('last_synced_at')->label(__('restaurant-tables::filament.resources.session.fields.last_synced_at'))->dateTime()->sortable(),
        ])->filters([
            SelectFilter::make('status')->label(__('restaurant-tables::filament.resources.session.fields.status'))->options([
                'seated'   => __('restaurant-tables::filament.resources.session.status.seated'),
                'ordering' => __('restaurant-tables::filament.resources.session.status.ordering'),
                'served'   => __('restaurant-tables::filament.resources.session.status.served'),
                'departed' => __('restaurant-tables::filament.resources.session.status.departed'),
                'cleaning' => __('restaurant-tables::filament.resources.session.status.cleaning'),
                'closed'   => __('restaurant-tables::filament.resources.session.status.closed'),
                'merged'   => __('restaurant-tables::filament.resources.session.status.merged'),
            ]),
        ])->defaultSort('source_updated_at', 'desc');
    }

    public static function getPages(): array
    {
        return ['index' => ListTableSessions::route('/')];
    }
}
