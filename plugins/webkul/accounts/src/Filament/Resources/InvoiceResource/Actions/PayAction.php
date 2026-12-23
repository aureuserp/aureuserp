<?php

namespace Webkul\Account\Filament\Resources\InvoiceResource\Actions;

use Closure;
use Exception;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\HtmlString;
use Livewire\Component;
use Throwable;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Enums\PaymentState;
use Webkul\Account\Enums\PaymentType;
use Webkul\Account\Facades\Account as AccountFacade;
use Webkul\Account\Models\Move;
use Webkul\Account\Models\Payment;
use Webkul\Account\Models\PaymentMethodLine;
use Webkul\Account\Models\PaymentRegister;
use Webkul\Accounting\Models\Journal;
use Webkul\Accounting\Models\Payment as AccountingPayment;
use Webkul\Invoice\Models\Payment as InvoicingPayment;
use Webkul\Support\Models\Currency;

class PayAction extends Action
{
    protected bool|Closure $hasDatabaseTransactions = true;

    public static function getDefaultName(): ?string
    {
        return 'customers.invoice.pay';
    }

    protected function getAvailablePartnerBanks(PaymentRegister $paymentRegister, $journalId): Collection
    {
        $batch = data_get($paymentRegister->batches, '0');

        $journal = $journalId ? Journal::find($journalId) : null;

        if (! $batch || ! $journal) {
            return collect();
        }

        return $paymentRegister->getBatchAvailablePartnerBanks($batch, $journal);
    }

    protected function resolvePartnerBankId(PaymentRegister $paymentRegister, $journalId): ?int
    {
        $availablePartnerBanks = $this->getAvailablePartnerBanks($paymentRegister, $journalId);

        $partnerBankId = data_get($paymentRegister->batches, '0.payment_values.partner_bank_id');

        if ($partnerBankId && $availablePartnerBanks->pluck('id')->contains($partnerBankId)) {
            return $partnerBankId;
        }

        return $availablePartnerBanks->first()?->id;
    }

    protected function setPaymentContext(PaymentRegister $paymentRegister, $currencyId, $paymentDate): void
    {
        if ($currencyId) {
            $paymentRegister->currency_id = $currencyId;
            $paymentRegister->currency = Currency::find($currencyId);
        }

        $paymentRegister->payment_date = $paymentDate;
    }

    protected function computeAmountToPay(PaymentRegister $paymentRegister, $currencyId, $paymentDate): ?float
    {
        if (! $currencyId || ! $paymentRegister->batches) {
            return null;
        }

        $this->setPaymentContext($paymentRegister, $currencyId, $paymentDate);

        return $paymentRegister->currency->round(
            $paymentRegister->getTotalAmountsToPay($paymentRegister->batches)['amount_by_default']
        );
    }

    protected function refreshAmount(PaymentRegister $paymentRegister, Set $set, Get $get): void
    {
        $amount = $this->computeAmountToPay($paymentRegister, $get('currency_id'), $get('payment_date'));

        if ($amount === null) {
            return;
        }

        $paymentRegister->amount = $amount;
        $paymentRegister->computeInstallmentsMode();

        $set('amount', $amount);
        $set('installments_mode', $paymentRegister->installments_mode);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this
            ->label(__('accounts::filament/resources/invoice/actions/pay-action.title'))
            ->color('success')
            ->schema(function (Schema $schema) {
                $paymentRegister = new PaymentRegister;

                try {
                    $paymentRegister->lines = $this->getRecord()->lines;
                    $paymentRegister->company = $this->getRecord()->company;
                    $paymentRegister->currency = $this->getRecord()->currency;
                    $paymentRegister->currency_id = $this->getRecord()->currency_id;
                    $paymentRegister->payment_type = $this->getRecord()->isInbound(true)
                        ? PaymentType::RECEIVE
                        : PaymentType::SEND;
                    $paymentRegister->computeBatches();
                    $paymentRegister->computeAvailableJournalIds();
                    $paymentRegister->journal_id = $paymentRegister->available_journal_ids[0] ?? null;
                    $paymentRegister->journal = Journal::find($paymentRegister->journal_id);

                    $paymentRegister->computePaymentMethodLineId();

                    $this->setPaymentContext(
                        $paymentRegister,
                        $paymentRegister->journal?->currency_id ?? $this->getRecord()->currency_id,
                        null
                    );

                    $amountsToPay = $paymentRegister->getTotalAmountsToPay($paymentRegister->batches);
                    $paymentRegister->amount = $amountsToPay['amount_by_default'];
                    $paymentRegister->computeInstallmentsMode();
                } catch (Exception $e) {
                    Notification::make()
                        ->title(__('accounts::filament/resources/invoice/actions/pay-action.notifications.payment-failed.title'))
                        ->body($e->getMessage())
                        ->danger()
                        ->send();
                }

                return $schema->components([
                    Group::make()
                        ->schema([
                            Select::make('journal_id')
                                ->relationship(
                                    'journal',
                                    'name',
                                    modifyQueryUsing: fn (Builder $query) => $query->whereIn('id', $paymentRegister->available_journal_ids)
                                )
                                ->label(__('accounts::filament/resources/invoice/actions/pay-action.form.fields.journal'))
                                ->searchable()
                                ->preload()
                                ->required()
                                ->live()
                                ->default(fn () => $paymentRegister->available_journal_ids[0] ?? null)
                                ->afterStateUpdated(function (Set $set, Get $get, Move $record) use ($paymentRegister) {
                                    $paymentRegister->journal_id = $get('journal_id');
                                    $paymentRegister->journal = Journal::find($get('journal_id'));
                                    $paymentRegister->computePaymentMethodLineId();

                                    $set('payment_method_line_id', $paymentRegister->payment_method_line_id);
                                    $set('partner_bank_id', $this->resolvePartnerBankId($paymentRegister, $get('journal_id')));

                                    $currencyId = $paymentRegister->journal?->currency_id ?? $record->currency_id;

                                    if ($currencyId != $get('currency_id')) {
                                        $set('currency_id', $currencyId);
                                        $this->refreshAmount($paymentRegister, $set, $get);
                                    }
                                }),

                            Select::make('payment_method_line_id')
                                ->label(__('accounts::filament/resources/invoice.form.tabs.other-information.fieldset.accounting.fields.payment-method'))
                                ->required()
                                ->searchable()
                                ->preload()
                                ->live()
                                ->default($paymentRegister->payment_method_line_id)
                                ->relationship(
                                    name: 'paymentMethodLine',
                                    titleAttribute: 'name',
                                    modifyQueryUsing: function (Builder $query, Get $get) {
                                        $journal = Journal::find($get('journal_id'));

                                        if (! $journal) {
                                            return $query->whereRaw('1 = 0');
                                        }

                                        $paymentMethodLineIds = $journal->getAvailablePaymentMethodLines(
                                            $this->getRecord()->isInbound(true)
                                                ? PaymentType::RECEIVE
                                                : PaymentType::SEND
                                        )->pluck('id');

                                        $query->whereIn('id', $paymentMethodLineIds);
                                    }
                                )
                                ->getOptionLabelFromRecordUsing(fn ($record) => $record->display_name)
                                ->afterStateUpdated(function (Set $set, Get $get) use ($paymentRegister) {
                                    $paymentRegister->payment_method_line_id = $get('payment_method_line_id');
                                    $paymentRegister->paymentMethodLine = PaymentMethodLine::find($get('payment_method_line_id'));
                                    $paymentRegister->journal = Journal::find($get('journal_id'));
                                    $paymentRegister->computeShowRequirePartnerBank();
                                }),
                            Select::make('partner_bank_id')
                                ->relationship(
                                    'partnerBank',
                                    'account_number',
                                    modifyQueryUsing: function (Builder $query, Get $get, $state) use ($paymentRegister) {
                                        $query
                                            ->withTrashed()
                                            ->where(hide_deleted_unless_selected($state))
                                            ->whereIn('id', $this->getAvailablePartnerBanks($paymentRegister, $get('journal_id'))->pluck('id'));
                                    }
                                )
                                ->getOptionLabelFromRecordUsing(function ($record): string {
                                    return $record->account_number.' - '.$record->bank?->name.trashed_label_suffix($record);
                                })
                                ->disableOptionWhen(function ($component, $value) {
                                    return is_trashed_option($component, $value);
                                })
                                ->label(__('accounts::filament/resources/invoice/actions/pay-action.form.fields.recipient-bank-account'))
                                ->default(fn () => $this->resolvePartnerBankId($paymentRegister, $paymentRegister->journal_id))
                                ->searchable()
                                ->preload()
                                ->required(function (Get $get) use ($paymentRegister) {
                                    $journal = Journal::find($get('journal_id'));

                                    if (! $journal) {
                                        return false;
                                    }

                                    $paymentRegister->journal = $journal;
                                    $paymentRegister->payment_method_line_id = $get('payment_method_line_id');
                                    $paymentRegister->paymentMethodLine = PaymentMethodLine::find($get('payment_method_line_id'));

                                    if (! $paymentRegister->paymentMethodLine) {
                                        return false;
                                    }

                                    $paymentRegister->computeShowRequirePartnerBank();

                                    return $paymentRegister->require_partner_bank_account && $paymentRegister->show_partner_bank_account;
                                })
                                ->visible(function (Get $get) use ($paymentRegister) {
                                    $journal = Journal::find($get('journal_id'));

                                    if (! $journal) {
                                        return false;
                                    }

                                    $paymentRegister->journal = $journal;
                                    $paymentRegister->payment_method_line_id = $get('payment_method_line_id');
                                    $paymentRegister->paymentMethodLine = PaymentMethodLine::find($get('payment_method_line_id'));

                                    if (! $paymentRegister->paymentMethodLine) {
                                        return false;
                                    }

                                    $paymentRegister->computeShowRequirePartnerBank();

                                    return $paymentRegister->show_partner_bank_account;
                                })
                                ->disabled($this->getRecord()->isInbound(true))
                                ->dehydrated(),
                        ]),

                    Group::make()
                        ->schema([
                            Group::make()
                                ->schema([
                                    Hidden::make('installments_mode')
                                        ->default($paymentRegister->installments_mode),
                                    TextInput::make('amount')
                                        ->label(__('accounts::filament/resources/invoice/actions/pay-action.form.fields.amount'))
                                        ->prefix(fn (Get $get) => Currency::find($get('currency_id'))?->symbol ?? '')
                                        ->default($paymentRegister->amount)
                                        ->required()
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (Set $set, Get $get, $state) use ($paymentRegister) {
                                            $this->setPaymentContext($paymentRegister, $get('currency_id'), $get('payment_date'));
                                            $paymentRegister->amount = $state;
                                            $paymentRegister->computeInstallmentsMode();
                                            $set('installments_mode', $paymentRegister->installments_mode);
                                        })
                                        ->helperText(function (Get $get) use ($paymentRegister) {
                                            $this->setPaymentContext($paymentRegister, $get('currency_id'), $get('payment_date'));
                                            $paymentRegister->amount = $get('amount') ?? $paymentRegister->amount;
                                            $paymentRegister->installments_mode = $get('installments_mode') ?? $paymentRegister->installments_mode;

                                            $switchValues = $paymentRegister->computeInstallmentsSwitchValues();

                                            if (! $switchValues['installments_switch_html']) {
                                                return null;
                                            }

                                            return new HtmlString($switchValues['installments_switch_html']);
                                        })
                                        ->hintAction(
                                            Action::make('toggleInstallments')
                                                ->label(function (Get $get) use ($paymentRegister) {
                                                    $installmentsMode = $get('installments_mode') ?? $paymentRegister->installments_mode;

                                                    return $installmentsMode === 'full' ? 'installments' : 'full amount';
                                                })
                                                ->link()
                                                ->action(function (Set $set, Get $get) use ($paymentRegister) {
                                                    $this->setPaymentContext($paymentRegister, $get('currency_id'), $get('payment_date'));
                                                    $switchValues = $paymentRegister->computeInstallmentsSwitchValues();

                                                    if ($switchValues['installments_switch_amount'] > 0) {
                                                        $paymentRegister->amount = $switchValues['installments_switch_amount'];
                                                        $paymentRegister->computeInstallmentsMode();

                                                        $set('amount', $paymentRegister->amount);
                                                        $set('installments_mode', $paymentRegister->installments_mode);
                                                    }
                                                })
                                        ),
                                    Select::make('currency_id')
                                        ->label(__('accounts::filament/resources/invoice/actions/pay-action.form.fields.currency'))
                                        ->relationship(
                                            name: 'currency',
                                            titleAttribute: 'name',
                                            modifyQueryUsing: fn (Builder $query) => $query->active(),
                                        )
                                        ->default(function ($record, Get $get) {
                                            $journal = Journal::find($get('journal_id'));

                                            if (! $journal) {
                                                return $record->currency_id;
                                            }

                                            return $journal->currency_id ?? $record->currency_id;
                                        })
                                        ->required()
                                        ->searchable()
                                        ->preload()
                                        ->required()
                                        ->live()
                                        ->afterStateUpdated(fn (Set $set, Get $get) => $this->refreshAmount($paymentRegister, $set, $get)),
                                ])
                                ->columns(2),
                            DatePicker::make('payment_date')
                                ->native(false)
                                ->label(__('accounts::filament/resources/invoice/actions/pay-action.form.fields.payment-date'))
                                ->default(now())
                                ->required()
                                ->live()
                                ->afterStateUpdated(function (Set $set, Get $get, ?string $old, Move $record) use ($paymentRegister) {
                                    if ($get('currency_id') == $record->currency_id) {
                                        return;
                                    }

                                    // Only replace the suggested figure, never one the user typed.
                                    $previous = $this->computeAmountToPay($paymentRegister, $get('currency_id'), $old);

                                    if ($previous !== null && $paymentRegister->currency->compareAmounts((float) $get('amount'), $previous) == 0) {
                                        $this->refreshAmount($paymentRegister, $set, $get);
                                    }
                                }),
                            TextInput::make('communication')
                                ->label(__('accounts::filament/resources/invoice/actions/pay-action.form.fields.communication'))
                                ->default(function ($record) {
                                    return $record->name;
                                })
                                ->required(),
                        ]),
                ])
                    ->columns(2);
            })
            ->action(function (Move $record, $data, Component $livewire): void {
                try {
                    $lineIds = $record->paymentTermLines
                        ->filter(fn ($line) => ! $line->reconciled)
                        ->pluck('id')
                        ->toArray();

                    $paymentRegister = PaymentRegister::create($data);

                    $paymentRegister->lines()->sync($lineIds);

                    $paymentRegister->refresh();

                    $paymentRegister->computeFromLines();

                    $paymentRegister->save();

                    AccountFacade::createPayments($paymentRegister);

                    $record->refresh();

                    if (method_exists($livewire, 'refreshFormData')) {
                        $livewire->refreshFormData(['state', 'payment_state', 'amount_residual']);
                    }

                    $livewire->dispatch('refreshInvoiceSummary');
                } catch (Throwable $e) {
                    Notification::make()
                        ->danger()
                        ->body($e->getMessage())
                        ->send();

                    $this->halt(shouldRollBackDatabaseTransaction: true);
                }
            })
            ->authorize(fn (): bool => Gate::allows('create', Payment::class)
                || Gate::allows('create', InvoicingPayment::class)
                || Gate::allows('create', AccountingPayment::class))
            ->hidden(function (Move $record) {
                return $record->state != MoveState::POSTED
                    || ! in_array($record->payment_state, [
                        PaymentState::NOT_PAID,
                        PaymentState::PARTIAL,
                        PaymentState::IN_PAYMENT,
                    ]);
            });
    }
}
