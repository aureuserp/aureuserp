<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources\TerminalResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TerminalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Terminal and branch')
                ->columns(2)
                ->schema([
                    Select::make('company_id')->relationship('company', 'name')->required()->searchable()->preload(),
                    Select::make('profile_id')->relationship('profile', 'name')->searchable()->preload(),
                    Select::make('edge_device_id')->relationship('edgeDevice', 'name')->searchable()->preload(),
                    TextInput::make('code')->required()->maxLength(50),
                    TextInput::make('name')->required()->maxLength(255),
                    Select::make('users')->relationship('users', 'name')->multiple()->searchable()->preload(),
                    Select::make('order_type_codes')
                        ->label('Order types handled')
                        ->multiple()
                        ->options([
                            '*'           => 'All order types',
                            'dine_in'     => 'Dine in',
                            'takeaway'    => 'Takeaway',
                            'delivery'    => 'Delivery',
                            'drive_thru'  => 'Drive thru',
                        ])->required(),
                    Select::make('source_channels')
                        ->label('Order sources handled')
                        ->multiple()
                        ->options([
                            '*'           => 'All sources',
                            'pos'         => 'POS',
                            'call_center' => 'Call center',
                            'online'      => 'Online orders',
                            'delivery'    => 'Delivery integrations',
                            'qr'          => 'Table QR',
                            'kiosk'       => 'Kiosk',
                        ])->required(),
                    Toggle::make('requires_user_assignment')->label('Only assigned users can open this terminal')->default(false),
                    Toggle::make('is_active')->default(true),
                ]),
        ]);
    }
}
