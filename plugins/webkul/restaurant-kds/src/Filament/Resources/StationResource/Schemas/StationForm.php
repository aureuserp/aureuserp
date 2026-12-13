<?php

declare(strict_types=1);

namespace Webkul\RestaurantKds\Filament\Resources\StationResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Webkul\Product\Models\Category;
use Webkul\Product\Models\Product;
use Webkul\RestaurantPos\Models\OrderType;
use Webkul\Support\Filament\Forms\Components\Repeater;

class StationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('restaurant-kds::filament.stations.form.details'))
                ->columns(2)
                ->schema([
                    Select::make('profile_id')
                        ->label(__('restaurant-kds::filament.stations.form.profile'))
                        ->relationship('profile', 'name')
                        ->searchable()
                        ->preload()
                        ->required(),
                    TextInput::make('name')->label(__('restaurant-kds::filament.stations.form.name'))->required()->maxLength(255),
                    TextInput::make('code')
                        ->label(__('restaurant-kds::filament.stations.form.code'))
                        ->required()
                        ->regex('/^[a-z0-9][a-z0-9-]*$/')
                        ->helperText(__('restaurant-kds::filament.stations.form.code_help')),
                    Select::make('display_mode')
                        ->label(__('restaurant-kds::filament.stations.form.display_mode'))
                        ->options([
                            'station' => __('restaurant-kds::filament.stations.form.station'),
                            'expo'    => __('restaurant-kds::filament.stations.form.expo'),
                        ])
                        ->default('station')
                        ->required(),
                    TextInput::make('target_seconds')
                        ->label(__('restaurant-kds::filament.stations.form.target_seconds'))
                        ->numeric()->minValue(1)->default(600)->required(),
                    TextInput::make('settings.printer_ip')
                        ->label(__('restaurant-kds::filament.stations.form.printer_ip'))
                        ->placeholder('192.168.1.50'),
                    TextInput::make('settings.fallback_printer_ip')
                        ->label(__('restaurant-kds::filament.stations.form.fallback_printer_ip'))
                        ->maxLength(253)
                        ->regex('/^[a-zA-Z0-9.:-]+$/'),
                    TextInput::make('sort')->label(__('restaurant-kds::filament.stations.form.sort'))->numeric()->minValue(0)->default(0),
                    Toggle::make('is_active')->label(__('restaurant-kds::filament.stations.form.active'))->default(true),
                ]),
            Section::make(__('restaurant-kds::filament.stations.form.routing'))
                ->description(__('restaurant-kds::filament.stations.form.routing_help'))
                ->schema([
                    Repeater::make('routingRules')
                        ->relationship('routingRules')
                        ->addActionLabel(__('restaurant-kds::filament.stations.form.add_route'))
                        ->columns(3)
                        ->schema([
                            Select::make('product_category_id')
                                ->label(__('restaurant-kds::filament.stations.form.category'))
                                ->options(fn (): array => Category::query()->orderBy('name')->pluck('name', 'id')->all())
                                ->searchable()->preload()->live()
                                ->disabled(fn (Get $get): bool => filled($get('product_id')))
                                ->requiredWithout('product_id'),
                            Select::make('product_id')
                                ->label(__('restaurant-kds::filament.stations.form.product'))
                                ->options(fn (): array => Product::query()->where('enable_sales', true)->orderBy('name')->pluck('name', 'id')->all())
                                ->searchable()->preload()->live()
                                ->disabled(fn (Get $get): bool => filled($get('product_category_id')))
                                ->requiredWithout('product_category_id'),
                            Select::make('order_type')
                                ->label(__('restaurant-kds::filament.stations.form.order_type'))
                                ->options(fn (): array => OrderType::query()->where('is_active', true)->orderBy('sort_order')->pluck('name', 'code')->all())
                                ->searchable()->preload(),
                            TextInput::make('priority')->label(__('restaurant-kds::filament.stations.form.priority'))->numeric()->minValue(0)->default(0),
                            Toggle::make('is_active')->label(__('restaurant-kds::filament.stations.form.active'))->default(true),
                        ]),
                ]),
        ]);
    }
}
