<?php

namespace Webkul\Sale\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Throwable;
use Webkul\Account\Models\FiscalPosition;
use Webkul\Account\Models\Journal;
use Webkul\Account\Models\Move;
use Webkul\Account\Models\PaymentTerm;
use Webkul\Chatter\Traits\HasChatter;
use Webkul\Chatter\Traits\HasLogActivity;
use Webkul\Field\Traits\HasCustomFields;
use Webkul\Inventory\Enums\MoveState;
use Webkul\Inventory\Models\Move as InventoryMove;
use Webkul\Inventory\Models\Operation;
use Webkul\Inventory\Models\ProcurementGroup;
use Webkul\Inventory\Models\Warehouse;
use Webkul\Partner\Enums\AddressType;
use Webkul\PluginManager\Package;
use Webkul\Product\Models\PriceList;
use Webkul\Sale\Database\Factories\OrderFactory;
use Webkul\Sale\Enums\InvoiceStatus;
use Webkul\Sale\Enums\OrderDeliveryStatus;
use Webkul\Sale\Enums\OrderState;
use Webkul\Sale\Filament\Clusters\Orders\Resources\OrderResource;
use Webkul\Sale\Filament\Clusters\Orders\Resources\QuotationResource;
use Webkul\Security\Models\User;
use Webkul\Security\Traits\HasOwnershipScope;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\Currency;
use Webkul\Support\Models\UtmCampaign;
use Webkul\Support\Models\UTMMedium;
use Webkul\Support\Models\UTMSource;
use Webkul\Support\Services\SequenceService;
use Webkul\Support\Traits\BelongsToCompany;
use Webkul\Support\Traits\ChecksCompanyConsistency;

class Order extends Model
{
    use BelongsToCompany;
    use ChecksCompanyConsistency;
    use HasChatter, HasCustomFields, HasFactory, HasLogActivity, HasOwnershipScope, SoftDeletes;

    public const ACTIVITY_PLAN_PLUGIN = 'sales';

    protected $table = 'sales_orders';

    protected $fillable = [
        'utm_source_id',
        'medium_id',
        'company_id',
        'partner_id',
        'journal_id',
        'partner_invoice_id',
        'partner_shipping_id',
        'fiscal_position_id',
        'sale_order_template_id',
        'payment_term_id',
        'currency_id',
        'user_id',
        'team_id',
        'creator_id',
        'campaign_id',
        'access_token',
        'name',
        'state',
        'client_order_ref',
        'origin',
        'reference',
        'signed_by',
        'invoice_status',
        'validity_date',
        'note',
        'locked',
        'commitment_date',
        'date_order',
        'signed_on',
        'prepayment_percent',
        'require_signature',
        'require_payment',
        'currency_rate',
        'amount_untaxed',
        'amount_tax',
        'amount_total',
        'warehouse_id',
        'procurement_group_id',
        'price_list_id',
    ];

    protected $casts = [
        'state'           => OrderState::class,
        'invoice_status'  => InvoiceStatus::class,
        'delivery_status' => OrderDeliveryStatus::class,
        'amount_tax'      => 'decimal:4',
        'amount_total'    => 'decimal:4',
        'amount_untaxed'  => 'decimal:4',
        'commitment_date' => 'date',
        'validity_date'   => 'date',
        'date_order'      => 'date',
        'signed_on'       => 'date',
        'locked'          => 'boolean',
    ];

    public function getLogAttributeLabels(): array
    {
        return [
            'state'               => __('sales::models/order.log-attributes.state'),
            'locked'              => __('sales::models/order.log-attributes.locked'),
            'amount_untaxed'      => __('sales::models/order.log-attributes.amount-untaxed'),
            'amount_total'        => __('sales::models/order.log-attributes.amount-total'),
            'partner.name'        => __('sales::models/order.log-attributes.partner'),
            'user.name'           => __('sales::models/order.log-attributes.sales-person'),
            'team.name'           => __('sales::models/order.log-attributes.sales-team'),
            'paymentTerm.name'    => __('sales::models/order.log-attributes.payment-term'),
            'fiscalPosition.name' => __('sales::models/order.log-attributes.fiscal-position'),
        ];
    }

    public function getModelTitle(): string
    {
        return match ($this->state) {
            OrderState::SALE => __('sales::models/order.titles.sales-order'),
            default          => __('sales::models/order.titles.quotation'),
        };
    }

    public function company()
    {
        return $this->belongsTo(Company::class)->withTrashed();
    }

    public function orderLines()
    {
        return $this->hasMany(OrderLine::class, 'order_id');
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class)->withTrashed();
    }

    public function priceList()
    {
        return $this->belongsTo(PriceList::class, 'price_list_id');
    }

    public function getQtyToInvoiceAttribute()
    {
        return $this->lines->sum('qty_to_invoice');
    }

    public function campaign()
    {
        return $this->belongsTo(UtmCampaign::class, 'campaign_id');
    }

    public function journal()
    {
        return $this->belongsTo(Journal::class);
    }

    public function accountMoves(): BelongsToMany
    {
        return $this->belongsToMany(Move::class, 'sales_order_invoices', 'order_id', 'move_id');
    }

    public function invoices(): BelongsToMany
    {
        return $this->belongsToMany(Invoice::class, 'sales_order_invoices', 'order_id', 'move_id');
    }

    public function partnerInvoice()
    {
        return $this->belongsTo(Partner::class, 'partner_invoice_id');
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'sales_order_tags', 'order_id', 'tag_id');
    }

    public function partnerShipping()
    {
        return $this->belongsTo(Partner::class, 'partner_shipping_id');
    }

    public function fiscalPosition()
    {
        return $this->belongsTo(FiscalPosition::class);
    }

    public function paymentTerm()
    {
        return $this->belongsTo(PaymentTerm::class);
    }

    public function currency()
    {
        return $this->belongsTo(Currency::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function utmSource()
    {
        return $this->belongsTo(UTMSource::class, 'utm_source_id');
    }

    public function medium()
    {
        return $this->belongsTo(UTMMedium::class);
    }

    public function lines()
    {
        return $this->hasMany(OrderLine::class, 'order_id');
    }

    public function optionalLines()
    {
        return $this->hasMany(OrderOption::class, 'order_id');
    }

    public function quotationTemplate()
    {
        return $this->belongsTo(OrderTemplate::class, 'sale_order_template_id');
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function procurementGroup(): BelongsTo
    {
        return $this->belongsTo(ProcurementGroup::class, 'procurement_group_id');
    }

    public function operations(): HasMany
    {
        return $this->hasMany(Operation::class, 'sale_order_id');
    }

    public function updateName()
    {
        if (filled($this->name)) {
            return;
        }

        $this->name = SequenceService::next('sales.order', $this->company_id, [
            'name'         => 'Sales Order',
            'prefix'       => 'SO/',
            'initial_from' => static::withoutGlobalScopes(),
        ]);
    }

    public function handleOrderCreation()
    {
        $authUser = Auth::user();

        $this->creator_id ??= $authUser->id;
        $this->user_id ??= $authUser->id;
        $this->company_id ??= current_company_id();

        $this->state ??= OrderState::DRAFT;

        if ($this->partner_id) {
            $this->partner_shipping_id ??= $this->partnerAddressId(AddressType::DELIVERY);
            $this->partner_invoice_id ??= $this->partnerAddressId(AddressType::INVOICE);
        }
    }

    public function partnerAddressId(AddressType $type): int
    {
        return Partner::find($this->partner_id)->addresses()->where('sub_type', $type)->orderBy('id')->value('id')
            ?? $this->partner_id;
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($order) {
            $order->handleOrderCreation();

            $order->computeWarehouseId();
        });

        static::updating(function ($order) {
            if ($order->getOriginal('partner_id') && $order->isDirty('partner_id')) {
                if (! $order->isDirty('partner_shipping_id')) {
                    $order->partner_shipping_id = $order->partnerAddressId(AddressType::DELIVERY);
                }

                if (! $order->isDirty('partner_invoice_id')) {
                    $order->partner_invoice_id = $order->partnerAddressId(AddressType::INVOICE);
                }
            }
        });

        static::saving(function ($order) {
            $order->computeCurrencyId();

            $order->updateName();

            $order->lines->each->update(['state' => $order->state]);
        });

        static::created(function ($order) {
            $order->update(['name' => $order->name]);
        });

        static::updated(function ($order) {
            if (! $order->wasChanged('commitment_date') || ! Package::isPluginInstalled('inventories')) {
                return;
            }

            foreach ($order->lines as $line) {
                $date = $order->commitment_date ?? $line->expected_date;

                $moves = $line->inventoryMoves;

                while ($moves->isNotEmpty()) {
                    InventoryMove::whereIn('id', $moves->pluck('id'))
                        ->whereNotIn('state', [MoveState::DONE, MoveState::CANCELED])
                        ->update(['deadline' => $date, 'scheduled_at' => $date]);

                    $moves = $moves->flatMap->moveOrigins->unique('id')->whereNotNull('operation_id')->whereNull('purchase_order_line_id');
                }
            }

            $order->operations->each(fn ($operation) => $operation->refresh()->save());
        });
    }

    public function getChatterResourceUrl(): string
    {
        $resource = $this->state === OrderState::SALE
            ? OrderResource::class
            : QuotationResource::class;

        try {
            return $resource::getUrl('view', ['record' => $this->getKey()], panel: 'admin');
        } catch (Throwable $e) {
            return '';
        }
    }

    public function computeCurrencyId(): void
    {
        $priceListCurrencyId = $this->price_list_id
            ? PriceList::query()->whereKey($this->price_list_id)->value('currency_id')
            : null;

        $companyCurrencyId = Company::query()->whereKey($this->company_id)->value('currency_id');

        $this->currency_id = $priceListCurrencyId
            ?? $companyCurrencyId
            ?? $this->currency_id
            ?? default_currency_id();

        if ($companyCurrencyId && $this->currency_id && (int) $this->currency_id !== (int) $companyCurrencyId) {
            $companyCurrency = Currency::find($companyCurrencyId);
            $orderCurrency   = Currency::find($this->currency_id);

            $this->currency_rate = ($companyCurrency && $orderCurrency)
                ? (float) $orderCurrency->getConversionRate($companyCurrency, $orderCurrency)
                : 1.0;
        } else {
            $this->currency_rate = 1.0;
        }
    }

    public function computeWarehouseId()
    {
        if (! Package::isPluginInstalled('inventories')) {
            return;
        }

        $this->warehouse_id ??= Warehouse::where('company_id', $this->company_id)->first()?->id;
    }

    protected static function newFactory(): OrderFactory
    {
        return OrderFactory::new();
    }

    public function companyConsistentFields(): array
    {
        return [
            'warehouse_id'       => Warehouse::class,
            'fiscal_position_id' => FiscalPosition::class,
            'payment_term_id'    => PaymentTerm::class,
            'journal_id'         => Journal::class,
        ];
    }
}
