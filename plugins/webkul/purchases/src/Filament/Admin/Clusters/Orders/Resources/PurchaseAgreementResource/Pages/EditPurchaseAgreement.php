<?php

namespace Webkul\Purchase\Filament\Admin\Clusters\Orders\Resources\PurchaseAgreementResource\Pages;

use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Webkul\Chatter\Filament\Actions\ChatterAction;
use Webkul\Purchase\Enums\RequisitionState;
use Webkul\Purchase\Filament\Admin\Clusters\Orders\Resources\PurchaseAgreementResource;
use Webkul\Purchase\Models\Requisition;
use Webkul\Support\Filament\Concerns\HandlesCrossCompanyException;
use Webkul\Support\Filament\Concerns\HasRepeaterColumnManager;
use Webkul\Support\SupportServiceProvider;
use Webkul\Support\Traits\HasRecordNavigationTabs;
use Webkul\Support\Traits\RefreshesRecordState;

class EditPurchaseAgreement extends EditRecord
{
    use HandlesCrossCompanyException;

    protected ?bool $hasDatabaseTransactions = true;

    use HasRecordNavigationTabs;
    use HasRepeaterColumnManager;
    use RefreshesRecordState;

    protected static string $resource = PurchaseAgreementResource::class;

    protected function getSavedNotification(): Notification
    {
        return Notification::make()
            ->success()
            ->title(__('purchases::filament/admin/clusters/orders/resources/purchase-agreement/pages/edit-purchase-agreement.notification.title'))
            ->body(__('purchases::filament/admin/clusters/orders/resources/purchase-agreement/pages/edit-purchase-agreement.notification.body'));
    }

    protected function getHeaderActions(): array
    {
        return [
            ChatterAction::make()
                ->resource(static::$resource)
                ->activityPlans($this->getRecord()->activityPlans()),
            Action::make('confirm')
                ->label(__('purchases::filament/admin/clusters/orders/resources/purchase-agreement/pages/edit-purchase-agreement.header-actions.confirm.label'))
                ->color('primary')
                ->action(function (): void {
                    $record = $this->getRecord();

                    if (! PurchaseAgreementResource::canBeConfirmed($record)) {
                        Notification::make()
                            ->danger()
                            ->title(__('purchases::filament/admin/clusters/orders/resources/purchase-agreement/pages/edit-purchase-agreement.header-actions.confirm.notification.unable.title'))
                            ->body(__('purchases::filament/admin/clusters/orders/resources/purchase-agreement/pages/edit-purchase-agreement.header-actions.confirm.notification.unable.body'))
                            ->send();

                        return;
                    }

                    $record->update([
                        'state' => RequisitionState::CONFIRMED,
                    ]);

                    $this->fillForm();
                })
                ->visible(fn () => $this->getRecord()->state == RequisitionState::DRAFT),
            Action::make('close')
                ->label(__('purchases::filament/admin/clusters/orders/resources/purchase-agreement/pages/edit-purchase-agreement.header-actions.close.label'))
                ->color('primary')
                ->action(function (): void {
                    $record = $this->getRecord();

                    if (! PurchaseAgreementResource::canBeClosed($record)) {
                        Notification::make()
                            ->danger()
                            ->title(__('purchases::filament/admin/clusters/orders/resources/purchase-agreement/pages/edit-purchase-agreement.header-actions.close.notification.warning.title'))
                            ->body(__('purchases::filament/admin/clusters/orders/resources/purchase-agreement/pages/edit-purchase-agreement.header-actions.close.notification.warning.body'))
                            ->send();

                        return;
                    }

                    $this->getRecord()->update([
                        'state' => RequisitionState::CLOSED,
                    ]);

                    $this->fillForm();
                })
                ->visible(fn () => $this->getRecord()->state == RequisitionState::CONFIRMED),
            Action::make('cancelRecord')
                ->label(__('purchases::filament/admin/clusters/orders/resources/purchase-agreement/pages/edit-purchase-agreement.header-actions.cancel.label'))
                ->color('gray')
                ->action(function (): void {
                    $this->getRecord()->update([
                        'state' => RequisitionState::CANCELED,
                    ]);

                    $this->fillForm();
                })
                ->visible(fn () => ! in_array($this->getRecord()->state, [
                    RequisitionState::CLOSED,
                    RequisitionState::CANCELED,
                ])),
            Action::make('print')
                ->label(__('purchases::filament/admin/clusters/orders/resources/purchase-agreement/pages/edit-purchase-agreement.header-actions.print.label'))
                ->icon('heroicon-o-printer')
                ->color('gray')
                ->action(function (Requisition $record) {
                    $html = view('purchases::filament.admin.clusters.orders.purchase-agreements.print', [
                        'records' => collect([$record]),
                    ])->render();

                    if (SupportServiceProvider::isRtl()) {
                        $html = prepare_rtl_html($html);
                    }

                    $pdf = Pdf::loadHTML($html);

                    $pdf->setPaper('a4', 'portrait');

                    return response()->streamDownload(function () use ($pdf): void {
                        echo $pdf->output();
                    }, 'Purchase Agreement-'.str_replace('/', '_', $record->name).'.pdf');
                }),
            DeleteAction::make()
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title(__('purchases::filament/admin/clusters/orders/resources/purchase-agreement/pages/edit-purchase-agreement.header-actions.delete.notification.title'))
                        ->body(__('purchases::filament/admin/clusters/orders/resources/purchase-agreement/pages/edit-purchase-agreement.header-actions.delete.notification.body')),
                ),
        ];
    }
}
