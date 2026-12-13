<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources\OrderTypeResource\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class OrderTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('restaurant-pos::filament.order_type_form.sections.info'))->columns(2)->schema([
                TextInput::make('name')->label(__('restaurant-pos::filament.order_type_form.fields.name'))->required()->maxLength(255),
                TextInput::make('code')->label(__('restaurant-pos::filament.order_type_form.fields.code'))->required()->unique(ignoreRecord: true)->maxLength(50),
                TextInput::make('name_ar')->label(__('restaurant-pos::filament.order_type_form.fields.name_ar'))->maxLength(255),
                TextInput::make('name_en')->label(__('restaurant-pos::filament.order_type_form.fields.name_en'))->maxLength(255),
                TextInput::make('sort_order')->label(__('restaurant-pos::filament.order_type_form.fields.sort_order'))->numeric()->default(0),
                ColorPicker::make('color')->label(__('restaurant-pos::filament.order_type_form.fields.color')),
            ]),
            Section::make(__('restaurant-pos::filament.order_type_form.sections.rules'))->columns(2)->schema([
                Toggle::make('is_active')->label(__('restaurant-pos::filament.order_type_form.fields.active'))->default(true),
                Toggle::make('requires_table')->label(__('restaurant-pos::filament.order_type_form.fields.requires_table'))->default(false),
                Toggle::make('requires_customer')->label(__('restaurant-pos::filament.order_type_form.fields.requires_customer'))->default(false),
                Toggle::make('requires_delivery_address')->label(__('restaurant-pos::filament.order_type_form.fields.requires_delivery_address'))->default(false),
            ]),
            Section::make(__('restaurant-pos::filament.order_type_form.sections.customer_notifications'))->columns(2)->schema([
                Toggle::make('customer_tracking_enabled')->label(__('restaurant-pos::filament.order_type_form.fields.customer_tracking_enabled'))->live(),
                Toggle::make('customer_whatsapp_enabled')->label(__('restaurant-pos::filament.order_type_form.fields.customer_whatsapp_enabled'))->visible(fn ($get): bool => (bool) $get('customer_tracking_enabled')),
                Select::make('customer_notification_statuses')->label(__('restaurant-pos::filament.order_type_form.fields.notification_statuses'))->multiple()->options(__('restaurant-pos::filament.tracking.statuses'))->default(['received', 'preparing', 'ready_for_pickup', 'dispatched', 'delivered'])->visible(fn ($get): bool => (bool) $get('customer_tracking_enabled')),
            ]),
        ]);
    }
}
