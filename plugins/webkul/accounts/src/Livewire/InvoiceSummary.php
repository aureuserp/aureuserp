<?php

namespace Webkul\Account\Livewire;

use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Notifications\Notification;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Livewire\Component;
use Throwable;
use Webkul\Account\Enums\MoveType;
use Webkul\Account\Exceptions\PostingException;
use Webkul\Account\Facades\Account as AccountFacade;
use Webkul\Account\Filament\Resources\BillResource;
use Webkul\Account\Filament\Resources\CreditNoteResource;
use Webkul\Account\Filament\Resources\InvoiceResource;
use Webkul\Account\Filament\Resources\PaymentResource;
use Webkul\Account\Filament\Resources\RefundResource;
use Webkul\Account\Models\MoveLine;
use Webkul\Account\Models\PartialReconcile;
use Webkul\Account\Models\Payment;

class InvoiceSummary extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public $record = null;

    public $subtotal = 0;

    public $totalDiscount = 0;

    public $totalTax = 0;

    public $grandTotal = 0;

    public $amountTax = 0;

    public $rounding = 0;

    public $currency = null;

    public $reconcilablePayments = null;

    public $reconciledPayments = null;

    protected $listeners = [
        'itemUpdated'           => 'refreshSummary',
        'refreshInvoiceSummary' => 'refreshFromRecord',
    ];

    public function refreshSummary($totals)
    {
        $this->subtotal = $totals['subtotal'];
        $this->totalTax = $totals['totalTax'];
        $this->grandTotal = $totals['grandTotal'];
        $this->amountTax = $totals['totalTax'];
        $this->rounding = $totals['rounding'];
    }

    public function refreshFromRecord()
    {
        $this->record?->refresh();
    }

    public function reconcileAction(): Action
    {
        return Action::make('reconcile')
            ->label(__('accounts::filament/resources/invoice.summary.actions.reconcile.label'))
            ->icon('heroicon-o-check-circle')
            ->size('xs')
            ->record($this->record)
            ->authorize('update')
            ->requiresConfirmation()
            ->action(function (array $arguments) {
                abort_unless(in_array($arguments['lineId'], array_column($this->record->getReconcilablePayments()['lines'], 'id')), 404);

                $lines = MoveLine::where('id', $arguments['lineId'])->get();

                $lines = $lines->merge($this->record->lines->filter(fn ($line) => $line->account_id == $lines->first()->account_id && ! $line->reconciled
                ));

                AccountFacade::reconcile($lines);
            })
            ->after(fn () => $this->js('window.location.reload()'));
    }

    public function unReconcileAction(): Action
    {
        return Action::make('unReconcile')
            ->label(__('accounts::filament/resources/invoice.summary.actions.unreconcile.label'))
            ->icon('heroicon-o-x-circle')
            ->size('xs')
            ->record($this->record)
            ->authorize('update')
            ->requiresConfirmation()
            ->action(function (array $arguments, Action $action) {
                abort_unless(in_array($arguments['partial_id'], array_column($this->record->getReconciledPayments()['lines'], 'partial_id')), 404);

                $partialReconcile = PartialReconcile::find($arguments['partial_id']);

                try {
                    AccountFacade::unReconcile($partialReconcile);
                } catch (Throwable $exception) {
                    if (! $exception instanceof PostingException) {
                        report($exception);
                    }

                    Notification::make()
                        ->danger()
                        ->title(__('accounts::filament/resources/invoice.summary.actions.unreconcile.notification.error.title'))
                        ->body($exception instanceof PostingException
                            ? $exception->getMessage()
                            : __('accounts::system.posting.unexpected-error'))
                        ->send();

                    $action->halt();
                }
            })
            ->after(fn () => $this->js('window.location.reload()'));
    }

    public function getResourceUrl($record): ?string
    {
        $payment = Payment::find($record['account_payment_id']);

        return match ($record['move_type']) {
            MoveType::OUT_INVOICE => InvoiceResource::getUrl('view', ['record' => $record['move_id']]),
            MoveType::IN_INVOICE  => BillResource::getUrl('view', ['record' => $record['move_id']]),
            MoveType::OUT_REFUND  => CreditNoteResource::getUrl('view', ['record' => $record['move_id']]),
            MoveType::IN_REFUND   => RefundResource::getUrl('view', ['record' => $record['move_id']]),
            MoveType::ENTRY       => $payment ? PaymentResource::getUrl('view', ['record' => $payment->id]) : null,
        };
    }

    public function render()
    {
        $this->reconcilablePayments = $this->record?->getReconcilablePayments();

        $this->reconciledPayments = $this->record?->getReconciledPayments();

        return view('accounts::livewire/invoice-summary');
    }
}
