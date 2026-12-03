<?php

namespace Webkul\Employee\Filament\Resources\EmployeeResource\Schemas;

use Filament\Actions\Action;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Webkul\Employee\Enums\DistanceUnit;
use Webkul\Employee\Enums\Gender;
use Webkul\Employee\Enums\MaritalStatus;
use Webkul\Employee\Filament\Clusters\Configurations\Resources\DepartureReasonResource;
use Webkul\Employee\Filament\Clusters\Configurations\Resources\EmployeeCategoryResource;
use Webkul\Employee\Filament\Clusters\Configurations\Resources\EmploymentTypeResource;
use Webkul\Employee\Filament\Clusters\Configurations\Resources\JobPositionResource;
use Webkul\Employee\Filament\Clusters\Configurations\Resources\WorkLocationResource;
use Webkul\Employee\Filament\Resources\DepartmentResource;
use Webkul\Employee\Models\Department;
use Webkul\Employee\Models\EmployeeJobPosition;
use Webkul\Employee\Models\WorkLocation;
use Webkul\Security\Filament\Resources\CompanyResource;
use Webkul\Security\Filament\Resources\UserResource;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Calendar;
use Webkul\Support\Models\Country;

class EmployeeForm
{
    public static function configure(Schema $schema, array $customFormFields = []): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->schema([
                        Group::make()
                            ->schema([
                                Group::make()
                                    ->schema([
                                        TextInput::make('name')
                                            ->label(__('employees::filament/resources/employee.form.sections.fields.name'))
                                            ->required()
                                            ->maxLength(255)
                                            ->extraInputAttributes(['style' => 'font-size: 1.25rem;height: 2.5rem;'])
                                            ->columnSpan(1),
                                        TextInput::make('job_title')
                                            ->label(__('employees::filament/resources/employee.form.sections.fields.job-title'))
                                            ->maxLength(255)
                                            ->columnSpan(1),

                                    ]),
                                Group::make()
                                    ->relationship('partner', 'avatar')
                                    ->schema([
                                        FileUpload::make('avatar')
                                            ->image()
                                            ->hiddenLabel()
                                            ->automaticallyResizeImagesMode('cover')
                                            ->imageEditor()
                                            ->avatar()
                                            ->directory('employees/avatar')
                                            ->visibility('public'),
                                    ]),
                            ])->columns(2),
                        Group::make()
                            ->schema([
                                TextInput::make('work_email')
                                    ->label(__('employees::filament/resources/employee.form.sections.fields.work-email'))
                                    ->suffixAction(
                                        Action::make('open_mailbox')
                                            ->icon('heroicon-o-envelope')
                                            ->color('gray')
                                            ->action(function (Set $set, ?string $state) {
                                                if ($state && filter_var($state, FILTER_VALIDATE_EMAIL)) {
                                                    $set('work_email', $state);
                                                }
                                            })
                                            ->url(fn (?string $state) => $state ? "mailto:{$state}" : '#')
                                    )
                                    ->email(),
                                Select::make('department_id')
                                    ->label(__('employees::filament/resources/employee.form.sections.fields.department'))
                                    ->relationship(
                                        name: 'department',
                                        titleAttribute: 'complete_name',
                                        modifyQueryUsing: fn (Builder $query, Get $get, $state) => $query->withTrashed()->where(hide_deleted_unless_selected($state))->where(fn ($query) => $query->whereNull('company_id')->orWhere('company_id', $get('company_id') ?? current_company_id())),
                                    )
                                    ->getOptionLabelFromRecordUsing(function ($record): string {
                                        return $record->name.trashed_label_suffix($record);
                                    })
                                    ->disableOptionWhen(fn ($component, $value): bool => is_trashed_option($component, $value))
                                    ->searchable()
                                    ->preload()
                                    ->createOptionForm(fn (Schema $schema) => DepartmentResource::form($schema)),
                                TextInput::make('mobile_phone')
                                    ->label(__('employees::filament/resources/employee.form.sections.fields.work-mobile'))
                                    ->suffixAction(
                                        Action::make('open_mobile_phone')
                                            ->icon('heroicon-o-phone')
                                            ->color('blue')
                                            ->action(function (Set $set, ?string $state) {
                                                $set('mobile_phone', $state);
                                            })
                                            ->url(fn (?string $state) => $state ? "tel:{$state}" : '#')
                                    )
                                    ->tel(),
                                Select::make('job_id')
                                    ->relationship(
                                        name: 'job',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn (Builder $query, Get $get) => $query->where(fn ($query) => $query->whereNull('company_id')->orWhere('company_id', $get('company_id') ?? current_company_id())),
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->label(__('employees::filament/resources/employee.form.sections.fields.job-position'))
                                    ->createOptionForm(fn (Schema $schema) => JobPositionResource::form($schema)),
                                TextInput::make('work_phone')
                                    ->label(__('employees::filament/resources/employee.form.sections.fields.work-phone'))
                                    ->suffixAction(
                                        Action::make('open_work_phone')
                                            ->icon('heroicon-o-phone')
                                            ->color('blue')
                                            ->action(function (Set $set, ?string $state) {
                                                $set('work_phone', $state);
                                            })
                                            ->url(fn (?string $state) => $state ? "tel:{$state}" : '#')
                                    )
                                    ->tel(),
                                Select::make('parent_id')
                                    ->relationship(
                                        'parent',
                                        'name',
                                        modifyQueryUsing: fn (Builder $query, Get $get) => $query->where(owned_by_company($get('company_id'))),
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->suffixIcon('heroicon-o-user')
                                    ->label(__('employees::filament/resources/employee.form.sections.fields.manager')),
                                Select::make('employees_employee_categories')
                                    ->multiple()
                                    ->relationship('categories', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->label(__('employees::filament/resources/employee.form.sections.fields.employee-tags'))
                                    ->createOptionForm(fn (Schema $schema) => EmployeeCategoryResource::form($schema)),
                                Select::make('coach_id')
                                    ->searchable()
                                    ->preload()
                                    ->relationship(
                                        'coach',
                                        'name',
                                        modifyQueryUsing: fn (Builder $query, Get $get) => $query->where(owned_by_company($get('company_id'))),
                                    )
                                    ->label(__('employees::filament/resources/employee.form.sections.fields.coach')),
                                Select::make('employee_type')
                                    ->relationship('employmentType', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->label(__('employees::filament/resources/employee.table.columns.employment-type'))
                                    ->createOptionForm(fn (Schema $schema) => EmploymentTypeResource::form($schema)),
                            ])
                            ->columns(2),

                    ])
                    ->columns(1)->columnSpanFull(),
                Tabs::make()
                    ->tabs([
                        Tab::make(__('employees::filament/resources/employee.form.tabs.work-information.title'))
                            ->icon('heroicon-o-briefcase')
                            ->schema([
                                Group::make()
                                    ->schema([
                                        Group::make()
                                            ->schema([
                                                Fieldset::make(__('employees::filament/resources/employee.form.tabs.work-information.fields.location'))
                                                    ->schema([
                                                        Select::make('address_id')
                                                            ->relationship('companyAddress', 'name')
                                                            ->searchable()
                                                            ->preload()
                                                            ->live()
                                                            ->suffixIcon('heroicon-o-map-pin')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.work-information.fields.work-address')),
                                                        Select::make('work_location_id')
                                                            ->relationship(
                                                                name: 'workLocation',
                                                                titleAttribute: 'name',
                                                                modifyQueryUsing: fn (Builder $query, Get $get) => $query->where(fn ($query) => $query->whereNull('company_id')->orWhere('company_id', $get('company_id') ?? current_company_id())),
                                                            )
                                                            ->searchable()
                                                            ->preload()
                                                            ->label(__('employees::filament/resources/employee.form.tabs.work-information.fields.work-location'))
                                                            ->prefixIcon('heroicon-o-map-pin')
                                                            ->createOptionForm(fn (Schema $schema) => WorkLocationResource::form($schema))
                                                            ->editOptionForm(fn (Schema $schema) => WorkLocationResource::form($schema)),
                                                    ])->columns(1),
                                                Fieldset::make(__('employees::filament/resources/employee.form.tabs.work-information.fields.approver'))
                                                    ->schema([
                                                        Select::make('leave_manager_id')
                                                            ->options(fn () => User::pluck('name', 'id'))
                                                            ->searchable()
                                                            ->preload()
                                                            ->live()
                                                            ->suffixIcon('heroicon-o-clock')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.work-information.fields.time-off')),
                                                        Select::make('attendance_manager_id')
                                                            ->options(fn () => User::pluck('name', 'id'))
                                                            ->searchable()
                                                            ->preload()
                                                            ->live()
                                                            ->suffixIcon('heroicon-o-clock')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.work-information.fields.attendance-manager')),
                                                    ])->columns(1),
                                                Fieldset::make(__('employees::filament/resources/employee.form.tabs.work-information.fields.schedule'))
                                                    ->schema([
                                                        Select::make('calendar_id')
                                                            ->options(fn () => Calendar::pluck('name', 'id'))
                                                            ->searchable()
                                                            ->preload()
                                                            ->live()
                                                            ->suffixIcon('heroicon-o-clock')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.work-information.fields.working-hours')),
                                                        Select::make('time_zone')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.work-information.fields.time-zone'))
                                                            ->options(function () {
                                                                return collect(timezone_identifiers_list())->mapWithKeys(function ($timezone) {
                                                                    return [$timezone => $timezone];
                                                                });
                                                            })
                                                            ->default(date_default_timezone_get())
                                                            ->preload()
                                                            ->suffixIcon('heroicon-o-clock')
                                                            ->searchable()
                                                            ->hintIcon('heroicon-o-question-mark-circle', tooltip: __('employees::filament/resources/employee.form.tabs.work-information.fields.time-zone-tooltip')),
                                                    ])->columns(1),
                                            ])
                                            ->columnSpan(['lg' => 2]),
                                        Group::make()
                                            ->schema([
                                                Group::make()
                                                    ->schema([
                                                        Fieldset::make(__('employees::filament/resources/employee.form.tabs.work-information.fields.organization-details'))
                                                            ->schema([
                                                                Select::make('company_id')
                                                                    ->relationship('company', 'name')
                                                                    ->searchable()
                                                                    ->preload()
                                                                    ->default(current_company_id())
                                                                    ->live()
                                                                    ->afterStateUpdated(fn (Set $set, Get $get, $state) => clear_foreign_company_values($set, $get, [
                                                                        'job_id'           => EmployeeJobPosition::class,
                                                                        'work_location_id' => WorkLocation::class,
                                                                        'department_id'    => Department::class,
                                                                    ], $state))
                                                                    ->prefixIcon('heroicon-o-building-office')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.work-information.fields.company'))
                                                                    ->createOptionForm(fn (Schema $schema) => CompanyResource::form($schema)),
                                                                ColorPicker::make('color')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.work-information.fields.color'))
                                                                    ->hexColor(),
                                                                DatePicker::make('joining_date')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.work-information.fields.joining-date'))
                                                                    ->native(false),
                                                                TextInput::make('salary')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.work-information.fields.salary'))
                                                                    ->numeric()
                                                                    ->minValue(0),
                                                                Select::make('salary_currency_id')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.work-information.fields.salary-currency'))
                                                                    ->relationship('salaryCurrency', 'name')
                                                                    ->searchable()
                                                                    ->preload(),
                                                            ])->columns(1),
                                                    ])
                                                    ->columnSpan(['lg' => 1]),
                                            ])
                                            ->columnSpan(['lg' => 1]),
                                    ])
                                    ->columns(3),
                            ]),
                        Tab::make(__('employees::filament/resources/employee.form.tabs.private-information.title'))
                            ->icon('heroicon-o-lock-closed')
                            ->schema([
                                Group::make()
                                    ->schema([
                                        Group::make()
                                            ->schema([
                                                Group::make()
                                                    ->schema([
                                                        Fieldset::make(__('employees::filament/resources/employee.form.tabs.private-information.fields.private-contact'))
                                                            ->schema([
                                                                TextInput::make('private_street1')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.street-1')),
                                                                TextInput::make('private_street2')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.street-2')),
                                                                TextInput::make('private_city')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.city')),
                                                                TextInput::make('private_zip')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.postal-code')),
                                                                Select::make('private_country_id')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.country'))
                                                                    ->relationship(name: 'country', titleAttribute: 'name')
                                                                    ->afterStateUpdated(fn (Set $set) => $set('private_state_id', null))
                                                                    ->searchable()
                                                                    ->preload()
                                                                    ->live(),
                                                                Select::make('private_state_id')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.state'))
                                                                    ->relationship(
                                                                        name: 'state',
                                                                        titleAttribute: 'name',
                                                                        modifyQueryUsing: fn (Get $get, Builder $query) => $query->where('country_id', $get('private_country_id')),
                                                                    )
                                                                    ->createOptionForm(function (Schema $schema, Get $get, Set $set) {
                                                                        return $schema
                                                                            ->components([
                                                                                TextInput::make('name')
                                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.state-name'))
                                                                                    ->required(),
                                                                                TextInput::make('code')
                                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.state-code'))
                                                                                    ->required()
                                                                                    ->unique('states'),
                                                                                Select::make('country_id')
                                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.state-country'))
                                                                                    ->relationship('country', 'name')
                                                                                    ->searchable()
                                                                                    ->preload()
                                                                                    ->live()
                                                                                    ->default($get('country_id'))
                                                                                    ->afterStateUpdated(function (Get $get) use ($set) {
                                                                                        $set('private_country_id', $get('country_id'));
                                                                                    }),
                                                                            ]);
                                                                    })
                                                                    ->searchable()
                                                                    ->preload(),
                                                                TextInput::make('private_phone')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.private-phone'))
                                                                    ->suffixAction(
                                                                        Action::make('open_private_phone')
                                                                            ->icon('heroicon-o-phone')
                                                                            ->color('blue')
                                                                            ->action(function (Set $set, $state) {
                                                                                $set('private_phone', $state);
                                                                            })
                                                                            ->url(fn (?string $state) => $state ? "tel:{$state}" : '#')
                                                                    )
                                                                    ->tel(),
                                                                Select::make('bank_account_id')
                                                                    ->relationship('bankAccount', 'account_number')
                                                                    ->searchable()
                                                                    ->preload()
                                                                    ->createOptionForm([
                                                                        Group::make()
                                                                            ->schema([
                                                                                TextInput::make('account_number')
                                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.bank-account-number'))
                                                                                    ->required(),
                                                                                Hidden::make('account_holder_name')
                                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.bank-account-holder-name'))
                                                                                    ->default(function (Get $get, $livewire) {
                                                                                        return $livewire->record->user?->name ?? $get('name');
                                                                                    })
                                                                                    ->required(),
                                                                                Hidden::make('partner_id')
                                                                                    ->default(function (Get $get, $livewire) {
                                                                                        return $livewire->record->partner?->id ?? $get('name');
                                                                                    })
                                                                                    ->required(),
                                                                                Select::make('bank_id')
                                                                                    ->relationship('bank', 'name')
                                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.bank'))
                                                                                    ->searchable()
                                                                                    ->preload()
                                                                                    ->createOptionForm(static::getBankCreateSchema())
                                                                                    ->editOptionForm(static::getBankCreateSchema())
                                                                                    ->createOptionAction(fn (Action $action) => $action->modalHeading(__('employees::filament/resources/employee.form.tabs.private-information.fields.create-bank')))
                                                                                    ->live()
                                                                                    ->required(),
                                                                                Toggle::make('is_active')
                                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.status'))
                                                                                    ->default(true)
                                                                                    ->inline(false),
                                                                                Toggle::make('can_send_money')
                                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.send-money'))
                                                                                    ->default(true)
                                                                                    ->inline(false),

                                                                            ])->columns(2),
                                                                    ])
                                                                    ->createOptionAction(
                                                                        fn (Action $action) => $action
                                                                            ->modalHeading(__('employees::filament/resources/employee.form.tabs.private-information.fields.create-bank-account'))
                                                                            ->modalSubmitActionLabel(__('employees::filament/resources/employee.form.tabs.private-information.fields.create-bank-account'))
                                                                    )
                                                                    ->disabled(fn ($livewire) => ! $livewire->record?->user)
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.bank-account')),
                                                                TextInput::make('private_email')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.private-email'))
                                                                    ->suffixAction(
                                                                        Action::make('open_private_email')
                                                                            ->icon('heroicon-o-envelope')
                                                                            ->color('blue')
                                                                            ->action(function (Set $set, $state) {
                                                                                if (filter_var($state, FILTER_VALIDATE_EMAIL)) {
                                                                                    $set('private_email', $state);
                                                                                }
                                                                            })
                                                                            ->url(fn (?string $state) => $state ? "mailto:{$state}" : '#')
                                                                    )
                                                                    ->email(),
                                                                TextInput::make('private_car_plate')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.private-car-plate')),
                                                                TextInput::make('distance_home_work')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.distance-home-to-work'))
                                                                    ->numeric()
                                                                    ->default(0)
                                                                    ->minValue(0)
                                                                    ->maxValue(99999999999)
                                                                    ->suffix('km'),
                                                                TextInput::make('km_home_work')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.km-home-to-work'))
                                                                    ->numeric()
                                                                    ->default(0)
                                                                    ->minValue(0)
                                                                    ->maxValue(99999999999)
                                                                    ->suffix('km'),
                                                                Select::make('distance_home_work_unit')
                                                                    ->options(DistanceUnit::options())
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.distance-unit')),
                                                            ])->columns(2),
                                                        Group::make()
                                                            ->schema([
                                                                Fieldset::make(__('employees::filament/resources/employee.form.tabs.private-information.fields.emergency-contact'))
                                                                    ->schema([
                                                                        TextInput::make('emergency_contact')
                                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.contact-name')),
                                                                        TextInput::make('emergency_phone')
                                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.contact-phone'))
                                                                            ->suffixAction(
                                                                                Action::make('open_emergency_phone')
                                                                                    ->icon('heroicon-o-phone')
                                                                                    ->color('blue')
                                                                                    ->action(function (Set $set, $state) {
                                                                                        $set('emergency_phone', $state);
                                                                                    })
                                                                                    ->url(fn (?string $state) => $state ? "tel:{$state}" : '#')
                                                                            )
                                                                            ->tel(),
                                                                    ])->columns(2),
                                                            ])
                                                            ->columnSpan(['lg' => 1]),
                                                        Fieldset::make(__('employees::filament/resources/employee.form.tabs.private-information.fields.family-status'))
                                                            ->schema([
                                                                Select::make('marital')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.marital-status'))
                                                                    ->searchable()
                                                                    ->preload()
                                                                    ->default(MaritalStatus::Single->value)
                                                                    ->options(MaritalStatus::options())
                                                                    ->live(),
                                                                TextInput::make('spouse_complete_name')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.spouse-name'))
                                                                    ->hidden(fn (Get $get) => $get('marital') === MaritalStatus::Single->value)
                                                                    ->dehydrated(fn (Get $get) => $get('marital') !== MaritalStatus::Single->value)
                                                                    ->required(fn (Get $get) => $get('marital') !== MaritalStatus::Single->value),
                                                                DatePicker::make('spouse_birthdate')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.spouse-birthday'))
                                                                    ->native(false)
                                                                    ->suffixIcon('heroicon-o-calendar')
                                                                    ->disabled(fn (Get $get) => $get('marital') === MaritalStatus::Single->value)
                                                                    ->hidden(fn (Get $get) => $get('marital') === MaritalStatus::Single->value)
                                                                    ->dehydrated(fn (Get $get) => $get('marital') !== MaritalStatus::Single->value),
                                                                TextInput::make('children')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.number-of-children'))
                                                                    ->numeric()
                                                                    ->minValue(0)
                                                                    ->maxValue(99999999999)
                                                                    ->disabled(fn (Get $get) => $get('marital') === MaritalStatus::Single->value)
                                                                    ->hidden(fn (Get $get) => $get('marital') === MaritalStatus::Single->value)
                                                                    ->dehydrated(fn (Get $get) => $get('marital') !== MaritalStatus::Single->value),
                                                            ])->columns(2),
                                                        Fieldset::make(__('employees::filament/resources/employee.form.tabs.private-information.fields.education'))
                                                            ->schema([
                                                                Select::make('certificate')
                                                                    ->options([
                                                                        'graduate' => __('employees::filament/resources/employee.form.tabs.private-information.fields.graduated'),
                                                                        'bachelor' => __('employees::filament/resources/employee.form.tabs.private-information.fields.bachelor'),
                                                                        'master'   => __('employees::filament/resources/employee.form.tabs.private-information.fields.master'),
                                                                        'doctor'   => __('employees::filament/resources/employee.form.tabs.private-information.fields.doctor'),
                                                                        'other'    => __('employees::filament/resources/employee.form.tabs.private-information.fields.other'),
                                                                    ])
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.certificate-level')),
                                                                TextInput::make('study_field')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.field-of-study')),
                                                                TextInput::make('study_school')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.school')),
                                                            ])->columns(1),

                                                    ]),
                                            ])
                                            ->columnSpan(['lg' => 2]),
                                        Group::make()
                                            ->schema([
                                                Fieldset::make(__('employees::filament/resources/employee.form.tabs.private-information.fields.citizenship'))
                                                    ->schema([
                                                        Select::make('country_id')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.country'))
                                                            ->relationship(name: 'country', titleAttribute: 'name')
                                                            ->createOptionForm([
                                                                TextInput::make('name')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.country-name'))
                                                                    ->required(),
                                                                TextInput::make('code')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.country-code'))
                                                                    ->required()
                                                                    ->rules('max:2'),
                                                                Toggle::make('state_required')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.country-state-required'))
                                                                    ->required(),
                                                                Toggle::make('zip_required')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.country-zip-required'))
                                                                    ->required(),
                                                            ])
                                                            ->createOptionAction(
                                                                fn (Action $action) => $action
                                                                    ->modalHeading(__('employees::filament/resources/employee.form.tabs.private-information.fields.create-country'))
                                                                    ->modalSubmitActionLabel(__('employees::filament/resources/employee.form.tabs.private-information.fields.create-country'))
                                                                    ->modalWidth('lg')
                                                            )
                                                            ->afterStateUpdated(fn (Set $set) => $set('state_id', null))
                                                            ->searchable()
                                                            ->preload()
                                                            ->live(),
                                                        Select::make('state_id')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.state'))
                                                            ->relationship(
                                                                name: 'state',
                                                                titleAttribute: 'name',
                                                                modifyQueryUsing: fn (Get $get, Builder $query) => $query->where('country_id', $get('country_id')),
                                                            )
                                                            ->createOptionForm([
                                                                TextInput::make('name')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.state-name'))
                                                                    ->required()
                                                                    ->maxLength(255),
                                                                TextInput::make('code')
                                                                    ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.state-code'))
                                                                    ->required()
                                                                    ->maxLength(255),
                                                            ])
                                                            ->createOptionAction(
                                                                fn (Action $action) => $action
                                                                    ->modalHeading(__('employees::filament/resources/employee.form.tabs.private-information.fields.create-state'))
                                                                    ->modalSubmitActionLabel(__('employees::filament/resources/employee.form.tabs.private-information.fields.create-state'))
                                                                    ->modalWidth('lg')
                                                            )
                                                            ->searchable()
                                                            ->preload()
                                                            ->required(fn (Get $get) => Country::find($get('country_id'))?->state_required),
                                                        TextInput::make('identification_id')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.identification-id')),
                                                        TextInput::make('ssnid')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.ssnid')),
                                                        TextInput::make('sinid')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.sinid')),
                                                        TextInput::make('passport_id')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.passport-id')),
                                                        Select::make('gender')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.gender'))
                                                            ->searchable()
                                                            ->preload()
                                                            ->options(Gender::options()),
                                                        DatePicker::make('birthday')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.date-of-birth'))
                                                            ->suffixIcon('heroicon-o-calendar')
                                                            ->native(false)
                                                            ->maxDate(now()),
                                                        Select::make('country_of_birth')
                                                            ->relationship('countryOfBirth', 'name')
                                                            ->searchable()
                                                            ->preload()
                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.country-of-birth')),

                                                    ])->columns(1),
                                                Fieldset::make(__('employees::filament/resources/employee.form.tabs.private-information.fields.work-permit'))
                                                    ->schema([
                                                        TextInput::make('visa_no')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.visa-number')),
                                                        TextInput::make('permit_no')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.work-permit-no')),
                                                        DatePicker::make('visa_expire')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.visa-expiration-date'))
                                                            ->suffixIcon('heroicon-o-calendar')
                                                            ->native(false),
                                                        DatePicker::make('work_permit_expiration_date')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.work-permit-expiration-date'))
                                                            ->suffixIcon('heroicon-o-calendar')
                                                            ->native(false),
                                                        FileUpload::make('work_permit')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.work-permit'))
                                                            ->panelAspectRatio('4:1')
                                                            ->panelLayout('integrated')
                                                            ->acceptedFileTypes([
                                                                'image/jpeg',
                                                                'image/png',
                                                                'image/gif',
                                                                'image/bmp',
                                                                'image/webp',
                                                                'application/pdf',
                                                            ])
                                                            ->directory('employees/work-permit')
                                                            ->visibility('public'),
                                                    ])->columns(1),
                                            ])
                                            ->columnSpan(['lg' => 1]),
                                    ])
                                    ->columns(3),
                            ]),
                        Tab::make(__('employees::filament/resources/employee.form.tabs.settings.title'))
                            ->icon('heroicon-o-cog-8-tooth')
                            ->schema([
                                Group::make()
                                    ->schema([
                                        Group::make()
                                            ->schema([
                                                Fieldset::make(__('employees::filament/resources/employee.form.tabs.settings.fields.employment-status'))
                                                    ->schema([
                                                        Toggle::make('is_active')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.settings.fields.active-employee'))
                                                            ->default(true)
                                                            ->inline(false),
                                                        Toggle::make('is_flexible')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.settings.fields.flexible-work-arrangement'))
                                                            ->inline(false),
                                                        Toggle::make('is_fully_flexible')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.settings.fields.fully-flexible-schedule'))
                                                            ->inline(false),
                                                        Toggle::make('work_permit_scheduled_activity')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.settings.fields.work-permit-scheduled-activity')),
                                                        Select::make('user_id')
                                                            ->relationship(name: 'user', titleAttribute: 'name', modifyQueryUsing: fn ($query, $state) => $query->withTrashed()->where(hide_deleted_unless_selected($state)))
                                                            ->getOptionLabelFromRecordUsing(function ($record, $livewire) {
                                                                $label = $record->name;

                                                                if ($record->trashed()) {
                                                                    $label .= trashed_label_suffix($record);
                                                                } elseif ($record->employee && $record->id !== $livewire->record?->user_id) {
                                                                    $label .= ' '.__('employees::filament/resources/employee.form.tabs.settings.fields.user-assigned-suffix');
                                                                }

                                                                return $label;
                                                            })
                                                            ->disableOptionWhen(function ($value, $livewire) {
                                                                $user = User::withTrashed()->find($value);

                                                                if (! $user) {
                                                                    return false;
                                                                }

                                                                $currentEmployeeUserId = $livewire->record?->user_id ?? null;

                                                                return ($user->trashed() || $user->employee()->exists())
                                                                    && $user->id !== $currentEmployeeUserId;
                                                            })
                                                            ->searchable()
                                                            ->preload()
                                                            ->label(__('employees::filament/resources/employee.form.tabs.settings.fields.related-user'))
                                                            ->prefixIcon('heroicon-o-user')
                                                            ->createOptionForm(fn (Schema $schema) => UserResource::form($schema))
                                                            ->createOptionAction(
                                                                fn (Action $action, Get $get) => $action
                                                                    ->fillForm(fn () => [
                                                                        'name'  => $get('name'),
                                                                        'email' => $get('work_email'),
                                                                    ])
                                                                    ->modalHeading(__('employees::filament/resources/employee.form.tabs.settings.fields.create-user'))
                                                                    ->modalSubmitActionLabel(__('employees::filament/resources/employee.form.tabs.settings.fields.create-user'))
                                                            ),
                                                        Select::make('departure_reason_id')
                                                            ->relationship('departureReason', 'name')
                                                            ->searchable()
                                                            ->preload()
                                                            ->live()
                                                            ->label(__('employees::filament/resources/employee.form.tabs.settings.fields.departure-reason'))
                                                            ->createOptionForm(fn (Schema $schema) => DepartureReasonResource::form($schema)),
                                                        DatePicker::make('departure_date')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.settings.fields.departure-date'))
                                                            ->native(false)
                                                            ->hidden(fn (Get $get) => $get('departure_reason_id') === null)
                                                            ->disabled(fn (Get $get) => $get('departure_reason_id') === null)
                                                            ->required(fn (Get $get) => $get('departure_reason_id') !== null),
                                                        Textarea::make('departure_description')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.settings.fields.departure-description'))
                                                            ->hidden(fn (Get $get) => $get('departure_reason_id') === null)
                                                            ->disabled(fn (Get $get) => $get('departure_reason_id') === null)
                                                            ->required(fn (Get $get) => $get('departure_reason_id') !== null),
                                                    ])->columns(2),
                                                Fieldset::make(__('employees::filament/resources/employee.form.tabs.settings.fields.additional-information'))
                                                    ->schema([
                                                        TextInput::make('lang')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.settings.fields.primary-language')),
                                                        Textarea::make('additional_note')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.settings.fields.additional-notes'))
                                                            ->rows(3),
                                                        Textarea::make('notes')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.settings.fields.notes')),
                                                        ...$customFormFields,
                                                    ])->columns(2),
                                            ])
                                            ->columnSpan(['lg' => 2]),
                                        Group::make()
                                            ->schema([
                                                Fieldset::make(__('employees::filament/resources/employee.form.tabs.settings.fields.attendance-point-of-sale'))
                                                    ->schema([
                                                        TextInput::make('barcode')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.settings.fields.badge-id'))
                                                            ->prefixIcon('heroicon-o-qr-code')
                                                            ->suffixAction(
                                                                Action::make('generate_bar_code')
                                                                    ->icon('heroicon-o-plus-circle')
                                                                    ->color('gray')
                                                                    ->action(function (Set $set) {
                                                                        $barcode = strtoupper(bin2hex(random_bytes(4)));

                                                                        $set('barcode', $barcode);
                                                                    })
                                                            ),
                                                        TextInput::make('pin')
                                                            ->label(__('employees::filament/resources/employee.form.tabs.settings.fields.pin')),
                                                    ])->columns(1),
                                            ])
                                            ->columnSpan(['lg' => 1]),
                                    ])
                                    ->columns(3),
                            ]),
                    ])
                    ->columnSpan('full'),
            ]);
    }

    public static function getBankCreateSchema(): array
    {
        return [
            Group::make()
                ->schema([
                    TextInput::make('name')
                        ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.bank-name'))
                        ->required(),
                    TextInput::make('code')
                        ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.bank-code'))
                        ->required(),
                    TextInput::make('email')
                        ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.bank-email'))
                        ->email()
                        ->required(),
                    TextInput::make('phone')
                        ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.bank-phone-number'))
                        ->tel(),
                    TextInput::make('street1')
                        ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.bank-street-1')),
                    TextInput::make('street2')
                        ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.bank-street-2')),
                    TextInput::make('city')
                        ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.bank-city')),
                    TextInput::make('zip')
                        ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.bank-zipcode')),
                    Select::make('country_id')
                        ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.bank-country'))
                        ->relationship(name: 'country', titleAttribute: 'name')
                        ->afterStateUpdated(fn (Set $set) => $set('state_id', null))
                        ->searchable()
                        ->preload()
                        ->live(),
                    Select::make('state_id')
                        ->label(__('employees::filament/resources/employee.form.tabs.private-information.fields.bank-state'))
                        ->relationship(
                            name: 'state',
                            titleAttribute: 'name',
                            modifyQueryUsing: fn (Get $get, Builder $query) => $query->where('country_id', $get('country_id')),
                        )
                        ->searchable()
                        ->preload()
                        ->required(fn (Get $get) => Country::find($get('country_id'))?->state_required),
                ])->columns(2),
        ];
    }
}
