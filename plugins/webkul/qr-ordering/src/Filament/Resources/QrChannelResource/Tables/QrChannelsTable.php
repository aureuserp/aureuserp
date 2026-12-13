<?php

declare(strict_types=1);

namespace Webkul\QrOrdering\Filament\Resources\QrChannelResource\Tables;

use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class QrChannelsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->label('اسم القناة')->sortable()->searchable(),
                TextColumn::make('slug')->label('الرابط / Slug')->badge(),
                TextColumn::make('profile.name')->label('ملف POS')->sortable(),
                TextColumn::make('mode')->label('الوضع')->badge(),
                IconColumn::make('requires_table_token')->label('رمز الطاولة')->boolean(),
                IconColumn::make('is_active')->label('نشط')->boolean()->sortable(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->emptyStateActions([CreateAction::make()]);
    }
}
