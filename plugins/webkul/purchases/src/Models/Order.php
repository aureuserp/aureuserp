<?php

namespace Webkul\Purchase\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Auth;
use Throwable;
use Webkul\Account\Models\FiscalPosition;
use Webkul\Account\Models\Incoterm;
use Webkul\Account\Models\Partner;
use Webkul\Account\Models\PaymentTerm;
use Webkul\Chatter\Traits\HasChatter;
use Webkul\Chatter\Traits\HasLogActivity;
use Webkul\Field\Traits\HasCustomFields;
use Webkul\Inventory\Models\OperationType;
use Webkul\Inventory\Models\ProcurementGroup;
use Webkul\Inventory\Models\Receipt;
use Webkul\Purchase\Database\Factories\OrderFactory;
use Webkul\Purchase\Enums\OrderInvoiceStatus;
use Webkul\Purchase\Enums\OrderReceiptStatus;
use Webkul\Purchase\Enums\OrderState;
use Webkul\Purchase\Filament\Admin\Clusters\Orders\Resources\PurchaseOrderResource;
use Webkul\Purchase\Filament\Admin\Clusters\Orders\Resources\QuotationResource;
use Webkul\Security\Models\User;
use Webkul\Security\Traits\HasOwnershipScope;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\Currency;
use Webkul\Support\Services\SequenceService;
use Webkul\Support\Traits\BelongsToCompany;
use Webkul\Support\Traits\ChecksCompanyConsistency;

class Order extends Model
{
    use BelongsToCompany;
    use ChecksCompanyConsistency;
    use HasChatter, HasCustomFields, HasFactory, HasLogActivity, HasOwnershipScope;

    public const ACTIVITY_PLAN_PLUGIN = 'purchases';

    protected $table = 'purchases_orders';

    protected $fillable = [
        'name',
        'description',
        'priority',
        'origin',
        'partner_reference',
        'state',
        'invoice_status',
        'receipt_status',
        'untaxed_amount',
        'tax_amount',
        'total_amount',
        'total_cc_amount',
        'currency_rate',
        'mail_reminder_confirmed',
        'mail_reception_confirmed',
        'mail_reception_declined',
        'invoice_count',
        'ordered_at',
        'approved_at',
        'planned_at',
        'calendar_start_at',
        'incoterm_location',
        'effective_date',
        'report_grids',
        'requisition_id',
        'purchases_group_id',
        'partner_id',
        'currency_id',
        'fiscal_position_id',
        'payment_term_id',
        'incoterm_id',
        'user_id',
        'company_id',
        'creator_id',
        'operation_type_id',
        'destination_address_id',
        'procurement_group_id',
    ];

    protected $casts = [
        'state'                    => OrderState::class,
        'invoice_status'           => OrderInvoiceStatus::class,
        'receipt_status'           => OrderReceiptStatus::class,
        'mail_reminder_confirmed'  => 'boolean',
        'mail_reception_confirmed' => 'boolean',
        'mail_reception_declined'  => 'boolean',
        'report_grids'             => 'boolean',
        'ordered_at'               => 'datetime',
        'approved_at'              => 'datetime',
        'planned_at'               => 'datetime',
        'calendar_start_at'        => 'datetime',
        'effective_date'           => 'datetime',
        'untaxed_amount'           => 'decimal:4',
    ];

    public function getModelTitle(): string
    {
        return match ($this->state) {
            OrderState::PURCHASE, OrderState::DONE => __('purchases::models/order.titles.purchase-order'),
            default                                => __('purchases::models/order.titles.quotation'),
        };
    }

    public function getLogAttributeLabels(): array
    {
        return [
            'state'             => __('purchases::models/order.log-attributes.state'),
            'untaxed_amount'    => __('purchases::models/order.log-attributes.untaxed-amount'),
            'partner_reference' => __('purchases::models/order.log-attributes.partner-reference'),
            'origin'            => __('purchases::models/order.log-attributes.origin'),
            'partner.name'      => __('purchases::models/order.log-attributes.partner'),
            'user.name'         => __('purchases::models/order.log-attributes.buyer'),
            'paymentTerm.name'  => __('purchases::models/order.log-attributes.payment-term'),
            'fiscalPosition'    => __('purchases::models/order.log-attributes.fiscal-position'),
        ];
    }

    public function getQtyToInvoiceAttribute()
    {
        return $this->lines->sum('qty_to_invoice');
    }

    public function requisition(): BelongsTo
    {
        return $this->belongsTo(Requisition::class)->withTrashed();
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(OrderGroup::class);
    }

    public function partner(): BelongsTo
    {
        return $this->belongsTo(Partner::class)->withTrashed();
    }

    public function fiscalPosition(): BelongsTo
    {
        return $this->belongsTo(FiscalPosition::class);
    }

    public function paymentTerm(): BelongsTo
    {
        return $this->belongsTo(PaymentTerm::class);
    }

    public function incoterm(): BelongsTo
    {
        return $this->belongsTo(Incoterm::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function destinationAddress(): BelongsTo
    {
        return $this->belongsTo(Partner::class, 'destination_address_id');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(OrderLine::class, 'order_id')->orderBy('id');
    }

    public function accountMoves(): BelongsToMany
    {
        return $this->belongsToMany(AccountMove::class, 'purchases_order_account_moves', 'order_id', 'move_id');
    }

    public function bills(): BelongsToMany
    {
        return $this->belongsToMany(Bill::class, 'purchases_order_account_moves', 'order_id', 'move_id');
    }

    public function operationType(): BelongsTo
    {
        return $this->belongsTo(OperationType::class, 'operation_type_id');
    }

    public function operations(): BelongsToMany
    {
        return $this->belongsToMany(Receipt::class, 'purchases_order_operations', 'purchase_order_id', 'inventory_operation_id');
    }

    public function procurementGroup(): BelongsTo
    {
        return $this->belongsTo(ProcurementGroup::class, 'procurement_group_id');
    }

    public function getChatterResourceUrl(): string
    {
        $resource = in_array($this->state, [OrderState::PURCHASE, OrderState::DONE])
            ? PurchaseOrderResource::class
            : QuotationResource::class;

        try {
            return $resource::getUrl('view', ['record' => $this->getKey()], panel: 'admin');
        } catch (Throwable $e) {
            return '';
        }
    }

    public function getChatterLink(): string
    {
        $url = $this->getChatterResourceUrl();

        if (! $url) {
            return e($this->name);
        }

        return '<a href="'.e($url).'" target="_blank" class="fi-color fi-color-primary fi-text-color-600 dark:fi-text-color-300 fi-link fi-size-sm">'.e($this->name).'</a>';
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order): void {
            $order->creator_id ??= Auth::id();

            $order->calendar_start_at ??= $order->ordered_at;

            $order->state ??= OrderState::DRAFT;
        });

        static::saving(function ($order): void {
            $order->computeCurrencyRate();

            $order->updateName();
        });

        static::created(function ($order): void {
            $order->update(['name' => $order->name]);
        });
    }

    public function computeCurrencyRate(): void
    {
        if (! float_is_zero((float) $this->currency_rate, precisionDigits: 6) && ! $this->shouldRefreshCurrencyRate()) {
            return;
        }

        $companyCurrencyId = Company::withTrashed()->whereKey($this->company_id)->value('currency_id');

        if ($companyCurrencyId && $this->currency_id && (int) $this->currency_id !== (int) $companyCurrencyId) {
            $companyCurrency = Currency::find($companyCurrencyId);
            $orderCurrency = Currency::find($this->currency_id);

            $this->currency_rate = ($companyCurrency && $orderCurrency)
                ? (float) $orderCurrency->getConversionRate(
                    $companyCurrency,
                    $orderCurrency,
                    Company::withTrashed()->find($this->company_id),
                    ($this->ordered_at ?? now())->toDateString(),
                )
                : 1.0;
        } else {
            $this->currency_rate = 1.0;
        }
    }

    protected function shouldRefreshCurrencyRate(): bool
    {
        if (! $this->exists || $this->wasRecentlyCreated) {
            return false;
        }

        if ($this->isDirty('currency_id')) {
            return true;
        }

        return $this->isDirty('ordered_at')
            && in_array($this->state, [OrderState::DRAFT, OrderState::SENT], true);
    }

    public function updateName()
    {
        if (filled($this->name)) {
            return;
        }

        $this->name = SequenceService::next('purchases.order', $this->company_id, [
            'name'         => 'Purchase Order',
            'prefix'       => 'PO/',
            'initial_from' => static::withoutGlobalScopes(),
        ]);
    }

    protected static function newFactory(): OrderFactory
    {
        return OrderFactory::new();
    }

    public function companyConsistentFields(): array
    {
        return [
            'fiscal_position_id' => FiscalPosition::class,
            'payment_term_id'    => PaymentTerm::class,
            'operation_type_id'  => OperationType::class,
            'requisition_id'     => Requisition::class,
        ];
    }
}
