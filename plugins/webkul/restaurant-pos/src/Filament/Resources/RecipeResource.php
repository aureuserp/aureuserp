<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Webkul\RestaurantPos\Filament\Resources\RecipeResource\Pages\ManageRecipes;
use Webkul\RestaurantPos\Models\RestaurantRecipe;
use Webkul\Support\Enums\NavigationGroup;
use Webkul\Support\Filament\Forms\Components\Repeater;

class RecipeResource extends Resource
{
    protected static ?string $model = RestaurantRecipe::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-beaker';

    protected static ?int $navigationSort = 4;

    public static function getNavigationLabel(): string
    {
        return __('restaurant-pos::filament.recipes.navigation');
    }

    public static function getModelLabel(): string
    {
        return __('restaurant-pos::filament.recipes.model');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantPos;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('restaurant-pos::filament.recipes.sections.details'))->columns(2)->schema([
                Select::make('company_id')->label(__('restaurant-pos::filament.common.company'))->relationship('company', 'name')->searchable()->preload(),
                Select::make('product_id')->label(__('restaurant-pos::filament.recipes.fields.finished_product'))->relationship('product', 'name')->searchable()->preload()->required(),
                TextInput::make('name')->label(__('restaurant-pos::filament.common.name'))->required(),
                TextInput::make('code')->label(__('restaurant-pos::filament.common.code'))->maxLength(100),
                Select::make('type')->label(__('restaurant-pos::filament.recipes.fields.type'))->options([
                    'standard'   => __('restaurant-pos::filament.recipes.types.standard'),
                    'sub_recipe' => __('restaurant-pos::filament.recipes.types.sub_recipe'),
                    'prep'       => __('restaurant-pos::filament.recipes.types.prep'),
                ])->default('standard')->required(),
                TextInput::make('yield_quantity')->label(__('restaurant-pos::filament.recipes.fields.yield'))->numeric()->minValue(0.0001)->default(1)->required(),
                Select::make('uom_id')->label(__('restaurant-pos::filament.recipes.fields.uom'))->relationship('uom', 'name')->searchable()->preload(),
                TextInput::make('estimated_cost')->label(__('restaurant-pos::filament.recipes.fields.estimated_cost'))->numeric()->minValue(0)->default(0),
                Toggle::make('is_active')->label(__('restaurant-pos::filament.common.active'))->default(true),
                Textarea::make('instructions')->label(__('restaurant-pos::filament.recipes.fields.instructions'))->columnSpanFull(),
            ]),
            Section::make(__('restaurant-pos::filament.recipes.sections.ingredients'))->schema([
                Repeater::make('items')->relationship()->minItems(1)->schema([
                    Select::make('raw_product_id')->label(__('restaurant-pos::filament.recipes.fields.ingredient'))->relationship('rawProduct', 'name')->searchable()->preload()->required(),
                    TextInput::make('quantity')->label(__('restaurant-pos::filament.common.quantity'))->numeric()->minValue(0.0001)->required(),
                    Select::make('uom_id')->label(__('restaurant-pos::filament.recipes.fields.uom'))->relationship('uom', 'name')->searchable()->preload(),
                    TextInput::make('waste_percent')->label(__('restaurant-pos::filament.recipes.fields.waste_percent'))->numeric()->minValue(0)->maxValue(100)->default(0),
                    TextInput::make('unit_cost')->label(__('restaurant-pos::filament.recipes.fields.unit_cost'))->numeric()->minValue(0)->default(0),
                    Toggle::make('is_optional')->label(__('restaurant-pos::filament.recipes.fields.optional'))->default(false),
                ])->columns(6),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label(__('restaurant-pos::filament.common.name'))->searchable()->sortable(),
            TextColumn::make('product.name')->label(__('restaurant-pos::filament.recipes.fields.finished_product'))->searchable(),
            TextColumn::make('company.name')->label(__('restaurant-pos::filament.common.company'))->placeholder('—'),
            TextColumn::make('type')->label(__('restaurant-pos::filament.recipes.fields.type'))->formatStateUsing(fn (string $state): string => __('restaurant-pos::filament.recipes.types.'.$state))->badge(),
            TextColumn::make('items_count')->counts('items')->label(__('restaurant-pos::filament.recipes.fields.ingredients')),
            TextColumn::make('estimated_cost')->label(__('restaurant-pos::filament.recipes.fields.estimated_cost'))->numeric(decimalPlaces: 2),
            IconColumn::make('is_active')->label(__('restaurant-pos::filament.common.active'))->boolean(),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageRecipes::route('/')];
    }
}
