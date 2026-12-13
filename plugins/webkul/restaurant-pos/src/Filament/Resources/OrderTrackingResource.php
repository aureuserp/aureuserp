<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources;

use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Webkul\RestaurantPos\Filament\Resources\OrderTrackingResource\Pages\ListOrderTrackings;
use Webkul\RestaurantPos\Models\OrderTracking;
use Webkul\Security\Models\User;
use Webkul\Support\Enums\NavigationGroup;

class OrderTrackingResource extends Resource
{
    protected static ?string $model = OrderTracking::class;

    public static function getNavigationLabel(): string
    {
        return __('restaurant-pos::filament.tracking_admin.title');
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        return NavigationGroup::RestaurantPos;
    }

    public static function canViewAny(): bool
    {
        $user = Filament::auth()->user();

        return $user instanceof User && ($user->is_default || $user->can('view_any_restaurant_pos_order_type'));
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $user = Filament::auth()->user();
        if (! $user instanceof User) {
            return $query->whereRaw('1 = 0');
        }

        return $query->when(! $user->is_default, fn (Builder $query): Builder => $query
            ->whereIn('company_id', $user->allowedCompanies()->select('companies.id')));
    }

    public static function table(Table $table): Table
    {
        return $table->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount([
            'events as whatsapp_sent_count'   => fn (Builder $events): Builder => $events->reorder()->whereNotNull('notified_at'),
            'events as whatsapp_failed_count' => fn (Builder $events): Builder => $events->reorder()->whereNull('notified_at')->whereNotNull('notification_error'),
        ]))->columns([
            TextColumn::make('order_number')->label(__('restaurant-pos::filament.tracking_admin.order'))->searchable()->copyable(),
            TextColumn::make('company.name')->label(__('restaurant-pos::filament.common.company'))->sortable(),
            TextColumn::make('status')->label(__('restaurant-pos::filament.tracking_admin.status'))->badge()
                ->formatStateUsing(fn (string $state): string => __('restaurant-pos::filament.tracking.statuses.'.$state)),
            TextColumn::make('whatsapp_sent_count')->label(__('restaurant-pos::filament.tracking_admin.sent'))->numeric()->sortable(),
            TextColumn::make('whatsapp_failed_count')->label(__('restaurant-pos::filament.tracking_admin.failed'))->numeric()->sortable(),
            TextColumn::make('expires_at')->label(__('restaurant-pos::filament.tracking_admin.expiry'))->dateTime()->sortable(),
        ])->recordActions([
            Action::make('revokeLink')->label(__('restaurant-pos::filament.tracking_admin.revoke'))->color('danger')->requiresConfirmation()
                ->authorize(fn (): bool => self::canRevoke())
                ->visible(fn (OrderTracking $record): bool => $record->expires_at === null || $record->expires_at->isFuture())
                ->action(fn (OrderTracking $record): int => self::getEloquentQuery()->whereKey($record->getKey())
                    ->where(fn (Builder $query): Builder => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
                    ->update(['expires_at' => now()])),
        ])->defaultSort('source_updated_at', 'desc');
    }

    private static function canRevoke(): bool
    {
        $user = Filament::auth()->user();

        return $user instanceof User && ($user->is_default || $user->can('update_restaurant_pos_order_type'));
    }

    public static function getPages(): array
    {
        return ['index' => ListOrderTrackings::route('/')];
    }
}
