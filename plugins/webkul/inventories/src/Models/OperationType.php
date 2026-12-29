<?php

namespace Webkul\Inventory\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Webkul\Field\Traits\HasCustomFields;
use Webkul\Inventory\Database\Factories\OperationTypeFactory;
use Webkul\Inventory\Enums\CreateBackorder;
use Webkul\Inventory\Enums\MoveType;
use Webkul\Inventory\Enums\OperationType as OperationTypeEnum;
use Webkul\Inventory\Enums\ReservationMethod;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\Scopes\CompanyScope;
use Webkul\Support\Models\Sequence;
use Webkul\Support\Services\SequenceService;
use Webkul\Support\Traits\BelongsToCompany;

class OperationType extends Model implements Sortable
{
    use BelongsToCompany;
    use HasCustomFields, HasFactory, SoftDeletes, SortableTrait;

    protected $table = 'inventories_operation_types';

    protected $fillable = [
        'key',
        'name',
        'type',
        'sort',
        'sequence_code',
        'reservation_method',
        'reservation_days_before',
        'reservation_days_before_priority',
        'product_label_format',
        'lot_label_format',
        'package_label_to_print',
        'barcode',
        'create_backorder',
        'move_type',
        'show_entire_packs',
        'use_create_lots',
        'use_existing_lots',
        'print_label',
        'show_operations',
        'auto_show_reception_report',
        'auto_print_delivery_slip',
        'auto_print_return_slip',
        'auto_print_product_labels',
        'auto_print_lot_labels',
        'auto_print_reception_report',
        'auto_print_reception_report_labels',
        'auto_print_packages',
        'auto_print_package_label',
        'return_operation_type_id',
        'source_location_id',
        'destination_location_id',
        'warehouse_id',
        'company_id',
        'creator_id',
        'deleted_at',
    ];

    protected $casts = [
        'type'                               => OperationTypeEnum::class,
        'reservation_method'                 => ReservationMethod::class,
        'create_backorder'                   => CreateBackorder::class,
        'move_type'                          => MoveType::class,
        'show_entire_packs'                  => 'boolean',
        'use_create_lots'                    => 'boolean',
        'use_existing_lots'                  => 'boolean',
        'print_label'                        => 'boolean',
        'show_operations'                    => 'boolean',
        'auto_show_reception_report'         => 'boolean',
        'auto_print_delivery_slip'           => 'boolean',
        'auto_print_return_slip'             => 'boolean',
        'auto_print_product_labels'          => 'boolean',
        'auto_print_lot_labels'              => 'boolean',
        'auto_print_reception_report'        => 'boolean',
        'auto_print_reception_report_labels' => 'boolean',
        'auto_print_packages'                => 'boolean',
        'auto_print_package_label'           => 'boolean',
    ];

    public $sortable = [
        'order_column_name'  => 'sort',
        'sort_when_creating' => true,
    ];

    public function returnOperationType(): BelongsTo
    {
        return $this->belongsTo(self::class);
    }

    public function storageCategory(): BelongsTo
    {
        return $this->belongsTo(StorageCategory::class);
    }

    public function sourceLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class)->withTrashed();
    }

    public function destinationLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class)->withTrashed();
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class)->withTrashed();
    }

    public function moves(): HasMany
    {
        return $this->hasMany(Move::class);
    }

    public function storageCategoryCapacities(): BelongsToMany
    {
        return $this->belongsToMany(StorageCategoryCapacity::class, 'inventories_storage_category_capacities', 'storage_category_id', 'package_type_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected static function newFactory(): OperationTypeFactory
    {
        return OperationTypeFactory::new();
    }

    public function sequenceDefaults(): array
    {
        $warehouse = $this->warehouse;

        return [
            'name'   => $warehouse ? "{$this->name} ({$warehouse->code})" : $this->name,
            'prefix' => $warehouse
                ? $warehouse->code.'/'.$this->sequence_code.'/'
                : $this->sequence_code.'/',
            'initial_from' => Operation::withoutGlobalScopes()->where('operation_type_id', $this->id),
        ];
    }

    public function ensureSequence(): void
    {
        if (! Schema::hasTable('sequences')) {
            return;
        }

        SequenceService::ensureFor($this, '', $this->company_id, $this->sequenceDefaults());
    }

    public function syncSequence(): void
    {
        if (! Schema::hasTable('sequences')) {
            return;
        }

        $defaults = $this->sequenceDefaults();

        Sequence::withoutGlobalScope(CompanyScope::class)
            ->where('scope_type', $this->getMorphClass())
            ->where('scope_id', $this->id)
            ->get()
            ->each(fn (Sequence $sequence) => $sequence->update([
                'name'   => $defaults['name'],
                'prefix' => $defaults['prefix'],
            ]));
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($operationType): void {
            $operationType->creator_id ??= Auth::id();

            $operationType->reservation_method ??= ReservationMethod::AT_CONFIRM;
        });

        static::created(function ($operationType): void {
            $operationType->ensureSequence();
        });

        static::updated(function ($operationType): void {
            if ($operationType->wasChanged(['name', 'sequence_code', 'warehouse_id'])) {
                $operationType->unsetRelation('warehouse');

                $operationType->syncSequence();
            }
        });
    }
}
