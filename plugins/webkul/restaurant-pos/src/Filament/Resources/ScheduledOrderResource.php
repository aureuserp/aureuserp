<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources;

use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema as DatabaseSchema;
use Webkul\RestaurantPos\Filament\Resources\ScheduledOrderResource\Pages\ManageScheduledOrders;
use Webkul\RestaurantPos\Models\ScheduledOrder;
use Webkul\Support\Enums\NavigationGroup;

class ScheduledOrderResource extends Resource
{
    protected static ?string $model = ScheduledOrder::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static ?int $navigationSort = 6;

    public static function getNavigationLabel(): string
    {
        return __('restaurant-pos::filament.scheduled_orders.navigation');
    }

    public static function getModelLabel(): string
    {
        return __('restaurant-pos::filament.scheduled_orders.model');
    }

    public static function getPluralModelLabel(): string
    {
        return __('restaurant-pos::filament.scheduled_orders.navigation');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantPos;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('public_id')->label(__('restaurant-pos::filament.scheduled_orders.fields.reference'))->copyable()->limit(12),
            TextColumn::make('company.name')->label(__('restaurant-pos::filament.common.company'))->sortable(),
            TextColumn::make('profile.name')->label(__('restaurant-pos::filament.scheduling.profile'))->sortable(),
            TextColumn::make('customer_name')->label(__('restaurant-pos::filament.scheduled_orders.fields.customer'))->searchable(),
            TextColumn::make('customer_phone')->label(__('restaurant-pos::filament.scheduled_orders.fields.phone'))->searchable(),
            TextColumn::make('orderType.name')->label(__('restaurant-pos::filament.scheduled_orders.fields.order_type')),
            TextColumn::make('scheduled_at')->label(__('restaurant-pos::filament.scheduled_orders.fields.scheduled_at'))
                ->dateTime(timezone: fn (ScheduledOrder $record): string => ($record->profile?->settings['scheduling']['timezone'] ?? null) ?: config('app.timezone'))
                ->sortable(),
            TextColumn::make('status')->label(__('restaurant-pos::filament.scheduled_orders.fields.status'))->formatStateUsing(fn (string $state): string => __('restaurant-pos::filament.scheduled_orders.statuses.'.$state))->badge(),
            TextColumn::make('total')->label(__('restaurant-pos::filament.scheduled_orders.fields.total'))->numeric(decimalPlaces: 2),
        ])->filters([
            SelectFilter::make('status')->options(fn (): array => collect(['scheduled', 'released', 'accepted', 'rejected', 'cancelled'])->mapWithKeys(fn (string $status): array => [$status => __('restaurant-pos::filament.scheduled_orders.statuses.'.$status)])->all()),
        ])->recordActions([
            Action::make('cancel')->label(__('restaurant-pos::filament.scheduled_orders.actions.cancel'))->color('danger')->requiresConfirmation()
                ->visible(fn (ScheduledOrder $record): bool => $record->status === 'scheduled')
                ->action(function (ScheduledOrder $record): void {
                    $cancelled = DB::transaction(function () use ($record): int {
                        $cancelled = ScheduledOrder::query()->whereKey($record->getKey())
                            ->where('status', 'scheduled')->where('version', $record->version)
                            ->update(['status' => 'cancelled', 'cancelled_at' => now(), 'version' => $record->version + 1]);
                        $qrIntentId = $record->source_channel === 'online_qr' ? ($record->payload['qr_intent_public_id'] ?? null) : null;
                        if ($cancelled && $qrIntentId && DatabaseSchema::hasTable('qr_ordering_order_intents')) {
                            DB::table('qr_ordering_order_intents')->where('public_id', $qrIntentId)
                                ->where('status', 'scheduled')->update([
                                    'status'     => 'cancelled',
                                    'version'    => DB::raw('version + 1'),
                                    'updated_at' => now(),
                                ]);
                        }

                        return $cancelled;
                    }, 3);
                    if ($cancelled === 0) {
                        Notification::make()->warning()->title(__('restaurant-pos::filament.scheduling.already_updated'))->send();
                    }
                }),
        ])->defaultSort('scheduled_at');
    }

    public static function getPages(): array
    {
        return ['index' => ManageScheduledOrders::route('/')];
    }
}
