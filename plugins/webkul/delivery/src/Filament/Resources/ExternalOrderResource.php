<?php

declare(strict_types=1);

namespace Webkul\Delivery\Filament\Resources;

use App\Models\EdgeDevice;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Webkul\Delivery\Actions\IngestExternalOrder;
use Webkul\Delivery\Filament\Resources\ExternalOrderResource\Pages\ManageExternalOrders;
use Webkul\Delivery\Models\ExternalOrder;
use Webkul\Delivery\Models\Zone;
use Webkul\Security\Models\User;
use Webkul\Support\Enums\NavigationGroup;

class ExternalOrderResource extends Resource
{
    protected static ?string $model = ExternalOrder::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-arrow-down-tray';

    protected static ?int $navigationSort = 4;

    public static function getNavigationLabel(): string
    {
        return __('delivery::filament.external_orders.navigation');
    }

    public static function getModelLabel(): string
    {
        return __('delivery::filament.external_orders.singular');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::Delivery;
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('channel.provider')->label(__('delivery::filament.external_orders.channel'))->badge(),
            TextColumn::make('external_order_id')->label(__('delivery::filament.external_orders.external_id'))->searchable(),
            TextColumn::make('edge_order_id')->label(__('delivery::filament.external_orders.edge_order'))->placeholder('—')->searchable(),
            TextColumn::make('status')->label(__('delivery::filament.common.status'))->badge()
                ->formatStateUsing(fn (string $state): string => __('delivery::filament.external_orders.statuses')[$state] ?? $state),
            TextColumn::make('mapping_errors')->label(__('delivery::filament.external_orders.errors'))->listWithLineBreaks()->limitList(2)->placeholder('—'),
            TextColumn::make('received_at')->label(__('delivery::filament.external_orders.received_at'))->dateTime()->sortable(),
            TextColumn::make('acknowledged_at')->label(__('delivery::filament.external_orders.acknowledged_at'))->dateTime()->placeholder('—'),
        ])->filters([
            SelectFilter::make('status')->label(__('delivery::filament.common.status'))->options(__('delivery::filament.external_orders.statuses')),
        ])->recordActions([
            Action::make('reassignDevice')->label(__('delivery::filament.external_orders.reassign'))
                ->authorize(fn (ExternalOrder $record): bool => self::canReassign($record))
                ->visible(fn (ExternalOrder $record): bool => in_array($record->status, ['pending_edge', 'queued_offline', 'delivered_to_edge'], true))
                ->schema([
                    Select::make('device_id')->label(__('delivery::filament.external_orders.device'))->required()->live()
                        ->searchable()->options(fn (ExternalOrder $record): array => self::eligibleDevices($record)),
                    Select::make('zone_id')->label(__('delivery::filament.external_orders.zone'))->searchable()
                        ->options(function (Get $get, ExternalOrder $record): array {
                            $deviceId = (int) $get('device_id');
                            if (! array_key_exists($deviceId, self::eligibleDevices($record))) {
                                return [];
                            }

                            return Zone::query()->where('company_id', EdgeDevice::query()->findOrFail($deviceId)->company_id)
                                ->where('is_active', true)->orderBy('name')->pluck('name', 'id')->all();
                        })
                        ->visible(fn (ExternalOrder $record): bool => $record->channel?->provider === 'call_center'),
                ])
                ->action(function (ExternalOrder $record, array $data): void {
                    abort_unless(self::canReassign($record), 403);
                    app(IngestExternalOrder::class)->reassignPending(
                        $record,
                        (int) $data['device_id'],
                        Filament::auth()->user(),
                        isset($data['zone_id']) ? (int) $data['zone_id'] : null,
                    );
                }),
        ])->defaultSort('received_at', 'desc');
    }

    public static function getEloquentQuery(): Builder
    {
        $user = Filament::auth()->user();
        $query = parent::getEloquentQuery()->with('channel');
        if (! $user instanceof User) {
            return $query->whereRaw('1 = 0');
        }

        return $query->when(! $user->is_default, fn (Builder $query) => $query->whereHas('channel', fn (Builder $channel) => $channel
            ->whereIn('company_id', $user->allowedCompanies()->select('companies.id'))));
    }

    private static function canReassign(ExternalOrder $order): bool
    {
        $user = Filament::auth()->user();

        return $user instanceof User && $order->channel?->company_id !== null
            && IngestExternalOrder::canRouteTo($user, (int) $order->channel->company_id);
    }

    private static function eligibleDevices(ExternalOrder $order): array
    {
        $user = Filament::auth()->user();
        if (! $user instanceof User || ! self::canReassign($order)) {
            return [];
        }

        return EdgeDevice::query()->with('company:id,name')->whereNotNull('company_id')
            ->when($order->channel->provider !== 'call_center', fn ($query) => $query->where('company_id', $order->channel->company_id))
            ->when(! $user->is_default, fn ($query) => $query->whereIn('company_id', $user->allowedCompanies()->pluck('companies.id')))
            ->where('type', 'server')->where('status', 'active')->whereNull('revoked_at')
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->orderBy('name')->get()
            ->mapWithKeys(fn (EdgeDevice $device): array => [$device->getKey() => ($device->company?->name ?? $device->company_id).' · '.$device->name])
            ->all();
    }

    public static function getPages(): array
    {
        return ['index' => ManageExternalOrders::route('/')];
    }
}
