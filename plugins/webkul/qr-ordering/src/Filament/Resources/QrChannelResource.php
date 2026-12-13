<?php

declare(strict_types=1);

namespace Webkul\QrOrdering\Filament\Resources;

use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Webkul\QrOrdering\Filament\Resources\QrChannelResource\Pages\ManageQrChannels;
use Webkul\QrOrdering\Filament\Resources\QrChannelResource\Schemas\QrChannelForm;
use Webkul\QrOrdering\Filament\Resources\QrChannelResource\Tables\QrChannelsTable;
use Webkul\QrOrdering\Models\Channel;
use Webkul\Support\Enums\NavigationGroup;

class QrChannelResource extends Resource
{
    protected static ?string $model = Channel::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-qr-code';

    protected static ?int $navigationSort = 1;

    public static function getNavigationLabel(): string
    {
        return __('admin.plugins.qr_ordering.channels');
    }

    public static function getModelLabel(): string
    {
        return __('admin.plugins.qr_ordering.channel');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::QrOrdering;
    }

    public static function form(Schema $schema): Schema
    {
        return QrChannelForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return QrChannelsTable::configure($table);
    }

    public static function getPages(): array
    {
        return ['index' => ManageQrChannels::route('/')];
    }
}
