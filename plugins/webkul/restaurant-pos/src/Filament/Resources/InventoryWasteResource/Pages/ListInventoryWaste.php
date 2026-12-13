<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources\InventoryWasteResource\Pages;

use Filament\Actions\CreateAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Grid;
use Webkul\Inventory\Models\Location;
use Webkul\Inventory\Models\Product;
use Webkul\RestaurantPos\Actions\RecordInventoryWaste;
use Webkul\RestaurantPos\Filament\Resources\InventoryWasteResource;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\UOM;

class ListInventoryWaste extends ListRecords
{
    protected static string $resource = InventoryWasteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label(__('restaurant-pos::filament.waste.actions.record'))
                ->modalHeading(__('restaurant-pos::filament.waste.actions.record'))
                ->schema([Grid::make(2)->schema([
                    Select::make('company_id')->label(__('restaurant-pos::filament.common.company'))->options(Company::query()->pluck('name', 'id'))->default(current_company_id())->required()->live(),
                    Select::make('product_id')->label(__('restaurant-pos::filament.common.product'))->options(Product::query()->pluck('name', 'id'))->searchable()->required()->live(),
                    TextInput::make('quantity')->label(__('restaurant-pos::filament.common.quantity'))->numeric()->minValue(0.0001)->required(),
                    Select::make('uom_id')->label(__('restaurant-pos::filament.recipes.fields.uom'))->options(UOM::query()->pluck('name', 'id'))->searchable()->required(),
                    Select::make('source_location_id')->label(__('restaurant-pos::filament.waste.fields.source_location'))->options(Location::query()->where('is_scrap', false)->get()->pluck('full_name', 'id'))->searchable()->required(),
                    Select::make('destination_location_id')->label(__('restaurant-pos::filament.waste.fields.scrap_location'))->options(Location::query()->where('is_scrap', true)->get()->pluck('full_name', 'id'))->searchable()->required(),
                    Select::make('reason')->label(__('restaurant-pos::filament.waste.fields.reason'))->options([
                        'expired'      => __('restaurant-pos::filament.waste.reasons.expired'),
                        'burned'       => __('restaurant-pos::filament.waste.reasons.burned'),
                        'spilled'      => __('restaurant-pos::filament.waste.reasons.spilled'),
                        'quality_fail' => __('restaurant-pos::filament.waste.reasons.quality_fail'),
                        'prep_waste'   => __('restaurant-pos::filament.waste.reasons.prep_waste'),
                    ])->required(),
                    TextInput::make('cost_amount')->label(__('restaurant-pos::filament.waste.fields.cost'))->numeric()->minValue(0)->default(0),
                    TextInput::make('logged_by')->label(__('restaurant-pos::filament.waste.fields.logged_by'))->default(auth()->user()?->name),
                    TextInput::make('approved_by')->label(__('restaurant-pos::filament.waste.fields.approved_by')),
                    Textarea::make('notes')->label(__('restaurant-pos::filament.waste.fields.notes'))->columnSpanFull(),
                ])])
                ->using(fn (array $data) => app(RecordInventoryWaste::class)->execute($data)),
        ];
    }
}
