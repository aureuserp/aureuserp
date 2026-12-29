<?php

namespace Webkul\Manufacturing\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Webkul\Field\Traits\HasCustomFields;
use Webkul\Manufacturing\Database\Factories\OperationFactory;
use Webkul\Manufacturing\Enums\OperationTimeMode;
use Webkul\Manufacturing\Enums\OperationWorksheetType;
use Webkul\Manufacturing\Enums\WorkOrderState;
use Webkul\Product\Models\ProductAttributeValue;
use Webkul\Security\Models\User;

class Operation extends Model implements Sortable
{
    use HasCustomFields, HasFactory, SoftDeletes, SortableTrait;

    protected $table = 'manufacturing_operations';

    protected $fillable = [
        'sort',
        'time_mode_batch',
        'name',
        'worksheet_type',
        'worksheet',
        'worksheet_google_slide_url',
        'time_mode',
        'note',
        'manual_cycle_time',
        'work_center_id',
        'bill_of_material_id',
        'creator_id',
        'deleted_at',
    ];

    protected $casts = [
        'worksheet_type'    => OperationWorksheetType::class,
        'time_mode'         => OperationTimeMode::class,
        'manual_cycle_time' => 'decimal:4',
    ];

    public $sortable = [
        'order_column_name'  => 'sort',
        'sort_when_creating' => true,
    ];

    public function getModelTitle(): string
    {
        return __('manufacturing::models/operation.title');
    }

    public function workCenter(): BelongsTo
    {
        return $this->belongsTo(WorkCenter::class, 'work_center_id')->withTrashed();
    }

    public function billOfMaterial(): BelongsTo
    {
        return $this->belongsTo(BillOfMaterial::class, 'bill_of_material_id')->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lines(): HasMany
    {
        return $this->hasMany(BillOfMaterialLine::class, 'operation_id');
    }

    public function byproducts(): HasMany
    {
        return $this->hasMany(BillOfMaterialByproduct::class, 'operation_id');
    }

    public function workOrders(): HasMany
    {
        return $this->hasMany(WorkOrder::class, 'operation_id');
    }

    public function attributeValues(): BelongsToMany
    {
        return $this->belongsToMany(ProductAttributeValue::class, 'manufacturing_operation_attribute_values', 'operation_id', 'product_attribute_value_id');
    }

    public function blockedByOperations(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'manufacturing_operation_dependencies', 'operation_id', 'depends_on_operation_id');
    }

    public function dependentOperations(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'manufacturing_operation_dependencies', 'depends_on_operation_id', 'operation_id');
    }

    public function getTimeCycleAttribute()
    {
        if ($this->time_mode === OperationTimeMode::MANUAL) {
            return $this->manual_cycle_time;
        }

        $recent = $this->recentlyCompletedWorkOrders();

        $cycles = $recent->sum(fn (WorkOrder $workOrder): float => $this->cyclesRun($workOrder));

        return $cycles ? $recent->sum('duration') / $cycles : $this->manual_cycle_time;
    }

    protected function recentlyCompletedWorkOrders(): Collection
    {
        return WorkOrder::query()
            ->where('operation_id', $this->id)
            ->where('quantity_produced', '>', 0)
            ->where('state', WorkOrderState::DONE)
            ->orderByDesc('finished_at')
            ->orderByDesc('id')
            ->limit($this->time_mode_batch)
            ->get();
    }

    protected function cyclesRun(WorkOrder $workOrder): float
    {
        $capacity = $workOrder->workCenter->capacityFor($workOrder->product);

        $produced = $workOrder->uom->computeQuantity($workOrder->quantity_produced, $workOrder->product->uom);

        return float_round(($produced / $capacity) ?: 1.0, precisionDigits: 0, roundingMethod: 'UP');
    }

    public function getExpectedDuration(?Product $product = null, float $quantity = 1): float
    {
        $workCenter = $this->workCenter;

        if (! $workCenter) {
            return $this->time_cycle;
        }

        $normalizedQuantity = max($quantity, 0);

        $capacity = $workCenter->capacityFor($product);

        $cycleNumber = $normalizedQuantity > 0 ? (float) ceil($normalizedQuantity / $capacity) : 0.0;

        $timeEfficiency = max((float) ($workCenter->time_efficiency ?? 100), 0.0001);

        return $workCenter->setupAndCleanupTime($product)
            + ($cycleNumber * $this->time_cycle * 100.0 / $timeEfficiency);
    }

    public function getExpectedCost(?Product $product = null, float $quantity = 1): float
    {
        return ($this->getExpectedDuration($product, $quantity) / 60.0)
            * (float) ($this->workCenter?->costs_per_hour ?? 0);
    }

    protected static function newFactory(): OperationFactory
    {
        return OperationFactory::new();
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (self $operation): void {
            $operation->creator_id ??= Auth::id();
            $operation->worksheet_type ??= OperationWorksheetType::TEXT;
            $operation->time_mode ??= OperationTimeMode::MANUAL;
        });
    }
}
