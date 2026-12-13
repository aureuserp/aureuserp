<?php

namespace Webkul\Purchase\Filament\Admin\Clusters\Orders\Resources\QuotationBillResource\Pages;

use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Utilities\Get;
use Webkul\Account\Enums\MoveState;
use Webkul\Account\Enums\MoveType;
use Webkul\Invoice\Filament\Clusters\Vendors\Resources\BillResource\Pages\ViewBill as BaseViewBill;
use Webkul\Purchase\Filament\Admin\Clusters\Orders\Resources\QuotationBillResource;
use Webkul\Purchase\Models\Bill;
use Webkul\Security\Models\User;

class ViewBill extends BaseViewBill
{
    protected static string $resource = QuotationBillResource::class;

    protected function getHeaderActions(): array
    {
        $labels = 'purchases::models/order.matching.';

        return [
            ...parent::getHeaderActions(),
            Action::make('approvePurchaseVariance')
                ->label(__($labels.'approve'))
                ->authorize(fn (Bill $record): bool => ($user = Filament::auth()->user()) instanceof User && $record->canApprovePurchaseVariance($user))
                ->visible(fn (Bill $record): bool => $record->state === MoveState::POSTED && $record->move_type === MoveType::IN_INVOICE && $record->purchaseVarianceNeedsApproval())
                ->fillForm(function (Bill $record) use ($labels): array {
                    $snapshot = $record->purchaseVarianceSnapshot();
                    $quantity = collect($snapshot['quantity'] ?? [])->map(fn (array $row): string => __($labels.'quantity-summary', $row));
                    $prices = collect($snapshot['price'] ?? [])->map(fn (array $row): string => __($labels.'price-summary', $row));

                    $unmatched = collect($snapshot['unmatched'] ?? [])->map(fn (array $row): string => __($labels.'unmatched-summary', $row));

                    return ['fingerprint' => $record->varianceFingerprint($snapshot), 'review' => $prices->concat($quantity)->concat($unmatched)->all()];
                })
                ->schema([
                    Hidden::make('fingerprint')->required(),
                    TextEntry::make('review')->label(__($labels.'review'))->state(fn (Get $get): array => $get('review') ?? [])->listWithLineBreaks(),
                    Textarea::make('reason')->label(__($labels.'reason'))->required()->maxLength(2000),
                ])
                ->action(function (Bill $record, array $data): void {
                    $user = Filament::auth()->user();
                    abort_unless($user instanceof User, 403);
                    $record->approvePurchaseVariance($user, $data['reason'], $data['fingerprint']);
                }),
        ];
    }
}
