<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources\ScheduledOrderResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ManageRecords;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Webkul\RestaurantPos\Actions\ScheduleOrder;
use Webkul\RestaurantPos\Filament\Resources\ScheduledOrderResource;
use Webkul\RestaurantPos\Models\OrderType;
use Webkul\RestaurantPos\Models\Profile;
use Webkul\RestaurantPos\Models\ScheduledOrder;
use Webkul\Support\Models\Company;

class ManageScheduledOrders extends ManageRecords
{
    protected static string $resource = ScheduledOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label(__('restaurant-pos::filament.scheduled_orders.actions.schedule'))->schema([Grid::make(2)->schema([
                Select::make('company_id')->label(__('restaurant-pos::filament.common.company'))->options(Company::query()->pluck('name', 'id'))->default(current_company_id())->required()->live()
                    ->afterStateUpdated(function (Set $set): void {
                        $set('profile_id', null);
                        $set('order_type_id', null);
                        $set('scheduled_at', null);
                    }),
                Select::make('profile_id')->label(__('restaurant-pos::filament.scheduling.profile'))
                    ->options(fn (Get $get) => Profile::query()->where('company_id', $get('company_id'))->where('is_active', true)->pluck('name', 'id'))
                    ->searchable()->live()
                    ->afterStateUpdated(fn (Set $set) => $set('scheduled_at', null)),
                Select::make('order_type_id')->label(__('restaurant-pos::filament.scheduled_orders.fields.order_type'))
                    ->options(fn (Get $get) => OrderType::query()->where('is_active', true)
                        ->where(fn ($query) => $query->whereNull('company_id')->orWhere('company_id', $get('company_id')))
                        ->pluck('name', 'id'))
                    ->required(),
                TextInput::make('customer_name')->label(__('restaurant-pos::filament.scheduled_orders.fields.customer'))->required()->maxLength(255),
                TextInput::make('customer_phone')->label(__('restaurant-pos::filament.scheduled_orders.fields.phone'))->tel()->maxLength(255),
                DateTimePicker::make('scheduled_at')->label(__('restaurant-pos::filament.scheduled_orders.fields.scheduled_at'))
                    ->timezone(fn (Get $get): string => (Profile::query()->find($get('profile_id'))?->settings['scheduling']['timezone'] ?? null) ?: config('app.timezone'))
                    ->seconds(false)->required()->minDate(now()),
                TextInput::make('release_minutes_before')->label(__('restaurant-pos::filament.scheduled_orders.fields.release_before'))->numeric()->minValue(0)->default(30)->required(),
                TagsInput::make('reminder_minutes')->label(__('restaurant-pos::filament.scheduled_orders.fields.reminders'))->default(['60', '30'])->reorderable(),
                TextInput::make('covers_count')->label(__('restaurant-pos::filament.scheduled_orders.fields.covers'))->numeric()->minValue(1),
                TextInput::make('total')->label(__('restaurant-pos::filament.scheduled_orders.fields.total'))->numeric()->minValue(0)->default(0)->required(),
                Textarea::make('notes')->label(__('restaurant-pos::filament.scheduled_orders.fields.notes'))->columnSpanFull(),
            ])])->using(fn (array $data): ScheduledOrder => app(ScheduleOrder::class)->execute($data)),
        ];
    }
}
