<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources\EdgeDevices;

use App\Actions\Edge\ValidateEdgeAccountingMapping;
use App\Http\Requests\Edge\EdgeDeviceAbilities;
use App\Models\EdgeDevice;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema as DatabaseSchema;
use Illuminate\Validation\ValidationException;
use Webkul\Account\Enums\PaymentType;
use Webkul\Account\Models\PaymentMethodLine;
use Webkul\Accounting\Models\Journal;
use Webkul\Maintenance\Models\Equipment;
use Webkul\Partner\Models\Partner;
use Webkul\PluginManager\Models\Plugin;
use Webkul\RestaurantPos\Filament\Resources\EdgeDevices\Pages\ManageEdgeDevices;
use Webkul\RestaurantPos\Models\Terminal;
use Webkul\Security\Enums\PermissionType;
use Webkul\Security\Models\User;
use Webkul\Support\Enums\NavigationGroup;

class EdgeDeviceResource extends Resource
{
    protected static ?string $model = EdgeDevice::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-server-stack';

    protected static ?int $navigationSort = 4;

    public static function getNavigationLabel(): string
    {
        return __('admin.plugins.restaurant_pos.edge_devices');
    }

    public static function getModelLabel(): string
    {
        return __('admin.plugins.restaurant_pos.edge_device');
    }

    public static function getPluralModelLabel(): string
    {
        return __('admin.plugins.restaurant_pos.edge_devices');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::RestaurantPos;
    }

    public static function form(Schema $schema): Schema
    {
        $abilityOptions = collect(EdgeDeviceAbilities::all())->mapWithKeys(
            fn (string $ability): array => [$ability => $ability]
        )->all();

        return $schema->components([
            Section::make(__('admin.plugins.restaurant_pos.edge_device_configuration'))
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label(__('admin.plugins.restaurant_pos.edge_device_name'))
                        ->required()
                        ->maxLength(255),
                    Select::make('company_id')
                        ->label(__('admin.plugins.restaurant_pos.branch'))
                        ->relationship('company', 'name')
                        ->required()
                        ->searchable()
                        ->preload(),
                    Select::make('type')
                        ->label(__('admin.plugins.restaurant_pos.edge_device_type'))
                        ->options([
                            'server'      => __('admin.plugins.restaurant_pos.edge_type_server'),
                            'pos'         => __('admin.plugins.restaurant_pos.edge_type_pos'),
                            'kds'         => __('admin.plugins.restaurant_pos.edge_type_kds'),
                            'waiter'      => __('admin.plugins.restaurant_pos.edge_type_waiter'),
                            'integration' => __('admin.plugins.restaurant_pos.edge_type_integration'),
                        ])
                        ->default('server')
                        ->required(),
                    DateTimePicker::make('expires_at')
                        ->label(__('admin.plugins.restaurant_pos.edge_device_expires_at'))
                        ->helperText(__('admin.plugins.restaurant_pos.edge_device_expires_help')),
                    CheckboxList::make('abilities')
                        ->label(__('admin.plugins.restaurant_pos.edge_device_abilities'))
                        ->options($abilityOptions)
                        ->default(EdgeDeviceAbilities::all())
                        ->required()
                        ->columns(2)
                        ->columnSpanFull(),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->poll('10s')
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('name')->label(__('admin.plugins.restaurant_pos.edge_device_name'))->searchable()->sortable(),
                TextColumn::make('company.name')->label(__('admin.plugins.restaurant_pos.branch'))->searchable()->sortable(),
                TextColumn::make('type')->label(__('admin.plugins.restaurant_pos.edge_device_type'))->badge(),
                TextColumn::make('status')->label(__('admin.plugins.restaurant_pos.status'))->badge()->color(fn (string $state): string => match ($state) {
                    'active'  => 'success',
                    'pending' => 'warning',
                    'revoked' => 'danger',
                    default   => 'gray',
                }),
                TextColumn::make('connection_state')
                    ->label(__('admin.plugins.restaurant_pos.connection'))
                    ->state(fn (EdgeDevice $record): string => $record->connectionState())
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'online'   => 'success',
                        'degraded' => 'warning',
                        default    => 'danger',
                    }),
                TextColumn::make('pairing_token')
                    ->label(__('admin.plugins.restaurant_pos.pairing_token'))
                    ->state(fn (EdgeDevice $record): ?string => $record->hasValidPairingToken() ? $record->pairing_token : null)
                    ->copyable()
                    ->copyMessage(__('admin.plugins.restaurant_pos.pairing_token_copied'))
                    ->placeholder('—'),
                TextColumn::make('pairing_token_expires_at')->label(__('admin.plugins.restaurant_pos.pairing_expires_at'))->dateTime()->since()->placeholder('—'),
                TextColumn::make('last_seen_at')->label(__('admin.plugins.restaurant_pos.last_seen_at'))->since()->dateTimeTooltip()->placeholder('—')->sortable(),
                TextColumn::make('pending_sync_count')->label(__('admin.plugins.restaurant_pos.pending_sync_count'))->badge()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options([
                    'pending' => 'Pending',
                    'active'  => 'Active',
                    'revoked' => 'Revoked',
                ]),
                SelectFilter::make('company')->relationship('company', 'name')->searchable()->preload(),
            ])
            ->recordActions([
                Action::make('pairingToken')
                    ->label(__('admin.plugins.restaurant_pos.generate_pairing_token'))
                    ->icon('heroicon-o-key')
                    ->color('primary')
                    ->requiresConfirmation()
                    ->visible(fn (EdgeDevice $record): bool => $record->status !== 'revoked')
                    ->action(function (EdgeDevice $record): void {
                        $token = $record->generatePairingToken();
                        Notification::make()
                            ->success()
                            ->title(__('admin.plugins.restaurant_pos.pairing_token_generated'))
                            ->body($token)
                            ->persistent()
                            ->send();
                    }),
                Action::make('revoke')
                    ->label(__('admin.plugins.restaurant_pos.revoke_edge_device'))
                    ->icon('heroicon-o-no-symbol')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn (EdgeDevice $record): bool => $record->status !== 'revoked')
                    ->action(function (EdgeDevice $record): void {
                        $record->tokens()->delete();
                        $record->forceFill([
                            'status'                   => 'revoked',
                            'revoked_at'               => now(),
                            'pairing_token'            => null,
                            'pairing_token_expires_at' => null,
                        ])->save();
                        Notification::make()->success()->title(__('admin.plugins.restaurant_pos.edge_device_revoked'))->send();
                    }),
                Action::make('reactivate')
                    ->label(__('admin.plugins.restaurant_pos.reactivate_edge_device'))
                    ->icon('heroicon-o-arrow-path')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn (EdgeDevice $record): bool => $record->status === 'revoked')
                    ->action(function (EdgeDevice $record): void {
                        $record->forceFill(['status' => 'pending', 'revoked_at' => null])->save();
                        $token = $record->generatePairingToken();
                        Notification::make()->success()->title(__('admin.plugins.restaurant_pos.edge_device_reactivated'))->body($token)->persistent()->send();
                    }),
                static::accountingAction(),
                static::maintenanceEquipmentAction(),
                EditAction::make(),
            ]);
    }

    private static function maintenanceEquipmentAction(): Action
    {
        return Action::make('maintenanceEquipment')
            ->label(__('maintenance::edge-incidents.link'))
            ->icon('heroicon-o-wrench-screwdriver')
            ->authorize(fn (EdgeDevice $record): bool => static::canLinkMaintenanceEquipment($record))
            ->visible(fn (EdgeDevice $record): bool => static::canLinkMaintenanceEquipment($record)
                && DatabaseSchema::hasTable('maintenance_equipments')
                && in_array('maintenance', Plugin::enabledNames(), true))
            ->fillForm(fn (EdgeDevice $record): array => [
                'equipment_id'          => $record->metadata['maintenance_equipment_id'] ?? null,
                'terminal_id'           => $record->metadata['maintenance_terminal_id'] ?? null,
                'printer_equipment_ids' => $record->metadata['maintenance_printer_equipment_ids'] ?? [],
            ])
            ->schema([
                Select::make('equipment_id')->label(__('maintenance::edge-incidents.equipment'))
                    ->options(fn (EdgeDevice $record): array => Equipment::query()
                        ->where('company_id', $record->company_id)->whereNull('scraped_at')
                        ->whereHas('team', fn ($query) => $query->whereNull('deleted_at')->where('company_id', $record->company_id))
                        ->orderBy('name')->pluck('name', 'id')->all())
                    ->searchable(),
                Select::make('terminal_id')->label(__('maintenance::edge-incidents.terminal'))
                    ->visible(fn (): bool => DatabaseSchema::hasTable('restaurant_pos_terminals'))
                    ->options(fn (EdgeDevice $record): array => Terminal::query()
                        ->where('company_id', $record->company_id)->where('edge_device_id', $record->getKey())
                        ->where('is_active', true)->orderBy('name')->pluck('name', 'id')->all())
                    ->searchable(),
                KeyValue::make('printer_equipment_ids')->label(__('maintenance::edge-incidents.printers'))
                    ->keyLabel(__('maintenance::edge-incidents.station_code'))
                    ->valueLabel(__('maintenance::edge-incidents.equipment_id')),
            ])
            ->action(function (EdgeDevice $record, array $data): void {
                DB::transaction(function () use ($record, $data): void {
                    $device = EdgeDevice::query()->lockForUpdate()->findOrFail($record->getKey());
                    abort_unless(static::canLinkMaintenanceEquipment($device) && in_array('maintenance', Plugin::enabledNames(), true), 403);
                    $equipmentId = $data['equipment_id'] ?? null;
                    $terminalId = $equipmentId !== null ? ($data['terminal_id'] ?? null) : null;
                    if ($equipmentId !== null) {
                        Equipment::query()->where('company_id', $device->company_id)->whereNull('scraped_at')
                            ->whereHas('team', fn ($query) => $query->whereNull('deleted_at')->where('company_id', $device->company_id))
                            ->findOrFail($equipmentId);
                    }

                    if ($terminalId !== null) {
                        Terminal::query()->where('company_id', $device->company_id)->where('edge_device_id', $device->getKey())
                            ->where('is_active', true)->findOrFail($terminalId);
                    }

                    $metadata = $device->metadata ?? [];
                    $printers = [];
                    foreach ($data['printer_equipment_ids'] ?? [] as $station => $printerEquipmentId) {
                        $station = strtoupper(trim((string) $station));
                        if (! preg_match('/^[A-Z0-9_-]{1,64}$/D', $station) || ! ctype_digit((string) $printerEquipmentId) || isset($printers[$station])) {
                            throw ValidationException::withMessages([
                                'printer_equipment_ids' => __('maintenance::edge-incidents.invalid_printer'),
                            ]);
                        }
                        Equipment::query()->where('company_id', $device->company_id)->whereNull('scraped_at')
                            ->whereHas('team', fn ($teams) => $teams->where('company_id', $device->company_id)->whereNull('deleted_at'))
                            ->findOrFail($printerEquipmentId);
                        $printers[$station] = (int) $printerEquipmentId;
                    }
                    $metadata['maintenance_printer_equipment_ids'] = $printers;
                    if ((string) ($metadata['maintenance_equipment_id'] ?? '') !== (string) $equipmentId) {
                        unset($metadata['maintenance_outage_key'], $metadata['maintenance_request_id'], $metadata['maintenance_recovery_recorded_at']);
                        $metadata['maintenance_equipment_id'] = $equipmentId === null ? null : (int) $equipmentId;
                    }
                    $metadata['maintenance_terminal_id'] = $terminalId === null ? null : (int) $terminalId;
                    $device->update(['metadata' => $metadata]);
                }, 3);
            });
    }

    private static function canLinkMaintenanceEquipment(EdgeDevice $device): bool
    {
        $user = auth()->user();

        return $user instanceof User && static::canConfigureAccounting($device)
            && ($user->is_default || ($user->can('update_maintenance_equipment')
                && $user->allowedCompanies()->whereKey($device->company_id)->exists()));
    }

    private static function accountingAction(): Action
    {
        return Action::make('accountingMapping')
            ->label(__('admin.plugins.restaurant_pos.edge_accounting_mapping'))
            ->icon('heroicon-o-calculator')
            ->visible(fn (EdgeDevice $record): bool => static::canConfigureAccounting($record)
                && DatabaseSchema::hasTable('accounts_journals')
                && DatabaseSchema::hasTable('accounts_payment_method_lines'))
            ->fillForm(fn (EdgeDevice $record): array => ['erp_accounting' => $record->metadata['erp_accounting'] ?? []])
            ->schema([
                Toggle::make('erp_accounting.enabled')->label(__('admin.plugins.restaurant_pos.edge_accounting_enabled')),
                Select::make('erp_accounting.partner_id')
                    ->label(__('admin.plugins.restaurant_pos.edge_accounting_partner'))
                    ->searchable()
                    ->getSearchResultsUsing(fn (string $search, EdgeDevice $record): array => Partner::query()
                        ->where(fn ($query) => $query->whereNull('company_id')->orWhere('company_id', $record->company_id))
                        ->where('name', 'like', '%'.$search.'%')->orderBy('name')->limit(25)->pluck('name', 'id')->all())
                    ->getOptionLabelUsing(fn ($value, EdgeDevice $record): ?string => Partner::query()
                        ->where(fn ($query) => $query->whereNull('company_id')->orWhere('company_id', $record->company_id))
                        ->whereKey($value)->value('name')),
                Select::make('erp_accounting.sales_journal_id')
                    ->label(__('admin.plugins.restaurant_pos.edge_accounting_sales_journal'))
                    ->options(fn (EdgeDevice $record): array => Journal::query()
                        ->where('company_id', $record->company_id)->where('type', 'sale')->orderBy('name')->pluck('name', 'id')->all()),
                ...array_map(fn (string $method): Select => Select::make('erp_accounting.payment_method_line_ids.'.$method)
                    ->label(__('admin.plugins.restaurant_pos.edge_accounting_method_'.strtolower($method)))
                    ->options(fn (EdgeDevice $record): array => PaymentMethodLine::query()
                        ->with(['journal', 'paymentMethod'])
                        ->whereHas('journal', fn ($query) => $query->where('company_id', $record->company_id))
                        ->whereNotNull('payment_account_id')->get()
                        ->filter(fn (PaymentMethodLine $line): bool => $line->payment_type === PaymentType::RECEIVE)
                        ->mapWithKeys(fn (PaymentMethodLine $line): array => [$line->getKey() => $line->display_name])->all()),
                    ['CASH', 'CARD', 'WALLET', 'ONLINE', 'COD']),
                ...array_map(fn (string $method): Select => Select::make('erp_accounting.refund_method_line_ids.'.$method)
                    ->label(__('admin.plugins.restaurant_pos.edge_accounting_refund_'.strtolower($method)))
                    ->options(fn (EdgeDevice $record): array => PaymentMethodLine::query()
                        ->with(['journal', 'paymentMethod'])
                        ->whereHas('journal', fn ($query) => $query->where('company_id', $record->company_id))
                        ->whereNotNull('payment_account_id')->get()
                        ->filter(fn (PaymentMethodLine $line): bool => $line->payment_type === PaymentType::SEND)
                        ->mapWithKeys(fn (PaymentMethodLine $line): array => [$line->getKey() => $line->display_name])->all()),
                    ['CASH', 'CARD', 'WALLET', 'ONLINE', 'COD']),
                Select::make('erp_accounting.delivery_remittance_journal_id')
                    ->label(__('admin.plugins.restaurant_pos.edge_accounting_delivery_remittance_journal'))
                    ->options(fn (EdgeDevice $record): array => Journal::query()
                        ->where('company_id', $record->company_id)->where('type', 'general')->orderBy('name')->pluck('name', 'id')->all()),
                KeyValue::make('erp_accounting.tax_ids')
                    ->label(__('admin.plugins.restaurant_pos.edge_accounting_taxes'))
                    ->keyLabel(__('admin.plugins.restaurant_pos.edge_accounting_tax_rate'))
                    ->valueLabel(__('admin.plugins.restaurant_pos.edge_accounting_tax_id')),
                KeyValue::make('erp_accounting.cost_center_keys')
                    ->label(__('restaurant-pos::filament.edge_cost_centers.title'))
                    ->keyLabel(__('restaurant-pos::filament.edge_cost_centers.channel'))
                    ->valueLabel(__('restaurant-pos::filament.edge_cost_centers.key'))
                    ->helperText(__('restaurant-pos::filament.edge_cost_centers.help')),
            ])
            ->action(function (EdgeDevice $record, array $data, ValidateEdgeAccountingMapping $validator): void {
                DB::transaction(function () use ($record, $data, $validator): void {
                    $device = EdgeDevice::query()->lockForUpdate()->findOrFail($record->getKey());
                    abort_unless(static::canConfigureAccounting($device), 403);

                    $mapping = $validator->execute($device->company_id, $data['erp_accounting'] ?? []);

                    $device->update(['metadata' => [...($device->metadata ?? []), 'erp_accounting' => $mapping]]);
                });

                Notification::make()->success()->title(__('admin.plugins.restaurant_pos.edge_accounting_saved'))->send();
            });
    }

    private static function canConfigureAccounting(EdgeDevice $device): bool
    {
        $user = auth()->user();

        return $device->company_id !== null && $user instanceof User
            && ($user->is_default || ($user->can('manage_edge_devices')
                && ($user->resource_permission === PermissionType::GLOBAL
                    || $user->allowedCompanies()->whereKey($device->company_id)->exists())));
    }

    public static function getPages(): array
    {
        return ['index' => ManageEdgeDevices::route('/')];
    }
}
