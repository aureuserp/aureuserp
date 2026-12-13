<?php

declare(strict_types=1);

namespace Webkul\QrOrdering\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Tables\Table;
use Webkul\QrOrdering\Filament\Resources\OrderIntentResource\Pages\ManageOrderIntents;
use Webkul\QrOrdering\Filament\Resources\OrderIntentResource\Tables\OrderIntentsTable;
use Webkul\QrOrdering\Models\OrderIntent;
use Webkul\Support\Enums\NavigationGroup;

class OrderIntentResource extends Resource
{
    protected static ?string $model = OrderIntent::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-shopping-bag';

    protected static ?int $navigationSort = 2;

    public static function getNavigationLabel(): string
    {
        return __('admin.plugins.qr_ordering.order_intents');
    }

    public static function getModelLabel(): string
    {
        return __('admin.plugins.qr_ordering.order_intent');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::QrOrdering;
    }

    public static function table(Table $table): Table
    {
        return OrderIntentsTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageOrderIntents::route('/')];
    }
}
