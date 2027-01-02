<?php

namespace Webkul\Account\Filament\Resources\ProductCategoryResource\Schemas;

use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Webkul\Account\Models\Account;
use Webkul\Account\Settings\DefaultAccountSettings;
use Webkul\Product\Filament\Resources\CategoryResource as BaseProductCategoryResource;

class ProductCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        $schema = BaseProductCategoryResource::form($schema);

        $components = $schema->getComponents();

        $generalComponents = $components[0]->getDefaultChildComponents()[0]->getDefaultChildComponents();

        $generalComponents = array_merge($generalComponents, [
            Fieldset::make()
                ->label(__('accounts::filament/resources/category.form.fieldsets.account-properties.label'))
                ->schema([
                    Select::make('property_account_income_id')
                        ->label(__('accounts::filament/resources/category.form.fieldsets.account-properties.fields.income-account'))
                        ->hintIcon('heroicon-m-question-mark-circle', tooltip: __('accounts::filament/resources/category.form.fieldsets.account-properties.fields.income-account-hint-tooltip'))
                        ->relationship(
                            'propertyAccountIncome',
                            'name',
                            modifyQueryUsing: fn (Builder $query) => $query->orderBy('code'),
                        )
                        ->getOptionLabelFromRecordUsing(fn (Account $record): string => $record->display_name)
                        ->preload()
                        ->searchable(['code', 'name'])
                        ->default(fn (DefaultAccountSettings $settings): ?int => Account::resolveForCompany($settings->income_account_id))
                        ->afterStateHydrated(function (Select $component, $state, DefaultAccountSettings $settings): void {
                            if (filled($state)) {
                                return;
                            }

                            $component->state(Account::resolveForCompany($settings->income_account_id));
                        }),
                    Select::make('property_account_expense_id')
                        ->label(__('accounts::filament/resources/category.form.fieldsets.account-properties.fields.expense-account'))
                        ->hintIcon('heroicon-m-question-mark-circle', tooltip: __('accounts::filament/resources/category.form.fieldsets.account-properties.fields.expense-account-hint-tooltip'))
                        ->relationship(
                            'propertyAccountExpense',
                            'name',
                            modifyQueryUsing: fn (Builder $query) => $query->orderBy('code'),
                        )
                        ->getOptionLabelFromRecordUsing(fn (Account $record): string => $record->display_name)
                        ->preload()
                        ->searchable(['code', 'name'])
                        ->default(fn (DefaultAccountSettings $settings): ?int => Account::resolveForCompany($settings->expense_account_id))
                        ->afterStateHydrated(function (Select $component, $state, DefaultAccountSettings $settings): void {
                            if (filled($state)) {
                                return;
                            }

                            $component->state(Account::resolveForCompany($settings->expense_account_id));
                        }),
                ]),
        ]);

        $components[0]->getDefaultChildComponents()[0]->schema($generalComponents);

        return $schema;
    }
}
