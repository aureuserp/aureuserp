<?php

namespace Webkul\Purchase\Filament\Admin\Clusters\Orders\Resources;

use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Pages\Page;
use Filament\Resources\ParentResourceRegistration;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Webkul\Account\Enums\MoveType;
use Webkul\Account\Filament\Resources\BillResource\Schemas\BillInfolist;
use Webkul\Invoice\Filament\Clusters\Vendors\Resources\BillResource as BaseBillResource;
use Webkul\Purchase\Filament\Admin\Clusters\Orders;
use Webkul\Purchase\Filament\Admin\Clusters\Orders\Resources\QuotationBillResource\Pages\EditBill;
use Webkul\Purchase\Filament\Admin\Clusters\Orders\Resources\QuotationBillResource\Pages\ManagePayments;
use Webkul\Purchase\Filament\Admin\Clusters\Orders\Resources\QuotationBillResource\Pages\ViewBill;
use Webkul\Purchase\Models\Bill;

class QuotationBillResource extends BaseBillResource
{
    protected static ?string $model = Bill::class;

    protected static ?string $parentResource = QuotationResource::class;

    protected static ?string $slug = 'bills';

    protected static ?string $recordTitleAttribute = 'name';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $cluster = Orders::class;

    public static function canAccess(): bool
    {
        $parentResource = static::$parentResource;

        return $parentResource::canAccess();
    }

    protected static function vendorDocumentTypes(): array
    {
        return [MoveType::IN_INVOICE, MoveType::IN_REFUND];
    }

    public static function table(Table $table): Table
    {
        return parent::table($table)->pushColumns([
            TextColumn::make('move_type')->label(__('purchases::models/order.matching.document-type'))->badge(),
        ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        $labels = 'purchases::models/order.matching.';
        $currency = fn (Get $get): ?string => $get('currency');

        return BillInfolist::configure($schema, static::class, [
            ...static::getCustomInfolistEntries(),
            TextEntry::make('purchase_variance_approval')
                ->label(__($labels.'approval-record'))
                ->state(function (Bill $record) use ($labels): ?string {
                    $approval = $record->currentPurchaseVarianceApproval();

                    return $approval ? __($labels.'approval-summary', [
                        'reviewer' => $approval->reviewer_name,
                        'date'     => $approval->approved_at,
                        'reason'   => $approval->reason,
                    ]) : null;
                })
                ->placeholder('—'),
            RepeatableEntry::make('purchase_price_differences')
                ->label(__($labels.'price-differences'))
                ->columnSpanFull()
                ->state(fn (Bill $record): array => $record->purchasePriceDifferences())
                ->placeholder(__($labels.'no-price-differences'))
                ->columns(4)
                ->schema([
                    TextEntry::make('product')->label(__($labels.'product')),
                    TextEntry::make('expected')->label(__($labels.'expected'))->money($currency),
                    TextEntry::make('billed')->label(__($labels.'billed'))->money($currency),
                    TextEntry::make('difference')->label(__($labels.'difference'))->money($currency)->color('warning'),
                ]),
        ]);
    }

    public static function getParentResourceRegistration(): ?ParentResourceRegistration
    {
        return QuotationResource::asParent()
            ->relationship('bills')
            ->inverseRelationship('purchaseOrders');
    }

    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            ViewBill::class,
            EditBill::class,
            ManagePayments::class,
        ]);
    }

    public static function getPages(): array
    {
        return [
            'view'     => ViewBill::route('/{record}/view'),
            'edit'     => EditBill::route('/{record}/edit'),
            'payments' => ManagePayments::route('/{record}/payments'),
        ];
    }
}
