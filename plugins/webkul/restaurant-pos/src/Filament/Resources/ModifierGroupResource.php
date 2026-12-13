<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Webkul\RestaurantPos\Filament\Resources\ModifierGroupResource\Pages\ManageModifierGroups;
use Webkul\RestaurantPos\Models\ModifierGroup;
use Webkul\Support\Enums\NavigationGroup;
use Webkul\Support\Filament\Forms\Components\Repeater;

class ModifierGroupResource extends Resource
{
    protected static ?string $model = ModifierGroup::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static ?int $navigationSort = 3;

    public static function getNavigationLabel(): string
    {
        return __('restaurant-pos::filament.modifiers.navigation');
    }

    public static function getModelLabel(): string
    {
        return __('restaurant-pos::filament.modifiers.model');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantPos;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('restaurant-pos::filament.modifiers.sections.rules'))->columns(3)->schema([
                Select::make('profile_id')->label(__('restaurant-pos::filament.common.profile'))->relationship('profile', 'name')->searchable()->preload()->required(),
                TextInput::make('name')->label(__('restaurant-pos::filament.common.name'))->required(),
                TextInput::make('code')->label(__('restaurant-pos::filament.common.code'))->required()->regex('/^[a-z0-9][a-z0-9-]*$/'),
                TextInput::make('minimum_selections')->label(__('restaurant-pos::filament.modifiers.fields.minimum'))->numeric()->minValue(0)->default(0)->required(),
                TextInput::make('maximum_selections')->label(__('restaurant-pos::filament.modifiers.fields.maximum'))->numeric()->minValue(1)->default(1)->required(),
                TextInput::make('free_allowance')->label(__('restaurant-pos::filament.modifiers.fields.free_allowance'))->numeric()->minValue(0)->default(0),
                TextInput::make('sort')->label(__('restaurant-pos::filament.common.sort'))->numeric()->default(0),
                Toggle::make('is_required')->label(__('restaurant-pos::filament.modifiers.fields.required'))->default(false),
                Toggle::make('is_active')->label(__('restaurant-pos::filament.common.active'))->default(true),
            ]),
            Section::make(__('restaurant-pos::filament.modifiers.sections.options'))->schema([
                Repeater::make('options')->relationship()->orderColumn('sort')->reorderable()->minItems(1)->schema([
                    TextInput::make('name')->label(__('restaurant-pos::filament.common.name'))->required(),
                    Select::make('product_id')->label(__('restaurant-pos::filament.common.product'))->relationship('product', 'name')->searchable()->preload(),
                    Select::make('nested_modifier_group_id')->label(__('restaurant-pos::filament.modifiers.fields.nested_group'))->relationship('nestedGroup', 'name')->searchable()->preload(),
                    TextInput::make('price_delta')->label(__('restaurant-pos::filament.modifiers.fields.price_delta'))->numeric()->default(0),
                    TextInput::make('sort')->label(__('restaurant-pos::filament.common.sort'))->numeric()->default(0),
                    Toggle::make('is_active')->label(__('restaurant-pos::filament.common.active'))->default(true),
                ])->columns(3),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label(__('restaurant-pos::filament.common.name'))->searchable()->sortable(),
            TextColumn::make('code')->label(__('restaurant-pos::filament.common.code'))->badge(),
            TextColumn::make('profile.name')->label(__('restaurant-pos::filament.common.profile'))->sortable(),
            TextColumn::make('selection_rule')->label(__('restaurant-pos::filament.modifiers.fields.selection_rule'))->state(fn (ModifierGroup $record): string => $record->minimum_selections.' – '.$record->maximum_selections),
            TextColumn::make('options_count')->counts('options')->label(__('restaurant-pos::filament.modifiers.fields.options')),
            IconColumn::make('is_required')->label(__('restaurant-pos::filament.modifiers.fields.required'))->boolean(),
            IconColumn::make('is_active')->label(__('restaurant-pos::filament.common.active'))->boolean(),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageModifierGroups::route('/')];
    }
}
