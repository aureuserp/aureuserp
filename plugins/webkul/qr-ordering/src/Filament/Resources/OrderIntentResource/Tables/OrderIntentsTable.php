<?php

declare(strict_types=1);

namespace Webkul\QrOrdering\Filament\Resources\OrderIntentResource\Tables;

use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrderIntentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('intent_uuid')->label('رقم الطلب')->badge()->searchable(),
                TextColumn::make('channel.name')->label('القناة')->sortable(),
                TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->colors([
                        'warning' => 'submitted',
                        'success' => 'acknowledged',
                        'info'    => 'paid',
                        'danger'  => 'cancelled',
                    ]),
                TextColumn::make('total')->label('الإجمالي')->money(),
                TextColumn::make('submitted_at')->label('تاريخ الإرسال')->dateTime()->sortable(),
                TextColumn::make('acknowledged_at')->label('تاريخ الاعتماد')->dateTime(),
            ])
            ->recordActions([DeleteAction::make()]);
    }
}
