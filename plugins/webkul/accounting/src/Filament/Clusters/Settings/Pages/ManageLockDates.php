<?php

namespace Webkul\Accounting\Filament\Clusters\Settings\Pages;

use BackedEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Schema;
use UnitEnum;
use Webkul\Account\Models\Company;
use Webkul\Account\Services\LockDateValidator;
use Webkul\Support\Filament\Clusters\Settings;

class ManageLockDates extends Page
{
    use HasPageShield;

    protected static ?string $slug = 'accounting/manage-lock-dates';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-lock-closed';

    protected static string|UnitEnum|null $navigationGroup = 'Accounting';

    protected static ?int $navigationSort = 12;

    protected static ?string $cluster = Settings::class;

    public ?array $data = [];

    protected static function getPagePermission(): ?string
    {
        return LockDateValidator::ADVISER_PERMISSION;
    }

    public function getBreadcrumbs(): array
    {
        return [
            __('accounting::filament/clusters/settings/pages/manage-lock-dates.title'),
        ];
    }

    public function getTitle(): string
    {
        return __('accounting::filament/clusters/settings/pages/manage-lock-dates.title');
    }

    public static function getNavigationLabel(): string
    {
        return __('accounting::filament/clusters/settings/pages/manage-lock-dates.title');
    }

    public function mount(): void
    {
        $company = $this->company();

        $this->form->fill([
            'period_lock_date'     => $company?->period_lock_date?->toDateString(),
            'fiscalyear_lock_date' => $company?->fiscalyear_lock_date?->toDateString(),
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                DatePicker::make('period_lock_date')
                    ->label(__('accounting::filament/clusters/settings/pages/manage-lock-dates.form.period-lock-date.label'))
                    ->native(false)
                    ->maxDate(today())
                    ->helperText(__('accounting::filament/clusters/settings/pages/manage-lock-dates.form.period-lock-date.helper-text'))
                    ->inlineLabel(),

                DatePicker::make('fiscalyear_lock_date')
                    ->label(__('accounting::filament/clusters/settings/pages/manage-lock-dates.form.fiscalyear-lock-date.label'))
                    ->native(false)
                    ->maxDate(today())
                    ->helperText(__('accounting::filament/clusters/settings/pages/manage-lock-dates.form.fiscalyear-lock-date.helper-text'))
                    ->inlineLabel(),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label(__('accounting::filament/clusters/settings/pages/manage-lock-dates.form.actions.save'))
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                        ]),
                    ]),
            ]);
    }

    public function save(): void
    {
        $company = $this->company();

        if (! $company) {
            return;
        }

        $company->update($this->form->getState());

        Notification::make()
            ->success()
            ->title(__('accounting::filament/clusters/settings/pages/manage-lock-dates.notification.title'))
            ->send();
    }

    protected function company(): ?Company
    {
        $companyId = current_company_id();

        return $companyId ? Company::find($companyId) : null;
    }
}
