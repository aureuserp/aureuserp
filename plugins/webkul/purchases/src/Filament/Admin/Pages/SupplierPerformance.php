<?php

namespace Webkul\Purchase\Filament\Admin\Pages;

use Filament\Forms\Components\DatePicker;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Webkul\Account\Enums\DisplayType;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Enums\MoveType;
use Webkul\Inventory\Enums\LocationType;
use Webkul\Inventory\Enums\OperationState;
use Webkul\PluginManager\Package;
use Webkul\Purchase\Enums\OrderState;
use Webkul\Purchase\Filament\Admin\Clusters\Orders\Resources\PurchaseOrderResource;
use Webkul\Purchase\Models\PurchaseOrder;
use Webkul\Support\Enums\NavigationGroup;

class SupplierPerformance extends Page implements HasTable
{
    use InteractsWithTable;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?int $navigationSort = 30;

    protected string $view = 'purchases::filament.admin.pages.supplier-performance';

    public static function canAccess(): bool
    {
        return Package::isPluginInstalled('purchases') && PurchaseOrderResource::canViewAny();
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::Purchase;
    }

    public static function getNavigationLabel(): string
    {
        return __('purchases::supplier-performance.title');
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }

    public function table(Table $table): Table
    {
        $labels = 'purchases::supplier-performance.';
        $currency = fn (PurchaseOrder $record): ?string => $record->currency?->code;

        return $table->query(fn (): Builder => $this->performanceQuery())
            ->defaultSort('approved_at', 'desc')
            ->columns([
                TextColumn::make('name')->label(__($labels.'order'))->searchable()->sortable()
                    ->url(fn (PurchaseOrder $record): ?string => PurchaseOrderResource::canView($record)
                        ? PurchaseOrderResource::getUrl('view', ['record' => $record]) : null),
                TextColumn::make('partner.name')->label(__($labels.'supplier'))->searchable(),
                TextColumn::make('company.name')->label(__($labels.'branch')),
                TextColumn::make('approved_at')->label(__($labels.'approved'))->dateTime()->sortable(),
                TextColumn::make('first_receipt_at')->label(__($labels.'first-receipt'))->dateTime()->sortable()->placeholder('—'),
                TextColumn::make('lead_time')->label(__($labels.'lead-time'))->placeholder('—')
                    ->state(fn (PurchaseOrder $record): ?float => $record->approved_at && $record->first_receipt_at
                        ? round($record->approved_at->diffInHours(Carbon::parse($record->first_receipt_at)) / 24, 2) : null)
                    ->numeric(maxDecimalPlaces: 2),
                TextColumn::make('planned_at')->label(__($labels.'expected'))->dateTime()->toggleable(),
                TextColumn::make('unreceived_lines_count')->label(__($labels.'open-lines'))->numeric()->sortable(),
                TextColumn::make('overbilled_lines_count')->label(__($labels.'overbilled-lines'))->numeric()->sortable(),
                TextColumn::make('untaxed_amount')->label(__($labels.'ordered-amount'))->money($currency)->sortable(),
                TextColumn::make('net_billed')->label(__($labels.'net-billed'))->money($currency)
                    ->state(fn (PurchaseOrder $record): float => (float) $record->billed_amount - (float) $record->credited_amount)
                    ->description(fn (PurchaseOrder $record): ?string => $record->other_currency_lines_count > 0
                        ? __($labels.'other-currency') : null),
                TextColumn::make('order_billing_difference')->label(__($labels.'billing-difference'))->money($currency)
                    ->state(fn (PurchaseOrder $record): ?float => $record->other_currency_lines_count > 0 ? null
                        : (float) $record->billed_amount - (float) $record->credited_amount - (float) $record->untaxed_amount)
                    ->placeholder('—'),
            ])
            ->filters([
                SelectFilter::make('partner')->relationship('partner', 'name', modifyQueryUsing: fn (Builder $partners): Builder => $partners
                    ->whereIn($partners->qualifyColumn('id'), PurchaseOrder::query()->select('partner_id')
                        ->whereIn('state', [OrderState::PURCHASE, OrderState::DONE]))
                )->searchable()->label(__($labels.'supplier')),
                SelectFilter::make('company')->relationship('company', 'name', modifyQueryUsing: fn (Builder $companies): Builder => $companies
                    ->whereIn($companies->qualifyColumn('id'), PurchaseOrder::query()->select('company_id')
                        ->whereIn('state', [OrderState::PURCHASE, OrderState::DONE]))
                )->searchable()->label(__($labels.'branch')),
                Filter::make('approval_period')->label(__($labels.'period'))->schema([
                    DatePicker::make('from')->label(__($labels.'from'))->default(fn (): string => now()->startOfMonth()->toDateString()),
                    DatePicker::make('until')->label(__($labels.'until'))->default(fn (): string => now()->toDateString())
                        ->afterOrEqual('from'),
                ])->query(fn (Builder $query, array $data): Builder => $query
                    ->when($data['from'] ?? null, fn (Builder $query, string $date): Builder => $query->where('approved_at', '>=', Carbon::parse($date)->startOfDay()))
                    ->when($data['until'] ?? null, fn (Builder $query, string $date): Builder => $query->where('approved_at', '<', Carbon::parse($date)->addDay()->startOfDay()))),
            ]);
    }

    private function performanceQuery(): Builder
    {
        $order = new PurchaseOrder;
        $query = PurchaseOrder::query()->with(['partner:id,name', 'company:id,name', 'currency:id,name'])
            ->whereIn('state', [OrderState::PURCHASE, OrderState::DONE])
            ->withCount([
                'lines as unreceived_lines_count'           => fn (Builder $lines): Builder => $lines->whereNotNull('product_id')->whereColumn('qty_received', '<', 'product_qty'),
                'lines as overbilled_lines_count'           => fn (Builder $lines): Builder => $lines->whereNotNull('product_id')->whereColumn('qty_invoiced', '>', 'qty_received'),
                'billedLines as other_currency_lines_count' => fn (Builder $lines): Builder => $this->postedVendorLines($lines)
                    ->whereColumn('accounts_account_move_lines.currency_id', '!=', $order->qualifyColumn('currency_id')),
            ])
            ->withSum([
                'billedLines as billed_amount' => fn (Builder $lines): Builder => $this->postedVendorLines($lines, MoveType::IN_INVOICE)
                    ->whereColumn('accounts_account_move_lines.currency_id', $order->qualifyColumn('currency_id')),
                'billedLines as credited_amount' => fn (Builder $lines): Builder => $this->postedVendorLines($lines, MoveType::IN_REFUND)
                    ->whereColumn('accounts_account_move_lines.currency_id', $order->qualifyColumn('currency_id')),
            ], 'accounts_account_move_lines.price_subtotal');

        return Package::isPluginInstalled('inventories')
            ? $query->withMin(['operations as first_receipt_at' => fn (Builder $receipts): Builder => $receipts
                ->where('state', OperationState::DONE)->whereNull('return_id')
                ->whereColumn($receipts->qualifyColumn('closed_at'), '>=', $order->qualifyColumn('approved_at'))
                ->whereColumn($receipts->qualifyColumn('company_id'), $order->qualifyColumn('company_id'))
                ->whereHas('sourceLocation', fn (Builder $locations): Builder => $locations->where('type', LocationType::SUPPLIER))], 'closed_at')
            : $query->selectRaw('NULL as first_receipt_at');
    }

    private function postedVendorLines(Builder $lines, ?MoveType $type = null): Builder
    {
        return $lines->where('display_type', DisplayType::PRODUCT)
            ->whereHas('move', fn (Builder $moves): Builder => $moves->where('state', MoveState::POSTED)
                ->whereColumn('accounts_account_moves.company_id', 'accounts_account_move_lines.company_id')
                ->whereColumn('accounts_account_moves.company_id', 'purchases_orders.company_id')
                ->whereIn('move_type', $type ? [$type] : [MoveType::IN_INVOICE, MoveType::IN_REFUND]));
    }
}
