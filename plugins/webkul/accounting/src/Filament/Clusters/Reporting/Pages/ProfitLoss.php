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
use Livewire\Attributes\Computed;
use Maatwebsite\Excel\Facades\Excel;
use Malzariey\FilamentDaterangepickerFilter\Fields\DateRangePicker;
use Webkul\Account\Enums\AccountType;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Models\Account;
use Webkul\Account\Models\Journal;
use Webkul\Account\Models\MoveLine;
use Webkul\Accounting\Filament\Clusters\Reporting;
use Webkul\Accounting\Filament\Clusters\Reporting\Pages\Concerns\FormatsReportValues;
use Webkul\Accounting\Filament\Clusters\Reporting\Pages\Concerns\NormalizeDateFilter;
use Webkul\Accounting\Filament\Clusters\Reporting\Pages\Concerns\ShowsCurrencyNotice;
use Webkul\Accounting\Filament\Clusters\Reporting\Pages\Exports\ProfitAndLossExport;
use Webkul\Accounting\Support\CompanyRateMap;

class ProfitLoss extends Page implements HasForms
{
    use FormatsReportValues, HasPageShield, InteractsWithForms, NormalizeDateFilter;
    use ShowsCurrencyNotice;

    protected string $view = 'accounting::filament.clusters.reporting.pages.profit-loss';

    protected static ?string $cluster = Reporting::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar';

    protected static ?int $navigationSort = 2;

    public ?array $data = [];

    protected static function getPagePermission(): ?string
    {
        return 'page_accounting_profit_loss';
    }

    public static function getNavigationGroup(): ?string
    {
        return __('accounting::filament/clusters/reporting.pages.profit-loss.navigation.group');
    }

    public static function getNavigationLabel(): string
    {
        return __('accounting::filament/clusters/reporting.pages.profit-loss.navigation.title');
    }

    public function getTitle(): string
    {
        return __('accounting::filament/clusters/reporting.pages.profit-loss.navigation.title');
    }

    public function mount(): void
    {
        $this->form->fill();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('excel')
                ->label(__('accounting::filament/clusters/reporting.pages.profit-loss.actions.export-excel'))
                ->icon('heroicon-o-document-arrow-down')
                ->color('success')
                ->action(function () {
                    $data = $this->profitLossData;
                    $dateFrom = Carbon::parse($data['date_from']);
                    $dateTo = Carbon::parse($data['date_to']);
                    $filename = 'profit-loss-'.$dateFrom->format('Y-m-d').'-to-'.$dateTo->format('Y-m-d').'.xlsx';

                    return Excel::download(new ProfitAndLossExport($data, $dateFrom, $dateTo), $filename);
                }),
            Action::make('pdf')
                ->label(__('accounting::filament/clusters/reporting.pages.profit-loss.actions.export-pdf'))
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->action(function () {
                    $data = $this->profitLossData;
                    $dateFrom = Carbon::parse($data['date_from']);
                    $dateTo = Carbon::parse($data['date_to']);
                    $filename = 'profit-loss-'.$dateFrom->format('Y-m-d').'-to-'.$dateTo->format('Y-m-d').'.pdf';

                    $pdf = Pdf::loadView('accounting::filament.clusters.reporting.pages.pdfs.profit-loss', [
                        'data'     => $data,
                        'currency' => $this->reportCurrency(),
                    ]);

                    return response()->streamDownload(function () use ($pdf) {
                        echo $pdf->output();
                    }, $filename);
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
                        ->label(__('accounting::filament/clusters/reporting.pages.profit-loss.filters.date-range'))
                        ->suffixIcon('heroicon-o-calendar')
                        ->defaultThisMonth()
                        ->ranges([
                            __('accounting::filament/clusters/reporting/pages/profit-loss.filters.ranges.today')        => [now()->startOfDay(), now()->endOfDay()],
                            __('accounting::filament/clusters/reporting/pages/profit-loss.filters.ranges.yesterday')    => [now()->subDay()->startOfDay(), now()->subDay()->endOfDay()],
                            __('accounting::filament/clusters/reporting/pages/profit-loss.filters.ranges.this-month')   => [now()->startOfMonth(), now()->endOfMonth()],
                            __('accounting::filament/clusters/reporting/pages/profit-loss.filters.ranges.last-month')   => [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()],
                            __('accounting::filament/clusters/reporting/pages/profit-loss.filters.ranges.this-quarter') => [now()->startOfQuarter(), now()->endOfQuarter()],
                            __('accounting::filament/clusters/reporting/pages/profit-loss.filters.ranges.last-quarter') => [now()->subQuarter()->startOfQuarter(), now()->subQuarter()->endOfQuarter()],
                            __('accounting::filament/clusters/reporting/pages/profit-loss.filters.ranges.this-year')    => [now()->startOfYear(), now()->endOfYear()],
                            __('accounting::filament/clusters/reporting/pages/profit-loss.filters.ranges.last-year')    => [now()->subYear()->startOfYear(), now()->subYear()->endOfYear()],
                        ])
                        ->alwaysShowCalendar()
                        ->live()
                        ->afterStateUpdated(fn (): null => null),
                    Select::make('journals')
                        ->label(__('accounting::filament/clusters/reporting.pages.profit-loss.filters.journals'))
                        ->multiple()
                        ->options(fn () => Journal::pluck('name', 'id'))
                        ->searchable()
                        ->preload()
                        ->live()
                        ->afterStateUpdated(fn (): null => null),
                ])
                ->columnSpanFull(),
        ];
    }

    protected function getFormStatePath(): ?string
    {
        return 'data';
    }

    #[Computed]
    public function profitLossData(): array
    {
        $dateRange = $this->parseDateRange();
        $dateFrom = $dateRange ? Carbon::parse($dateRange[0]) : now()->startOfMonth();
        $dateTo = $dateRange ? Carbon::parse($dateRange[1]) : now()->endOfMonth();

        $rateMap = CompanyRateMap::make(date: $dateTo->toDateString());
        $journalIds = $this->data['journals'] ?? [];

        $query = MoveLine::query()
            ->select([
                'accounts_account_move_lines.account_id',
                $rateMap->sum('accounts_account_move_lines.debit', 'total_debit'),
                $rateMap->sum('accounts_account_move_lines.credit', 'total_credit'),
                $rateMap->sum('accounts_account_move_lines.balance', 'balance'),
            ])
            ->join('accounts_account_moves', 'accounts_account_moves.id', '=', 'accounts_account_move_lines.move_id')
            ->whereIn('accounts_account_moves.company_id', $rateMap->companyIds())
            ->where('accounts_account_moves.state', MoveState::POSTED)
            ->whereBetween('accounts_account_moves.date', [$dateFrom, $dateTo])
            ->groupBy('accounts_account_move_lines.account_id');

        if (! empty($journalIds)) {
            $query->whereIn('accounts_account_moves.journal_id', $journalIds);
        }

        $balances = $query->get()->keyBy('account_id');

        $accounts = Account::whereIn('account_type', array_merge(
            array_keys(AccountType::income()),
            array_keys(AccountType::expenses())
        ))->get()->keyBy('id');

        $revenue = $this->buildRevenueSection($accounts, $balances);
        $expenses = $this->buildExpenseSection($accounts, $balances);
        $netIncome = $revenue['total'] - $expenses['total'];

        return [
            'sections' => [
                [
                    'title'         => __('accounting::filament/clusters/reporting.pages.profit-loss.content.sections.revenue.title'),
                    'accounts'      => $revenue['accounts'],
                    'total_label'   => __('accounting::filament/clusters/reporting.pages.profit-loss.content.sections.revenue.total-label'),
                    'total'         => $revenue['total'],
                    'empty_message' => __('accounting::filament/clusters/reporting.pages.profit-loss.content.sections.revenue.empty-message'),
                ],
                [
                    'title'         => __('accounting::filament/clusters/reporting.pages.profit-loss.content.sections.expenses.title'),
                    'accounts'      => $expenses['accounts'],
                    'total_label'   => __('accounting::filament/clusters/reporting.pages.profit-loss.content.sections.expenses.total-label'),
                    'total'         => $expenses['total'],
                    'is_expense'    => true,
                    'empty_message' => __('accounting::filament/clusters/reporting.pages.profit-loss.content.sections.expenses.empty-message'),
                ],
            ],
            'net_income' => $netIncome,
            'is_profit'  => $netIncome >= 0,
            'date_from'  => $dateFrom,
            'date_to'    => $dateTo,
        ];
    }

    protected function buildRevenueSection($accounts, $balances): array
    {
        $incomeAccounts = $this->getAccountsByTypes($accounts, $balances, [
            AccountType::INCOME->value,
            AccountType::INCOME_OTHER->value,
        ], true);

        $totalRevenue = collect($incomeAccounts)->sum('balance');

        return [
            'accounts' => $incomeAccounts,
            'total'    => $totalRevenue,
        ];
    }

    protected function buildExpenseSection($accounts, $balances): array
    {
        $expenseAccounts = $this->getAccountsByTypes($accounts, $balances, [
            AccountType::EXPENSE->value,
            AccountType::EXPENSE_DIRECT_COST->value,
            AccountType::EXPENSE_DEPRECIATION->value,
        ]);

        $totalExpenses = collect($expenseAccounts)->sum('balance');

        return [
            'accounts' => $expenseAccounts,
            'total'    => $totalExpenses,
        ];
    }

    protected function getAccountsByTypes($accounts, $balances, array $types, bool $flipSign = false): array
    {
        return $accounts->filter(function ($account) use ($types, $balances) {
            $accountType = $account->account_type instanceof AccountType
                ? $account->account_type->value
                : $account->account_type;

            if (! in_array($accountType, $types)) {
                return false;
            }

            return isset($balances[$account->id]);
        })->map(function ($account) use ($balances, $flipSign) {
            $balance = $balances[$account->id]->balance ?? 0;

            return [
                'id'      => $account->id,
                'code'    => $account->code,
                'name'    => $account->name,
                'balance' => $flipSign ? -1 * $balance : $balance,
            ];
        })->sortBy('code')->values()->all();
    }
}
