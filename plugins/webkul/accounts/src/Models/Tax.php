<?php

namespace Webkul\Account\Models;

use Exception;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Webkul\Account\Database\Factories\TaxFactory;
use Webkul\Account\Enums\AmountType;
use Webkul\Account\Enums\DocumentType;
use Webkul\Account\Enums\RepartitionType;
use Webkul\Account\Enums\TaxIncludeOverride;
use Webkul\Account\Enums\TypeTaxUse;
use Webkul\Account\Exceptions\InvalidTaxFormulaException;
use Webkul\Account\Services\TaxFormulaEvaluator;
use Webkul\Account\Settings\TaxesSettings;
use Webkul\Field\Traits\HasCustomFields;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\Country;
use Webkul\Support\Traits\BelongsToCompany;

class Tax extends Model implements Sortable
{
    use BelongsToCompany;
    use HasCustomFields, HasFactory, SortableTrait;

    protected $table = 'accounts_taxes';

    protected $fillable = [
        'sort',
        'company_id',
        'tax_group_id',
        'cash_basis_transition_account_id',
        'country_id',
        'creator_id',
        'type_tax_use',
        'tax_scope',
        'amount_type',
        'formula',
        'price_include_override',
        'tax_exigibility',
        'name',
        'description',
        'invoice_label',
        'invoice_legal_notes',
        'amount',
        'is_active',
        'include_base_amount',
        'is_base_affected',
        'analytic',
    ];

    protected $casts = [
        'amount_type'            => AmountType::class,
        'type_tax_use'           => TypeTaxUse::class,
        'price_include_override' => TaxIncludeOverride::class,
    ];

    public $sortable = [
        'order_column_name'  => 'sort',
        'sort_when_creating' => true,
    ];

    public function company()
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function taxGroup()
    {
        return $this->belongsTo(TaxGroup::class, 'tax_group_id');
    }

    public function cashBasisTransitionAccount()
    {
        return $this->belongsTo(Account::class, 'cash_basis_transition_account_id');
    }

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }

    public static function forProduct(Model $product, TypeTaxUse $type, ?int $companyId = null): array
    {
        $relation = $type === TypeTaxUse::SALE ? 'productTaxes' : 'supplierTaxes';

        $taxes = $product->{$relation};

        $companyId = $companyId ?: current_company_id();

        if ($companyId) {
            $taxes = $taxes->filter(
                fn (self $tax) => $tax->company_id === null || (int) $tax->company_id === (int) $companyId,
            );
        }

        return $taxes->pluck('id')->all();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function childrenTaxes()
    {
        return $this->belongsToMany(self::class, 'accounts_tax_taxes', 'parent_tax_id', 'child_tax_id');
    }

    public function invoiceRepartitionLines()
    {
        return $this->hasMany(TaxPartition::class, 'tax_id')
            ->where('document_type', DocumentType::INVOICE);
    }

    public function refundRepartitionLines()
    {
        return $this->hasMany(TaxPartition::class, 'tax_id')
            ->where('document_type', DocumentType::REFUND);
    }

    public function getHasNegativeFactorAttribute(): bool
    {
        return $this->invoiceRepartitionLines()
            ->where('repartition_type', RepartitionType::TAX)
            ->where('factor_percent', '<', 0)
            ->exists();
    }

    public function getPriceIncludeAttribute()
    {
        return $this->price_include_override == TaxIncludeOverride::TAX_INCLUDED
            || ((new TaxesSettings)->account_price_include == TaxIncludeOverride::TAX_INCLUDED
                && (! $this->price_include_override || $this->price_include_override === TaxIncludeOverride::DEFAULT));
    }

    public function evalTaxAmountFixedAmount($batch, $rawBase, $evaluationContext)
    {
        if ($this->amount_type === AmountType::CODE) {
            return $this->evalFormula($rawBase, $evaluationContext);
        }

        if ($this->amount_type === AmountType::FIXED) {
            $sign = $evaluationContext['price_unit'] < 0.0 ? -1 : 1;

            return $sign * $evaluationContext['quantity'] * $this->amount;
        }
    }

    /**
     * Returns null when the formula is missing or unusable, so the tax is left
     * out of the computation instead of breaking the document.
     */
    protected function evalFormula($rawBase, array $evaluationContext): ?float
    {
        if (blank($this->formula)) {
            return null;
        }

        try {
            return app(TaxFormulaEvaluator::class)->evaluate($this->formula, [
                'price_unit'     => $evaluationContext['price_unit'],
                'quantity'       => $evaluationContext['quantity'],
                'price_subtotal' => $rawBase,
            ]);
        } catch (InvalidTaxFormulaException $e) {
            Log::warning("Tax [{$this->id}] has an invalid formula: {$e->getMessage()}");

            return null;
        }
    }

    public function evalTaxAmountPriceIncluded($batch, $rawBase, $evaluationContext)
    {
        if ($this->amount_type === AmountType::PERCENT) {
            $totalPercentage = array_sum(array_map(function ($tax) {
                return $tax->amount;
            }, $batch)) / 100.0;

            $toPriceExcludedFactor = ($totalPercentage != -1)
                ? 1 / (1 + $totalPercentage)
                : 0.0;

            return $rawBase * $toPriceExcludedFactor * $this->amount / 100.0;
        }

        if ($this->amount_type === AmountType::DIVISION) {
            return $rawBase * $this->amount / 100.0;
        }
    }

    public function evalTaxAmountPriceExcluded($batch, $rawBase, $evaluationContext)
    {
        if ($this->amount_type === AmountType::PERCENT) {
            return $rawBase * $this->amount / 100.0;
        }

        if ($this->amount_type === AmountType::DIVISION) {
            $totalPercentage = array_sum(array_map(function ($tax) {
                return $tax->amount;
            }, $batch)) / 100.0;

            $inclBaseMultiplicator = ($totalPercentage == 1.0)
                ? 1.0
                : 1 - $totalPercentage;

            return $rawBase * $this->amount / 100.0 / $inclBaseMultiplicator;
        }
    }

    public function parentTaxes()
    {
        return $this->belongsToMany(self::class, 'accounts_tax_taxes', 'child_tax_id', 'parent_tax_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($tax): void {
            $tax->creator_id ??= Auth::id();
        });

        static::saved(function (self $tax): void {
            // Only group taxes are made of children, so a tax that stops being
            // one must not keep them around.
            if ($tax->wasChanged('amount_type') && $tax->amount_type !== AmountType::GROUP) {
                $tax->childrenTaxes()->detach();
            }

            try {
                if ($tax->invoiceRepartitionLines()->exists() && $tax->refundRepartitionLines()->exists()) {
                    TaxPartition::validateRepartitionLines($tax->id);
                }
            } catch (Exception $e) {
                throw $e;
            }
        });
    }

    protected static function newFactory(): TaxFactory
    {
        return TaxFactory::new();
    }
}
