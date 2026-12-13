<?php

declare(strict_types=1);

namespace Webkul\RestaurantReports\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Webkul\RestaurantReports\Support\ReportContext;
use Webkul\RestaurantReports\Support\ReportCurrency;
use Webkul\Security\Enums\PermissionType;
use Webkul\Security\Models\User;
use Webkul\Shifts\Models\ShiftReconciliation;
use Webkul\Support\Enums\NavigationGroup;

class ShiftAuditReport extends Page implements HasForms, HasTable
{
    use InteractsWithForms, InteractsWithTable;

    protected static ?string $slug = 'restaurant/shift-audit';

    protected string $view = 'restaurant-reports::filament.pages.shift-audit-report';

    protected static ?int $navigationSort = 2;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-banknotes';

    public static function getNavigationLabel(): string
    {
        return __('restaurant-reports::reports.shift_audit.navigation');
    }

    public static function getNavigationGroup(): string|\UnitEnum
    {
        return NavigationGroup::Shifts;
    }

    public function getTitle(): string
    {
        return __('restaurant-reports::reports.shift_audit.title');
    }

    public function table(Table $table): Table
    {
        $query = ShiftReconciliation::query()
            ->with(['shift.user', 'approvedByUser'])
            ->when(ReportContext::companyId() !== null, fn ($query) => $query->whereHas('shift', fn ($shift) => $shift->where('company_id', ReportContext::companyId())))
            ->whereHas('shift', function (Builder $shifts): void {
                $user = auth()->user();
                if (! $user instanceof User) {
                    $shifts->whereRaw('1 = 0');
                } elseif (! $user->is_default && $user->resource_permission !== PermissionType::GLOBAL) {
                    $shifts->whereIn('company_id', $user->allowedCompanies()->select('companies.id')->toBase());
                }
            })
            ->latest('id');

        if (! Schema::hasTable('shift_reconciliations')) {
            $query->whereRaw('1 = 0');
        }

        return $table
            ->query($query)
            ->defaultPaginationPageOption(15)
            ->columns([
                TextColumn::make('shift.shift_number')
                    ->label('رقم الوردية')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('shift.user.name')
                    ->label('الكاشير')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('تاريخ وتوقيت الإغلاق')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),

                TextColumn::make('opening_float')
                    ->label('عهدة الافتتاح')
                    ->money(ReportCurrency::code())
                    ->sortable(),

                TextColumn::make('gross_sales_total')
                    ->label('مبيعات الوردية')
                    ->money(ReportCurrency::code())
                    ->sortable(),

                TextColumn::make('expected_cash_in_drawer')
                    ->label('المتوقع بالدرج')
                    ->money(ReportCurrency::code())
                    ->sortable(),

                TextColumn::make('actual_counted_cash')
                    ->label('المعدود فعلياً')
                    ->money(ReportCurrency::code())
                    ->sortable(),

                TextColumn::make('cash_variance')
                    ->label('الفارق والعجز')
                    ->badge()
                    ->color(fn (mixed $state): string => (float) $state < 0 ? 'danger' : ((float) $state > 0 ? 'warning' : 'success'))
                    ->formatStateUsing(function (mixed $state): string {
                        $val = (float) $state;
                        if ($val < 0) {
                            return 'عجز: '.number_format(abs($val), 2).' '.ReportCurrency::code();
                        }
                        if ($val > 0) {
                            return 'زيادة: +'.number_format($val, 2).' '.ReportCurrency::code();
                        }

                        return 'متطابق (0.00)';
                    })
                    ->sortable(),

                TextColumn::make('total_orders_count')
                    ->label('عدد الطلبات')
                    ->sortable(),

                TextColumn::make('approvedByUser.name')
                    ->label('المشرف المعتمد')
                    ->placeholder('-'),

                TextColumn::make('edge_expected_cash')
                    ->label(__('restaurant-reports::reports.shift_audit.edge_expected_cash'))
                    ->state(fn (ShiftReconciliation $record) => $record->edgeDiscrepancy()['edge_expected_cash'] ?? null)
                    ->money(ReportCurrency::code())
                    ->placeholder('-'),

                TextColumn::make('variance_review_note')
                    ->label(__('restaurant-reports::reports.shift_audit.review_reason'))
                    ->state(fn (ShiftReconciliation $record): ?string => $record->reviewDetails()['review_note'] ?? null)
                    ->wrap()
                    ->placeholder('-'),

                TextColumn::make('variance_reason')
                    ->label('ملاحظات وسندات العجز')
                    ->formatStateUsing(fn (?string $state, ShiftReconciliation $record): ?string => $record->edgeDiscrepancy() !== null
                        ? __('restaurant-reports::reports.shift_audit.sync_difference')
                        : ($record->reviewDetails()['previous_note'] ?? $state))
                    ->limit(40)
                    ->placeholder('-'),
            ])
            ->recordActions([
                Action::make('acknowledgeVariance')
                    ->label(__('restaurant-reports::reports.shift_audit.acknowledge'))
                    ->icon('heroicon-o-clipboard-document-check')
                    ->visible(fn (ShiftReconciliation $record): bool => $record->requiresReview() && static::canAcknowledge($record))
                    ->schema([
                        Textarea::make('reason')->label(__('restaurant-reports::reports.shift_audit.review_reason'))
                            ->required()->maxLength(500),
                    ])
                    ->action(function (ShiftReconciliation $record, array $data): void {
                        DB::transaction(function () use ($record, $data): void {
                            $reconciliation = ShiftReconciliation::query()->lockForUpdate()->findOrFail($record->id);
                            abort_unless(static::canAcknowledge($reconciliation), 403);
                            abort_unless($reconciliation->requiresReview(), 409);
                            $reason = trim($data['reason']);
                            if ($reason === '') {
                                throw ValidationException::withMessages([
                                    'reason' => __('validation.required', ['attribute' => __('restaurant-reports::reports.shift_audit.review_reason')]),
                                ]);
                            }

                            $existingNote = $reconciliation->edgeDiscrepancy();
                            $reconciliation->update([
                                'approved_by_user_id' => auth()->id(),
                                'variance_reason'     => json_encode([
                                    ...($existingNote ?? ['reason' => 'cash_variance', 'previous_note' => $reconciliation->variance_reason]),
                                    'review_note' => $reason,
                                    'reviewed_at' => now()->toIso8601String(),
                                ], JSON_THROW_ON_ERROR),
                            ]);
                        });

                        Notification::make()->success()
                            ->title(__('restaurant-reports::reports.shift_audit.review_saved'))->send();
                    }),
            ])
            ->filters([
                Filter::make('has_shortage')
                    ->label('الورديات التي بها عجز نقدي فقط')
                    ->query(fn (Builder $query): Builder => $query->where('cash_variance', '<', 0)),

                Filter::make('has_overage')
                    ->label('الورديات التي بها زيادة نقدية')
                    ->query(fn (Builder $query): Builder => $query->where('cash_variance', '>', 0)),
            ]);
    }

    private static function canAcknowledge(ShiftReconciliation $reconciliation): bool
    {
        $user = auth()->user();
        $shift = $reconciliation->shift;
        if (! $user instanceof User || ! $shift?->isClosed() || (int) $shift->user_id === (int) $user->id) {
            return false;
        }

        return $user->is_default || ($user->can('update_shifts_shift')
            && ($user->resource_permission === PermissionType::GLOBAL
                || ($shift->company_id !== null && $user->allowedCompanies()->whereKey($shift->company_id)->exists())));
    }
}
