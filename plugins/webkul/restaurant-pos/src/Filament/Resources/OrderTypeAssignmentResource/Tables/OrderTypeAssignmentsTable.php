<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Filament\Resources\OrderTypeAssignmentResource\Tables;

use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Webkul\RestaurantPos\Models\OrderTypeAssignment;
use Webkul\Security\Models\User;

class OrderTypeAssignmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('display_number')
                    ->label('رقم الطلب / Order #')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                TextColumn::make('shift_number')
                    ->label('Shift')
                    ->searchable()
                    ->placeholder('-'),
                TextColumn::make('orderType.name')
                    ->label('نوع الطلب / Order Type')
                    ->badge()
                    ->sortable(),
                TextColumn::make('table_name')
                    ->label('الطاولة / Table')
                    ->placeholder('-'),
                TextColumn::make('covers_count')
                    ->label('الأفراد / Covers')
                    ->placeholder('-'),
                TextColumn::make('guest_name')
                    ->label('اسم العميل / Guest')
                    ->placeholder('-'),
                TextColumn::make('created_at')
                    ->label('التاريخ / Created At')
                    ->dateTime()
                    ->sortable(),
            ])->recordActions([
                Action::make('recordChannelCosts')
                    ->label(__('restaurant-pos::filament.channel_costs.action'))
                    ->authorize(fn (OrderTypeAssignment $record): bool => self::canRecordCosts($record))
                    ->visible(fn (OrderTypeAssignment $record): bool => self::canRecordCosts($record) && Schema::hasTable('accounts_account_moves'))
                    ->fillForm(fn (OrderTypeAssignment $record): array => $record->metadata['channel_costs'] ?? [])
                    ->schema([
                        TextInput::make('commission')->label(__('restaurant-pos::filament.channel_costs.commission'))
                            ->numeric()->minValue(0)->maxValue(99999999999)->step(0.0001)->required(),
                        TextInput::make('delivery_cost')->label(__('restaurant-pos::filament.channel_costs.delivery_cost'))
                            ->numeric()->minValue(0)->maxValue(99999999999)->step(0.0001)->required(),
                        Textarea::make('reason')->label(__('restaurant-pos::filament.channel_costs.reason'))
                            ->required()->maxLength(500),
                    ])
                    ->action(function (OrderTypeAssignment $record, array $data): void {
                        DB::transaction(function () use ($record, $data): void {
                            $order = OrderTypeAssignment::query()->lockForUpdate()->findOrFail($record->getKey());
                            abort_unless(self::canRecordCosts($order), 403);
                            $invoice = DB::table('accounts_account_moves')->where('company_id', $order->company_id)
                                ->where('reference', 'POS-'.$order->order_number)->where('move_type', 'out_invoice')
                                ->where('state', 'posted')->first(['id', 'currency_id']);
                            if ($invoice === null || $invoice->currency_id === null || trim($data['reason']) === '') {
                                throw ValidationException::withMessages(['reason' => __('restaurant-pos::filament.channel_costs.invoice_required')]);
                            }

                            $metadata = $order->metadata ?? [];
                            $revision = [
                                'invoice_id'   => (int) $invoice->id,
                                'currency_id'  => (int) $invoice->currency_id,
                                'commission'   => round((float) $data['commission'], 4),
                                'delivery_cost'=> round((float) $data['delivery_cost'], 4),
                                'reason'       => trim($data['reason']),
                                'recorded_by'  => auth()->id(),
                                'recorded_at'  => now()->toIso8601String(),
                            ];
                            $metadata['channel_costs'] = $revision;
                            $metadata['channel_cost_revisions'][] = $revision;
                            $order->update(['metadata' => $metadata]);
                        }, 3);
                    }),
            ]);
    }

    private static function canRecordCosts(OrderTypeAssignment $order): bool
    {
        $user = auth()->user();

        return $order->company_id !== null && $user instanceof User
            && ($user->is_default || ($user->can('update_account_invoice')
                && $user->can('view_restaurant_pos_order_type_assignment')
                && $user->allowedCompanies()->whereKey($order->company_id)->exists()));
    }
}
