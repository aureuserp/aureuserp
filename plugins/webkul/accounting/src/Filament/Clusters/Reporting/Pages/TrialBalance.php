<?php

namespace Webkul\Accounting\Filament\Clusters\Reporting\Pages;

use Barryvdh\DomPDF\Facade\Pdf;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Carbon\Carbon;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Maatwebsite\Excel\Facades\Excel;
use Malzariey\FilamentDaterangepickerFilter\Fields\DateRangePicker;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Models\Account;
use Webkul\Account\Models\Journal;
use Webkul\Accounting\Filament\Clusters\Reporting;
use Webkul\Accounting\Filament\Clusters\Reporting\Pages\Concerns\NormalizeDateFilter;
use Webkul\Accounting\Filament\Clusters\Reporting\Pages\Concerns\ShowsCurrencyNotice;
use Webkul\Accounting\Filament\Clusters\Reporting\Pages\Exports\TrialBalanceExport;
use Webkul\Accounting\Support\CompanyRateMap;

class TrialBalance extends Page implements HasForms
{
    use HasPageShield, InteractsWithForms, NormalizeDateFilter;
    use ShowsCurrencyNotice;

    protected string $view = 'accounting::filament.clusters.reporting.pages.trial-balance';

    protected static ?string $cluster = Reporting::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-scale';

    protected static ?int $navigationSort = 4;

    public ?array $data = [];

    protected static function getPagePermission(): ?string
    {
        return 'page_accounting_trial_balance';
    }

    public static function getNavigationGroup(): ?string
    {
        return __('accounting::filament/clusters/reporting.pages.trial-balance.navigation.group');
    }

    public static function getNavigationLabel(): string
    {
        return __('accounting::filament/clusters/reporting.pages.trial-balance.navigation.title');
    }

    public function getTitle(): string
    {
        return __('accounting::filament/clusters/reporting.pages.trial-balance.navigation.title');
    }

    public function mount(): void
    {
        $this->form->fill();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('excel')
                ->label(__('accounting::filament/clusters/reporting.pages.trial-balance.actions.export-excel'))
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->action(function () {
                    $data = $this->trialBalanceData;

                    return Excel::download(
                        new TrialBalanceExport(
                            $data['accounts'],
                            $data['date_from'],
                            $data['date_to'],
                            $data['totals']
                        ),
                        'trial-balance-'.$data['date_from']->format('Y-m-d').'-'.$data['date_to']->format('Y-m-d').'.xlsx'
                    );
                }),
            Action::make('pdf')
                ->label(__('accounting::filament/clusters/reporting.pages.trial-balance.actions.export-pdf'))
                ->icon('heroicon-o-document-text')
                ->color('danger')
                ->action(function () {
                    $data = $this->trialBalanceData;

                    $pdf = Pdf::loadView('accounting::filament.clusters.reporting.pages.pdfs.trial-balance', [
                        'data' => $data,
                    ])->setPaper('a4', 'landscape');

                    return response()->streamDownload(function () use ($pdf): void {
                        echo $pdf->stream();
                    }, 'trial-balance-'.$data['date_from']->format('Y-m-d').'-'.$data['date_to']->format('Y-m-d').'.pdf');
                }),
        ];
    }

    protected function getFormSchema(): array
    {
        return [
            Section::make()
                ->columns([
                    'default' => 1,
                    'sm'      => 2,
                ])
                ->schema([
                    DateRangePicker::make('date_range')
                        ->label(__('accounting::filament/clusters/reporting.pages.trial-balance.filters.date-range'))
                        ->suffixIcon('heroicon-o-calendar')
                        ->defaultThisMonth()
                        ->ranges([
                            __('accounting::filament/clusters/reporting/pages/trial-balance.filters.ranges.today')        => [now()->startOfDay(), now()->endOfDay()],
                            __('accounting::filament/clusters/reporting/pages/trial-balance.filters.ranges.yesterday')    => [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()],
                            __('accounting::filament/clusters/reporting/pages/trial-balance.filters.ranges.this-month')   => [now()->startOfMonth(), now()->endOfMonth()],
                            __('accounting::filament/clusters/reporting/pages/trial-balance.filters.ranges.last-month')   => [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()],
                            __('accounting::filament/clusters/reporting/pages/trial-balance.filters.ranges.this-quarter') => [now()->startOfQuarter(), now()->endOfQuarter()],
                            __('accounting::filament/clusters/reporting/pages/trial-balance.filters.ranges.last-quarter') => [now()->subQuarter()->startOfQuarter(), now()->subQuarter()->endOfQuarter()],
                            __('accounting::filament/clusters/reporting/pages/trial-balance.filters.ranges.this-year')    => [now()->startOfYear(), now()->endOfYear()],
                            __('accounting::filament/clusters/reporting/pages/trial-balance.filters.ranges.last-year')    => [now()->subYear()->startOfYear(), now()->subYear()->endOfYear()],
                        ])
                        ->alwaysShowCalendar()
                        ->live()
                        ->afterStateUpdated(fn () => null),
                    Select::make('journals')
                        ->label(__('accounting::filament/clusters/reporting.pages.trial-balance.filters.journals'))
                        ->multiple()
                        ->options(fn () => Journal::pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(fn () => null),
                ])
                ->columnSpanFull(),
        ];
    }

    protected function getFormStatePath(): ?string
    {
        return 'data';
    }

    #[Computed]
    public function trialBalanceData(): array
    {
        $dateRange = $this->parseDateRange();
        $dateFrom = $dateRange ? Carbon::parse($dateRange[0]) : now()->startOfMonth();
        $dateTo = $dateRange ? Carbon::parse($dateRange[1]) : now()->endOfMonth();

        $rateMap = CompanyRateMap::make(date: $dateTo instanceof Carbon ? $dateTo->toDateString() : (string) $dateTo);
        $journalIds = $this->data['journals'] ?? [];

        $debit = $rateMap->weight('accounts_account_move_lines.debit');
        $credit = $rateMap->weight('accounts_account_move_lines.credit');

        $accountsQuery = Account::select(
            'accounts_accounts.id',
            'accounts_accounts.code',
            'accounts_accounts.name',
            'accounts_accounts.account_type',
            DB::raw("COALESCE(SUM(CASE WHEN accounts_account_moves.date < ? THEN {$debit} ELSE 0 END), 0) as initial_debit"),
            DB::raw("COALESCE(SUM(CASE WHEN accounts_account_moves.date < ? THEN {$credit} ELSE 0 END), 0) as initial_credit"),
            DB::raw("COALESCE(SUM(CASE WHEN accounts_account_moves.date BETWEEN ? AND ? THEN {$debit} ELSE 0 END), 0) as period_debit"),
            DB::raw("COALESCE(SUM(CASE WHEN accounts_account_moves.date BETWEEN ? AND ? THEN {$credit} ELSE 0 END), 0) as period_credit"),
            DB::raw("COALESCE(SUM(CASE WHEN accounts_account_moves.date <= ? THEN {$debit} ELSE 0 END), 0) as end_debit"),
            DB::raw("COALESCE(SUM(CASE WHEN accounts_account_moves.date <= ? THEN {$credit} ELSE 0 END), 0) as end_credit")
        )
            ->leftJoin('accounts_account_move_lines', 'accounts_accounts.id', '=', 'accounts_account_move_lines.account_id')
            ->leftJoin('accounts_account_moves', function ($join) use ($rateMap): void {
                $join->on('accounts_account_move_lines.move_id', '=', 'accounts_account_moves.id')
                    ->where('accounts_account_moves.state', MoveState::POSTED)
                    ->whereIn('accounts_account_moves.company_id', $rateMap->companyIds());
            })
            ->addBinding([$dateFrom, $dateFrom, $dateFrom, $dateTo, $dateFrom, $dateTo, $dateTo, $dateTo], 'select')
            ->groupBy('accounts_accounts.id', 'accounts_accounts.code', 'accounts_accounts.name', 'accounts_accounts.account_type')
            ->havingRaw('(COALESCE(SUM(CASE WHEN accounts_account_moves.date <= ? THEN accounts_account_move_lines.debit ELSE 0 END), 0) + COALESCE(SUM(CASE WHEN accounts_account_moves.date <= ? THEN accounts_account_move_lines.credit ELSE 0 END), 0)) > 0', [$dateTo, $dateTo])
            ->orderBy('accounts_accounts.code');

        if (! empty($journalIds)) {
            $accountsQuery->whereIn('accounts_account_moves.journal_id', $journalIds);
        }

        $accounts = $accountsQuery->get();

        return [
            'accounts'  => $accounts,
            'totals'    => [
                'initial_debit'  => $accounts->sum('initial_debit'),
                'initial_credit' => $accounts->sum('initial_credit'),
                'period_debit'   => $accounts->sum('period_debit'),
                'period_credit'  => $accounts->sum('period_credit'),
                'end_debit'      => $accounts->sum('end_debit'),
                'end_credit'     => $accounts->sum('end_credit'),
            ],
            'date_from' => $dateFrom,
            'date_to'   => $dateTo,
        ];
    }
}
