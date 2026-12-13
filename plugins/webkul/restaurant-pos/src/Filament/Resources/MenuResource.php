<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources;

use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Webkul\RestaurantPos\Filament\Resources\MenuResource\Pages\ManageMenus;
use Webkul\RestaurantPos\Models\Menu;
use Webkul\Support\Enums\NavigationGroup;
use Webkul\Support\Filament\Forms\Components\Repeater;

class MenuResource extends Resource
{
    protected static ?string $model = Menu::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-book-open';

    protected static ?int $navigationSort = 2;

    public static function getNavigationLabel(): string
    {
        return __('restaurant-pos::filament.menus.navigation');
    }

    public static function getModelLabel(): string
    {
        return __('restaurant-pos::filament.menus.model');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantPos;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make(__('restaurant-pos::filament.menus.sections.details'))->columns(2)->schema([
                Select::make('profile_id')->label(__('restaurant-pos::filament.common.profile'))->relationship('profile', 'name')->searchable()->preload()->required(),
                TextInput::make('name')->label(__('restaurant-pos::filament.common.name'))->required()->maxLength(255),
                TextInput::make('code')->label(__('restaurant-pos::filament.common.code'))->required()->regex('/^[a-z0-9][a-z0-9-]*$/')->maxLength(100),
                TextInput::make('sort')->label(__('restaurant-pos::filament.common.sort'))->numeric()->minValue(0)->default(0),
                CheckboxList::make('channels')->label(__('restaurant-pos::filament.menus.fields.channels'))->options([
                    'pos' => 'POS', 'qr' => 'QR', 'delivery' => __('restaurant-pos::filament.order_types.delivery'), 'kiosk' => __('restaurant-pos::filament.menus.channels.kiosk'),
                ])->columns(4)->required()->columnSpanFull(),
                Toggle::make('is_active')->label(__('restaurant-pos::filament.common.active'))->default(true),
            ]),
            Section::make(__('restaurant-pos::filament.menus.sections.categories'))->schema([
                Repeater::make('categories')->relationship()->orderColumn('sort')->reorderable()->defaultItems(0)->schema([
                    Select::make('product_category_id')->label(__('restaurant-pos::filament.menus.fields.product_category'))->relationship('productCategory', 'name')->searchable()->preload(),
                    TextInput::make('name')->label(__('restaurant-pos::filament.common.name'))->required(),
                    TextInput::make('sort')->label(__('restaurant-pos::filament.common.sort'))->numeric()->default(0),
                    Toggle::make('is_active')->label(__('restaurant-pos::filament.common.active'))->default(true),
                    Repeater::make('items')->relationship()->orderColumn('sort')->reorderable()->defaultItems(0)->columnSpanFull()->schema([
                        Select::make('product_id')->label(__('restaurant-pos::filament.common.product'))->relationship('product', 'name')->searchable()->preload()->required(),
                        TextInput::make('display_name')->label(__('restaurant-pos::filament.menus.fields.display_name')),
                        TextInput::make('price_override')->label(__('restaurant-pos::filament.menus.fields.price_override'))->numeric()->minValue(0),
                        TextInput::make('sort')->label(__('restaurant-pos::filament.common.sort'))->numeric()->default(0),
                        Toggle::make('is_active')->label(__('restaurant-pos::filament.common.active'))->default(true),
                    ])->columns(5),
                ])->columns(4),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('name')->label(__('restaurant-pos::filament.common.name'))->searchable()->sortable(),
            TextColumn::make('code')->label(__('restaurant-pos::filament.common.code'))->badge()->searchable(),
            TextColumn::make('profile.name')->label(__('restaurant-pos::filament.common.profile'))->sortable(),
            TextColumn::make('channels')->label(__('restaurant-pos::filament.menus.fields.channels'))->badge(),
            TextColumn::make('categories_count')->counts('categories')->label(__('restaurant-pos::filament.menus.fields.categories')),
            IconColumn::make('is_active')->label(__('restaurant-pos::filament.common.active'))->boolean(),
        ])->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageMenus::route('/')];
    }
}
