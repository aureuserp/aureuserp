<?php

namespace Webkul\Partner\Filament\Resources\BankAccountResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Webkul\Partner\Filament\Resources\BankResource;

class BankAccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('account_number')
                    ->label(__('partners::filament/resources/bank-account.form.account-number'))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Toggle::make('can_send_money')
                    ->label(__('partners::filament/resources/bank-account.form.can-send-money'))
                    ->inline(false),
                Select::make('bank_id')
                    ->label(__('partners::filament/resources/bank-account.form.bank'))
                    ->relationship(
                        'bank',
                        'name',
                        modifyQueryUsing: fn (Builder $query, $state) => $query->withTrashed()
                            ->where(hide_deleted_unless_selected($state)),
                    )
                    ->getOptionLabelFromRecordUsing(function ($record): string {
                        return $record->name.trashed_label_suffix($record);
                    })
                    ->disableOptionWhen(function ($component, $value) {
                        return is_trashed_option($component, $value);
                    })
                    ->required()
                    ->searchable()
                    ->preload()
                    ->createOptionForm(fn (Schema $schema): Schema => BankResource::form($schema)),
                Select::make('partner_id')
                    ->label(__('partners::filament/resources/bank-account.form.account-holder'))
                    ->relationship('partner', 'name')
                    ->default(fn ($livewire) => method_exists($livewire, 'getRecord') && $livewire->getRecord()
                        ? $livewire->getRecord()->id
                        : null)
                    ->required()
                    ->searchable()
                    ->preload(),
            ]);
    }
}
