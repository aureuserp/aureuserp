<?php

declare(strict_types=1);

namespace Webkul\RestaurantTables\Filament\Resources\RestaurantTableResource\Pages;

use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ManageRecords;
use Illuminate\Support\Facades\DB;
use Webkul\RestaurantTables\Filament\Resources\RestaurantTableResource;
use Webkul\RestaurantTables\Models\Floor;
use Webkul\RestaurantTables\Models\RestaurantTable;

class ManageRestaurantTables extends ManageRecords
{
    protected static string $resource = RestaurantTableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
            Action::make('createMultipleTables')
                ->label(__('restaurant-tables::filament.resources.table.bulk.action'))
                ->icon('heroicon-o-squares-plus')
                ->schema([
                    Select::make('floor_id')
                        ->label(__('restaurant-tables::filament.resources.table.fields.floor'))
                        ->options(fn (): array => Floor::query()->where('is_active', true)->orderBy('sort')->pluck('name', 'id')->all())
                        ->searchable()
                        ->preload()
                        ->required(),
                    TextInput::make('name_prefix')
                        ->label(__('restaurant-tables::filament.resources.table.bulk.name_prefix'))
                        ->default(__('restaurant-tables::filament.resources.table.bulk.default_prefix'))
                        ->required()
                        ->maxLength(200),
                    TextInput::make('start_number')
                        ->label(__('restaurant-tables::filament.resources.table.bulk.start_number'))
                        ->numeric()
                        ->minValue(1)
                        ->default(1)
                        ->required(),
                    TextInput::make('quantity')
                        ->label(__('restaurant-tables::filament.resources.table.bulk.quantity'))
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(100)
                        ->default(5)
                        ->required(),
                    TextInput::make('capacity')
                        ->label(__('restaurant-tables::filament.resources.table.fields.capacity'))
                        ->numeric()
                        ->minValue(1)
                        ->maxValue(1000)
                        ->default(4)
                        ->required(),
                    Select::make('shape')
                        ->label(__('restaurant-tables::filament.resources.table.fields.shape'))
                        ->options([
                            'square'    => __('restaurant-tables::filament.resources.table.shapes.square'),
                            'round'     => __('restaurant-tables::filament.resources.table.shapes.round'),
                            'rectangle' => __('restaurant-tables::filament.resources.table.shapes.rectangle'),
                        ])
                        ->default('square')
                        ->required(),
                    Toggle::make('is_active')
                        ->label(__('restaurant-tables::filament.resources.table.fields.is_active'))
                        ->default(true),
                ])
                ->action(function (array $data): void {
                    DB::transaction(function () use ($data): void {
                        $startNumber = (int) $data['start_number'];

                        foreach (range(0, (int) $data['quantity'] - 1) as $offset) {
                            RestaurantTable::query()->create([
                                'floor_id'  => (int) $data['floor_id'],
                                'name'      => trim((string) $data['name_prefix']).' '.($startNumber + $offset),
                                'capacity'  => (int) $data['capacity'],
                                'shape'     => (string) $data['shape'],
                                'is_active' => (bool) $data['is_active'],
                            ]);
                        }
                    });

                    Notification::make()
                        ->success()
                        ->title(__('restaurant-tables::filament.resources.table.bulk.success', ['count' => (int) $data['quantity']]))
                        ->send();
                }),
        ];
    }
}
