<?php

declare(strict_types=1);

namespace Webkul\QrOrdering\Filament\Resources\QrChannelResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class QrChannelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('إعدادات قناة الـ QR / Channel Settings')
                ->columns(2)
                ->schema([
                    Select::make('profile_id')
                        ->label('ملف المبيعات / POS Profile')
                        ->relationship('profile', 'name')
                        ->required()
                        ->searchable()
                        ->preload(),
                    TextInput::make('name')
                        ->label('اسم القناة / Channel Name')
                        ->required()
                        ->maxLength(255),
                    TextInput::make('slug')
                        ->label('المعرف / Slug')
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),
                    Select::make('mode')
                        ->label('وضع العمل / Mode')
                        ->options([
                            'browse_and_order' => 'تصفح وطلب / Browse and Order',
                            'browse_only'      => 'قائمة أسعار فقط / Browse Only',
                            'order_to_waiter'  => 'طلب عبر الجرس / Call Waiter',
                        ])
                        ->default('browse_and_order')
                        ->required(),
                    Toggle::make('requires_table_token')
                        ->label('يشترط رمز الطاولة / Require Table Token')
                        ->default(false),
                    Toggle::make('is_active')
                        ->label('مفعل / Active')
                        ->default(true),
                ]),
        ]);
    }
}
