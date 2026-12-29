<?php

namespace Webkul\Inventory\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;
use Spatie\EloquentSortable\Sortable;
use Spatie\EloquentSortable\SortableTrait;
use Webkul\Field\Traits\HasCustomFields;
use Webkul\Inventory\Database\Factories\WarehouseFactory;
use Webkul\Inventory\Enums\CreateBackorder;
use Webkul\Inventory\Enums\DeliveryStep;
use Webkul\Inventory\Enums\GroupPropagation;
use Webkul\Inventory\Enums\LocationType;
use Webkul\Inventory\Enums\ManufactureStep;
use Webkul\Inventory\Enums\MoveState;
use Webkul\Inventory\Enums\MoveType;
use Webkul\Inventory\Enums\ProcureMethod;
use Webkul\Inventory\Enums\ReceptionStep;
use Webkul\Inventory\Enums\ReservationMethod;
use Webkul\Inventory\Enums\RuleAction;
use Webkul\Inventory\Enums\RuleAuto;
use Webkul\Inventory\Settings\WarehouseSettings;
use Webkul\Partner\Models\Partner;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\Scopes\CompanyScope;
use Webkul\Support\Traits\BelongsToCompany;

class Warehouse extends Model implements Sortable
{
    use BelongsToCompany;
    use HasCustomFields, HasFactory, SoftDeletes, SortableTrait;

    protected $table = 'inventories_warehouses';

    protected array $ruleIds = [];

    protected $fillable = [
        'name',
        'code',
        'sort',
        'reception_steps',
        'delivery_steps',
        'manufacture_steps',
        'partner_address_id',
        'company_id',
        'creator_id',
        'view_location_id',
        'lot_stock_location_id',
        'input_stock_location_id',
        'qc_stock_location_id',
        'output_stock_location_id',
        'pack_stock_location_id',
        'mto_pull_id',
        'buy_pull_id',
        'pick_type_id',
        'pack_type_id',
        'out_type_id',
        'in_type_id',
        'internal_type_id',
        'qc_type_id',
        'store_type_id',
        'xdock_type_id',
        'crossdock_route_id',
        'reception_route_id',
        'delivery_route_id',
    ];

    protected $casts = [
        'reception_steps'   => ReceptionStep::class,
        'delivery_steps'    => DeliveryStep::class,
        'manufacture_steps' => ManufactureStep::class,
    ];

    public $sortable = [
        'order_column_name'  => 'sort',
        'sort_when_creating' => true,
    ];

    public function locations(): HasMany
    {
        return $this->hasMany(Location::class, 'warehouse_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function partnerAddress(): BelongsTo
    {
        return $this->belongsTo(Partner::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function viewLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'view_location_id');
    }

    public function lotStockLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'lot_stock_location_id');
    }

    public function inputStockLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'input_stock_location_id');
    }

    public function qcStockLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'qc_stock_location_id');
    }

    public function outputStockLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'output_stock_location_id');
    }

    public function packStockLocation(): BelongsTo
    {
        return $this->belongsTo(Location::class, 'pack_stock_location_id');
    }

    public function mtoPull(): BelongsTo
    {
        return $this->belongsTo(Rule::class, 'mto_pull_id');
    }

    public function buyPull(): BelongsTo
    {
        return $this->belongsTo(Rule::class, 'buy_pull_id');
    }

    public function pickType(): BelongsTo
    {
        return $this->belongsTo(OperationType::class, 'pick_type_id');
    }

    public function packType(): BelongsTo
    {
        return $this->belongsTo(OperationType::class, 'pack_type_id');
    }

    public function outType(): BelongsTo
    {
        return $this->belongsTo(OperationType::class, 'out_type_id');
    }

    public function inType(): BelongsTo
    {
        return $this->belongsTo(OperationType::class, 'in_type_id');
    }

    public function internalType(): BelongsTo
    {
        return $this->belongsTo(OperationType::class, 'internal_type_id');
    }

    public function qcType(): BelongsTo
    {
        return $this->belongsTo(OperationType::class, 'qc_type_id');
    }

    public function storeType(): BelongsTo
    {
        return $this->belongsTo(OperationType::class, 'store_type_id');
    }

    public function xdockType(): BelongsTo
    {
        return $this->belongsTo(OperationType::class, 'xdock_type_id');
    }

    public function operationTypes(): HasMany
    {
        return $this->hasMany(OperationType::class, 'warehouse_id');
    }

    public function crossdockRoute(): BelongsTo
    {
        return $this->belongsTo(Route::class, 'crossdock_route_id');
    }

    public function receptionRoute(): BelongsTo
    {
        return $this->belongsTo(Route::class, 'reception_route_id');
    }

    public function deliveryRoute(): BelongsTo
    {
        return $this->belongsTo(Route::class, 'delivery_route_id');
    }

    public function routes(): BelongsToMany
    {
        return $this->belongsToMany(Route::class, 'inventories_route_warehouses', 'warehouse_id', 'route_id');
    }

    public function suppliedWarehouses(): BelongsToMany
    {
        return $this->belongsToMany(
            Warehouse::class,
            'inventories_warehouse_resupplies',
            'supplier_warehouse_id',
            'supplied_warehouse_id'
        );
    }

    public function supplierWarehouses(): BelongsToMany
    {
        return $this->belongsToMany(
            Warehouse::class,
            'inventories_warehouse_resupplies',
            'supplied_warehouse_id',
            'supplier_warehouse_id'
        );
    }

    protected static function boot(): void
    {
        parent::boot();

        static::creating(function (Warehouse $warehouse): void {
            $warehouse->handleWarehouseCreation();
        });

        static::created(function (Warehouse $warehouse): void {
            $warehouse->finalizeWarehouseCreation();

            $warehouse->enableLocationsForMultiWarehouse();
        });

        static::updated(function (Warehouse $warehouse): void {
            if ($warehouse->wasChanged('code')) {
                $warehouse->viewLocation?->update(['name' => $warehouse->code]);

                $warehouse->operationTypes()->withTrashed()->get()->each(function (OperationType $operationType): void {
                    $operationType->unsetRelation('warehouse');

                    $operationType->syncSequence();
                });
            }

            if ($warehouse->wasChanged('company_id')) {
                $warehouse->enableLocationsForMultiWarehouse();
            }

            $warehouse->syncWarehouseConfiguration();
        });

        static::deleted(function (Warehouse $warehouse): void {
            if ($warehouse->isForceDeleting()) {
                return;
            }

            $operationTypes = $warehouse->operationTypes;

            $moves = Move::whereIn('operation_type_id', $operationTypes->pluck('id')->all())
                ->whereNotIn('state', [MoveState::DONE, MoveState::CANCELED])
                ->get();

            if ($moves->isNotEmpty()) {
                throw new \Exception("You still have ongoing operations for operation types {$operationTypes->implode(', ')} in warehouse {$warehouse->name}");
            } else {
                $operationTypes->each(fn ($operationType) => $operationType->delete());
            }

            $viewLocation = $warehouse->viewLocation;

            $childLocationIds = $viewLocation
                ? Location::query()
                    ->whereRaw('parent_path LIKE ?', [$viewLocation->parent_path.'%'])
                    ->where('id', '!=', $viewLocation->id)
                    ->pluck('id')
                : collect();

            $blocking = OperationType::query()
                ->whereDoesntHave('warehouse', fn ($q) => $q->whereKey($warehouse->id))
                ->where(fn ($q) => $q
                    ->whereIn('source_location_id', $childLocationIds)
                    ->orWhereIn('destination_location_id', $childLocationIds))
                ->where('deleted_at', null)
                ->pluck('id');

            $blocking = OperationType::where(
                fn ($q) => $q
                    ->whereIn('source_location_id', $childLocationIds)
                    ->orWhereIn('destination_location_id', $childLocationIds)
            )
                ->whereNotIn('id', $operationTypes->pluck('id')->all())
                ->get()
                ->pluck('id');

            if ($blocking->isNotEmpty()) {
                throw new \Exception("{$blocking->implode(', ')} have default source or destination locations within warehouse {$warehouse->name}, therefore you cannot archive it.");
            }

            $viewLocation?->delete();

            $rules = Rule::where('warehouse_id', $warehouse->id)->get();

            $routes = $warehouse->routes
                ->filter(fn ($route) => $route->warehouses()->withTrashed()->count() === 1);

            $routes->each(fn ($route) => $route->delete());

            $rules->each(fn ($rule) => $rule->delete());
        });

        static::forceDeleted(function (Warehouse $warehouse): void {
            $warehouse->viewLocation()->withTrashed()->first()?->forceDelete();
        });

        static::restoring(function (Warehouse $warehouse): void {
            $warehouse->viewLocation()->withTrashed()->first()->restore();

            $rules = Rule::withTrashed()
                ->where('warehouse_id', $warehouse->id)
                ->get();

            $routes = $warehouse->routes()
                ->withTrashed()
                ->get()
                ->filter(fn ($route) => $route->warehouses()->withTrashed()->count() === 1);

            $routes->each(fn ($route) => $route->restore());

            $rules->each(fn ($rule) => $rule->restore());
        });

        static::restored(function (Warehouse $warehouse): void {
            $warehouse->syncWarehouseConfiguration();
        });
    }

    public static function maxPerCompany(): int
    {
        return (int) static::query()
            ->withoutGlobalScope(CompanyScope::class)
            ->selectRaw('company_id, count(*) as aggregate')
            ->groupBy('company_id')
            ->pluck('aggregate')
            ->max();
    }

    public static function countForCompany(?int $companyId): int
    {
        return static::query()
            ->withoutGlobalScope(CompanyScope::class)
            ->where('company_id', $companyId)
            ->count();
    }

    protected function enableLocationsForMultiWarehouse(): void
    {
        $settings = settings(WarehouseSettings::class);

        if ($settings->enable_locations) {
            return;
        }

        if (static::countForCompany($this->company_id) <= 1) {
            return;
        }

        $settings->enable_locations = true;

        $settings->save();
    }

    protected function handleWarehouseCreation(): void
    {
        $this->creator_id ??= Auth::id();

        $this->company_id ??= current_company_id();

        $this->reception_steps ??= ReceptionStep::ONE_STEP;

        $this->delivery_steps ??= DeliveryStep::ONE_STEP;

        $this->createLocations();

        $this->createOperationTypes();

        $this->createRoutes();

        $this->createRules();
    }

    protected function createLocations(): void
    {
        $this->view_location_id = Location::create([
            'type'         => LocationType::VIEW,
            'key'          => 'location.view',
            'name'         => $this->code,
            'is_scrap'     => false,
            'is_replenish' => false,
            'parent_id'    => 1,
            'creator_id'   => $this->creator_id,
            'company_id'   => $this->company_id,
        ])->id;

        $this->lot_stock_location_id = Location::create([
            'type'         => LocationType::INTERNAL,
            'key'          => 'location.stock',
            'name'         => __('inventories::seeders.locations.stock'),
            'barcode'      => $this->code.'STOCK',
            'is_scrap'     => false,
            'is_replenish' => true,
            'parent_id'    => $this->view_location_id,
            'creator_id'   => $this->creator_id,
            'company_id'   => $this->company_id,
        ])->id;

        $this->input_stock_location_id = Location::create([
            'type'         => LocationType::INTERNAL,
            'key'          => 'location.input',
            'name'         => __('inventories::seeders.locations.input'),
            'barcode'      => $this->code.'INPUT',
            'is_scrap'     => false,
            'is_replenish' => false,
            'parent_id'    => $this->view_location_id,
            'creator_id'   => $this->creator_id,
            'company_id'   => $this->company_id,
            'deleted_at'   => in_array($this->reception_steps, [ReceptionStep::TWO_STEPS, ReceptionStep::THREE_STEPS]) ? null : now(),
        ])->id;

        $this->qc_stock_location_id = Location::create([
            'type'         => LocationType::INTERNAL,
            'key'          => 'location.quality-control',
            'name'         => __('inventories::seeders.locations.quality-control'),
            'barcode'      => $this->code.'QUALITY',
            'is_scrap'     => false,
            'is_replenish' => false,
            'parent_id'    => $this->view_location_id,
            'creator_id'   => $this->creator_id,
            'company_id'   => $this->company_id,
            'deleted_at'   => $this->reception_steps === ReceptionStep::THREE_STEPS ? null : now(),
        ])->id;

        $this->output_stock_location_id = Location::create([
            'type'         => LocationType::INTERNAL,
            'key'          => 'location.output',
            'name'         => __('inventories::seeders.locations.output'),
            'barcode'      => $this->code.'OUTPUT',
            'is_scrap'     => false,
            'is_replenish' => false,
            'parent_id'    => $this->view_location_id,
            'creator_id'   => $this->creator_id,
            'company_id'   => $this->company_id,
            'deleted_at'   => in_array($this->delivery_steps, [DeliveryStep::TWO_STEPS, DeliveryStep::THREE_STEPS]) ? null : now(),
        ])->id;

        $this->pack_stock_location_id = Location::create([
            'type'         => LocationType::INTERNAL,
            'key'          => 'location.packing-zone',
            'name'         => __('inventories::seeders.locations.packing-zone'),
            'barcode'      => $this->code.'PACKING',
            'is_scrap'     => false,
            'is_replenish' => false,
            'parent_id'    => $this->view_location_id,
            'creator_id'   => $this->creator_id,
            'company_id'   => $this->company_id,
            'deleted_at'   => $this->delivery_steps === DeliveryStep::THREE_STEPS ? null : now(),
        ])->id;
    }

    protected function createOperationTypes(): void
    {
        $supplierLocation = Location::where('type', LocationType::SUPPLIER)->first();

        $customerLocation = Location::where('type', LocationType::CUSTOMER)->first();

        $this->in_type_id = OperationType::create([
            'sort'                    => 1,
            'key'                     => 'operation-type.receipts',
            'name'                    => __('inventories::seeders.operation-types.receipts'),
            'type'                    => \Webkul\Inventory\Enums\OperationType::INCOMING,
            'sequence_code'           => 'IN',
            'reservation_method'      => ReservationMethod::AT_CONFIRM,
            'product_label_format'    => '2x7xprice',
            'lot_label_format'        => '4x12_lots',
            'package_label_to_print'  => 'pdf',
            'barcode'                 => $this->code.'IN',
            'create_backorder'        => CreateBackorder::ASK,
            'move_type'               => MoveType::DIRECT,
            'use_create_lots'         => true,
            'use_existing_lots'       => true,
            'print_label'             => false,
            'show_operations'         => false,
            'source_location_id'      => $supplierLocation->id,
            'destination_location_id' => match ($this->reception_steps) {
                ReceptionStep::ONE_STEP    => $this->lot_stock_location_id,
                ReceptionStep::TWO_STEPS   => $this->input_stock_location_id,
                ReceptionStep::THREE_STEPS => $this->input_stock_location_id,
            },
            'company_id'              => $this->company_id,
            'creator_id'              => $this->creator_id,
        ])->id;

        $this->out_type_id = OperationType::create([
            'sort'                    => 2,
            'key'                     => 'operation-type.delivery-orders',
            'name'                    => __('inventories::seeders.operation-types.delivery-orders'),
            'type'                    => \Webkul\Inventory\Enums\OperationType::OUTGOING,
            'sequence_code'           => 'OUT',
            'reservation_method'      => ReservationMethod::AT_CONFIRM,
            'product_label_format'    => '2x7xprice',
            'lot_label_format'        => '4x12_lots',
            'package_label_to_print'  => 'pdf',
            'barcode'                 => $this->code.'OUT',
            'create_backorder'        => CreateBackorder::ASK,
            'move_type'               => MoveType::DIRECT,
            'use_create_lots'         => true,
            'use_existing_lots'       => true,
            'print_label'             => true,
            'show_operations'         => false,
            'source_location_id'      => match ($this->reception_steps) {
                ReceptionStep::ONE_STEP    => $this->lot_stock_location_id,
                ReceptionStep::TWO_STEPS   => $this->output_stock_location_id,
                ReceptionStep::THREE_STEPS => $this->output_stock_location_id,
            },
            'destination_location_id' => $customerLocation->id,
            'company_id'              => $this->company_id,
            'creator_id'              => $this->creator_id,
        ])->id;

        $this->pick_type_id = OperationType::create([
            'sort'                    => 3,
            'key'                     => 'operation-type.pick',
            'name'                    => __('inventories::seeders.operation-types.pick'),
            'type'                    => \Webkul\Inventory\Enums\OperationType::INTERNAL,
            'sequence_code'           => 'PICK',
            'reservation_method'      => ReservationMethod::AT_CONFIRM,
            'product_label_format'    => '2x7xprice',
            'lot_label_format'        => '4x12_lots',
            'package_label_to_print'  => 'pdf',
            'barcode'                 => $this->code.'PICK',
            'create_backorder'        => CreateBackorder::ASK,
            'move_type'               => MoveType::DIRECT,
            'use_create_lots'         => true,
            'use_existing_lots'       => true,
            'print_label'             => false,
            'show_operations'         => false,
            'source_location_id'      => $this->lot_stock_location_id,
            'destination_location_id' => match ($this->delivery_steps) {
                DeliveryStep::ONE_STEP    => $this->pack_stock_location_id,
                DeliveryStep::TWO_STEPS   => $this->output_stock_location_id,
                DeliveryStep::THREE_STEPS => $this->pack_stock_location_id,
            },
            'company_id'              => $this->company_id,
            'creator_id'              => $this->creator_id,
            'deleted_at'              => $this->delivery_steps === DeliveryStep::ONE_STEP ? now() : null,
        ])->id;

        $this->pack_type_id = OperationType::create([
            'sort'                    => 4,
            'key'                     => 'operation-type.pack',
            'name'                    => __('inventories::seeders.operation-types.pack'),
            'type'                    => \Webkul\Inventory\Enums\OperationType::INTERNAL,
            'sequence_code'           => 'PACK',
            'reservation_method'      => ReservationMethod::AT_CONFIRM,
            'product_label_format'    => '2x7xprice',
            'lot_label_format'        => '4x12_lots',
            'package_label_to_print'  => 'pdf',
            'barcode'                 => $this->code.'PACK',
            'create_backorder'        => CreateBackorder::ASK,
            'move_type'               => MoveType::DIRECT,
            'use_create_lots'         => false,
            'use_existing_lots'       => true,
            'print_label'             => false,
            'show_operations'         => false,
            'source_location_id'      => $this->pack_stock_location_id,
            'destination_location_id' => $this->output_stock_location_id,
            'company_id'              => $this->company_id,
            'creator_id'              => $this->creator_id,
            'deleted_at'              => $this->delivery_steps !== DeliveryStep::THREE_STEPS ? now() : null,
        ])->id;

        $this->qc_type_id = OperationType::create([
            'sort'                    => 5,
            'key'                     => 'operation-type.quality-control',
            'name'                    => __('inventories::seeders.operation-types.quality-control'),
            'type'                    => \Webkul\Inventory\Enums\OperationType::INTERNAL,
            'sequence_code'           => 'QC',
            'reservation_method'      => ReservationMethod::AT_CONFIRM,
            'product_label_format'    => '2x7xprice',
            'lot_label_format'        => '4x12_lots',
            'package_label_to_print'  => 'pdf',
            'barcode'                 => $this->code.'QC',
            'create_backorder'        => CreateBackorder::ASK,
            'move_type'               => MoveType::DIRECT,
            'use_create_lots'         => false,
            'use_existing_lots'       => true,
            'print_label'             => false,
            'show_operations'         => false,
            'source_location_id'      => $this->input_stock_location_id,
            'destination_location_id' => $this->qc_stock_location_id,
            'company_id'              => $this->company_id,
            'creator_id'              => $this->creator_id,
            'deleted_at'              => $this->reception_steps !== ReceptionStep::THREE_STEPS ? now() : null,
        ])->id;

        $this->store_type_id = OperationType::create([
            'sort'                    => 6,
            'key'                     => 'operation-type.storage',
            'name'                    => __('inventories::seeders.operation-types.storage'),
            'type'                    => \Webkul\Inventory\Enums\OperationType::INTERNAL,
            'sequence_code'           => 'STOR',
            'reservation_method'      => ReservationMethod::AT_CONFIRM,
            'product_label_format'    => '2x7xprice',
            'lot_label_format'        => '4x12_lots',
            'package_label_to_print'  => 'pdf',
            'barcode'                 => $this->code.'STOR',
            'create_backorder'        => CreateBackorder::ASK,
            'move_type'               => MoveType::DIRECT,
            'use_create_lots'         => false,
            'use_existing_lots'       => true,
            'print_label'             => false,
            'show_operations'         => false,
            'source_location_id'      => match ($this->reception_steps) {
                ReceptionStep::ONE_STEP    => $this->input_stock_location_id,
                ReceptionStep::TWO_STEPS   => $this->input_stock_location_id,
                ReceptionStep::THREE_STEPS => $this->qc_stock_location_id,
            },
            'destination_location_id' => $this->lot_stock_location_id,
            'company_id'              => $this->company_id,
            'creator_id'              => $this->creator_id,
            'deleted_at'              => in_array($this->reception_steps, [ReceptionStep::TWO_STEPS, ReceptionStep::THREE_STEPS]) ? null : now(),
        ])->id;

        $this->internal_type_id = OperationType::create([
            'sort'                    => 7,
            'key'                     => 'operation-type.internal-transfers',
            'name'                    => __('inventories::seeders.operation-types.internal-transfers'),
            'type'                    => \Webkul\Inventory\Enums\OperationType::INTERNAL,
            'sequence_code'           => 'INT',
            'reservation_method'      => ReservationMethod::AT_CONFIRM,
            'product_label_format'    => '2x7xprice',
            'lot_label_format'        => '4x12_lots',
            'package_label_to_print'  => 'pdf',
            'barcode'                 => $this->code.'INT',
            'create_backorder'        => CreateBackorder::ASK,
            'move_type'               => MoveType::DIRECT,
            'use_create_lots'         => false,
            'use_existing_lots'       => true,
            'print_label'             => false,
            'show_operations'         => false,
            'source_location_id'      => $this->lot_stock_location_id,
            'destination_location_id' => $this->lot_stock_location_id,
            'company_id'              => $this->company_id,
            'creator_id'              => $this->creator_id,
            'deleted_at'              => settings(WarehouseSettings::class)->enable_locations ? null : now(),
        ])->id;

        $this->xdock_type_id = OperationType::create([
            'sort'                    => 8,
            'key'                     => 'operation-type.cross-dock',
            'name'                    => __('inventories::seeders.operation-types.cross-dock'),
            'type'                    => \Webkul\Inventory\Enums\OperationType::INTERNAL,
            'sequence_code'           => 'XD',
            'reservation_method'      => ReservationMethod::AT_CONFIRM,
            'product_label_format'    => '2x7xprice',
            'lot_label_format'        => '4x12_lots',
            'package_label_to_print'  => 'pdf',
            'barcode'                 => $this->code.'XD',
            'create_backorder'        => CreateBackorder::ASK,
            'move_type'               => MoveType::DIRECT,
            'use_create_lots'         => false,
            'use_existing_lots'       => true,
            'print_label'             => false,
            'show_operations'         => false,
            'source_location_id'      => $this->input_stock_location_id,
            'destination_location_id' => $this->output_stock_location_id,
            'company_id'              => $this->company_id,
            'creator_id'              => $this->creator_id,
            'deleted_at'              => in_array($this->reception_steps, [ReceptionStep::TWO_STEPS, ReceptionStep::THREE_STEPS]) &&
                in_array($this->delivery_steps, [DeliveryStep::TWO_STEPS, DeliveryStep::THREE_STEPS]) ? null : now(),
        ])->id;
    }

    protected function createRoutes(): void
    {
        $this->reception_route_id = Route::create([
            'key'      => 'route.reception',
            'name'     => match ($this->reception_steps) {
                ReceptionStep::ONE_STEP    => __('inventories::seeders.routes.reception-one-step', ['warehouse' => $this->name]),
                ReceptionStep::TWO_STEPS   => __('inventories::seeders.routes.reception-two-steps', ['warehouse' => $this->name]),
                ReceptionStep::THREE_STEPS => __('inventories::seeders.routes.reception-three-steps', ['warehouse' => $this->name]),
            },
            'product_selectable'          => false,
            'product_category_selectable' => true,
            'warehouse_selectable'        => true,
            'packaging_selectable'        => false,
            'creator_id'                  => $this->creator_id,
            'company_id'                  => $this->company_id,
        ])->id;

        $this->delivery_route_id = Route::create([
            'key'      => 'route.delivery',
            'name'     => match ($this->delivery_steps) {
                DeliveryStep::ONE_STEP    => __('inventories::seeders.routes.delivery-one-step', ['warehouse' => $this->name]),
                DeliveryStep::TWO_STEPS   => __('inventories::seeders.routes.delivery-two-steps', ['warehouse' => $this->name]),
                DeliveryStep::THREE_STEPS => __('inventories::seeders.routes.delivery-three-steps', ['warehouse' => $this->name]),
            },
            'product_selectable'          => false,
            'product_category_selectable' => true,
            'warehouse_selectable'        => true,
            'packaging_selectable'        => false,
            'creator_id'                  => $this->creator_id,
            'company_id'                  => $this->company_id,
        ])->id;

        $this->crossdock_route_id = Route::create([
            'key'                         => 'route.crossdock',
            'name'                        => __('inventories::seeders.routes.crossdock', ['warehouse' => $this->name]),
            'product_selectable'          => true,
            'product_category_selectable' => true,
            'warehouse_selectable'        => false,
            'packaging_selectable'        => false,
            'creator_id'                  => $this->creator_id,
            'company_id'                  => $this->company_id,
            'deleted_at'                  => in_array($this->reception_steps, [ReceptionStep::TWO_STEPS, ReceptionStep::THREE_STEPS]) &&
                in_array($this->delivery_steps, [DeliveryStep::TWO_STEPS, DeliveryStep::THREE_STEPS]) ? null : now(),
        ])->id;
    }

    protected function createRules(): void
    {
        $supplierLocation = Location::where('type', LocationType::SUPPLIER)->first();

        $customerLocation = Location::where('type', LocationType::CUSTOMER)->first();

        $this->ruleIds[] = Rule::create([
            'sort'                     => 1,
            'key'                      => 'rule.vendors-stock',
            'name'                     => __('inventories::seeders.rules.vendors-stock', ['code' => $this->code]),
            'route_sort'               => 9,
            'group_propagation_option' => GroupPropagation::PROPAGATE,
            'action'                   => RuleAction::PULL,
            'procure_method'           => ProcureMethod::MAKE_TO_STOCK,
            'auto'                     => RuleAuto::MANUAL,
            'propagate_cancel'         => false,
            'propagate_carrier'        => false,
            'source_location_id'       => $supplierLocation->id,
            'destination_location_id'  => $this->lot_stock_location_id,
            'route_id'                 => $this->reception_route_id,
            'operation_type_id'        => $this->in_type_id,
            'creator_id'               => $this->creator_id,
            'company_id'               => $this->company_id,
            'deleted_at'               => now(),
        ])->id;

        $this->ruleIds[] = Rule::create([
            'sort'                      => 2,
            'key'                       => 'rule.stock-customers',
            'name'                      => __('inventories::seeders.rules.stock-customers', ['code' => $this->code]),
            'route_sort'                => 10,
            'group_propagation_option'  => GroupPropagation::PROPAGATE,
            'action'                    => RuleAction::PULL,
            'procure_method'            => ProcureMethod::MAKE_TO_STOCK,
            'auto'                      => RuleAuto::MANUAL,
            'propagate_cancel'          => false,
            'propagate_carrier'         => true,
            'source_location_id'        => $this->lot_stock_location_id,
            'destination_location_id'   => $customerLocation->id,
            'route_id'                  => $this->delivery_route_id,
            'operation_type_id'         => $this->out_type_id,
            'creator_id'                => $this->creator_id,
            'company_id'                => $this->company_id,
            'deleted_at'                => $this->delivery_steps === DeliveryStep::ONE_STEP ? null : now(),
        ])->id;

        $this->ruleIds[] = Rule::create([
            'sort'                     => 3,
            'key'                      => 'rule.vendors-customers',
            'name'                     => __('inventories::seeders.rules.vendors-customers', ['code' => $this->code]),
            'route_sort'               => 20,
            'group_propagation_option' => GroupPropagation::PROPAGATE,
            'action'                   => RuleAction::PULL,
            'procure_method'           => ProcureMethod::MAKE_TO_STOCK,
            'auto'                     => RuleAuto::MANUAL,
            'propagate_cancel'         => false,
            'propagate_carrier'        => false,
            'source_location_id'       => $supplierLocation->id,
            'destination_location_id'  => $customerLocation->id,
            'route_id'                 => $this->crossdock_route_id,
            'operation_type_id'        => $this->in_type_id,
            'creator_id'               => $this->creator_id,
            'company_id'               => $this->company_id,
            'deleted_at'               => in_array($this->reception_steps, [ReceptionStep::TWO_STEPS, ReceptionStep::THREE_STEPS]) &&
                in_array($this->delivery_steps, [DeliveryStep::TWO_STEPS, DeliveryStep::THREE_STEPS]) ? null : now(),
        ])->id;

        $this->ruleIds[] = Rule::create([
            'sort'                     => 4,
            'key'                      => 'rule.input-output',
            'name'                     => __('inventories::seeders.rules.input-output', ['code' => $this->code]),
            'route_sort'               => 20,
            'group_propagation_option' => GroupPropagation::PROPAGATE,
            'action'                   => RuleAction::PUSH,
            'procure_method'           => ProcureMethod::MAKE_TO_ORDER,
            'auto'                     => RuleAuto::MANUAL,
            'propagate_cancel'         => false,
            'propagate_carrier'        => false,
            'source_location_id'       => $this->input_stock_location_id,
            'destination_location_id'  => $this->output_stock_location_id,
            'route_id'                 => $this->crossdock_route_id,
            'operation_type_id'        => $this->xdock_type_id,
            'creator_id'               => $this->creator_id,
            'company_id'               => $this->company_id,
            'deleted_at'               => in_array($this->reception_steps, [ReceptionStep::TWO_STEPS, ReceptionStep::THREE_STEPS]) &&
                in_array($this->delivery_steps, [DeliveryStep::TWO_STEPS, DeliveryStep::THREE_STEPS]) ? null : now(),
        ])->id;

        $this->ruleIds[] = $this->mto_pull_id = Rule::create([
            'sort'                     => 5,
            'key'                      => 'rule.stock-customers-mto',
            'name'                     => __('inventories::seeders.rules.stock-customers-mto', ['code' => $this->code]),
            'route_sort'               => 5,
            'group_propagation_option' => GroupPropagation::PROPAGATE,
            'action'                   => RuleAction::PULL,
            'procure_method'           => ProcureMethod::MAKE_TO_ORDER,
            'auto'                     => RuleAuto::MANUAL,
            'propagate_cancel'         => false,
            'propagate_carrier'        => true,
            'source_location_id'       => $this->lot_stock_location_id,
            'destination_location_id'  => $customerLocation->id,
            'route_id'                 => $this->resolveMtoRouteId(),
            'operation_type_id'        => $this->out_type_id,
            'creator_id'               => $this->creator_id,
            'company_id'               => $this->company_id,
        ])->id;

        $this->ruleIds[] = Rule::create([
            'sort'                     => 6,
            'key'                      => 'rule.input-quality-control',
            'name'                     => __('inventories::seeders.rules.input-quality-control', ['code' => $this->code]),
            'route_sort'               => 6,
            'group_propagation_option' => GroupPropagation::PROPAGATE,
            'action'                   => RuleAction::PUSH,
            'procure_method'           => ProcureMethod::MAKE_TO_ORDER,
            'auto'                     => RuleAuto::MANUAL,
            'propagate_cancel'         => true,
            'propagate_carrier'        => false,
            'source_location_id'       => $this->input_stock_location_id,
            'destination_location_id'  => $this->qc_stock_location_id,
            'route_id'                 => $this->reception_route_id,
            'operation_type_id'        => $this->qc_type_id,
            'creator_id'               => $this->creator_id,
            'company_id'               => $this->company_id,
            'deleted_at'               => $this->reception_steps === ReceptionStep::THREE_STEPS ? null : now(),
        ])->id;

        $this->ruleIds[] = Rule::create([
            'sort'                     => 7,
            'key'                      => 'rule.quality-control-stock',
            'name'                     => __('inventories::seeders.rules.quality-control-stock', ['code' => $this->code]),
            'route_sort'               => 7,
            'group_propagation_option' => GroupPropagation::PROPAGATE,
            'action'                   => RuleAction::PUSH,
            'procure_method'           => ProcureMethod::MAKE_TO_ORDER,
            'auto'                     => RuleAuto::MANUAL,
            'propagate_cancel'         => false,
            'propagate_carrier'        => false,
            'source_location_id'       => $this->qc_stock_location_id,
            'destination_location_id'  => $this->lot_stock_location_id,
            'route_id'                 => $this->reception_route_id,
            'operation_type_id'        => $this->store_type_id,
            'creator_id'               => $this->creator_id,
            'company_id'               => $this->company_id,
            'deleted_at'               => $this->reception_steps === ReceptionStep::THREE_STEPS ? null : now(),
        ])->id;

        $this->ruleIds[] = Rule::create([
            'sort'                     => 8,
            'key'                      => 'rule.stock-customers-pick',
            'name'                     => __('inventories::seeders.rules.stock-customers-pick', ['code' => $this->code]),
            'route_sort'               => 8,
            'group_propagation_option' => GroupPropagation::PROPAGATE,
            'action'                   => RuleAction::PULL,
            'procure_method'           => ProcureMethod::MAKE_TO_STOCK,
            'auto'                     => RuleAuto::MANUAL,
            'propagate_cancel'         => false,
            'propagate_carrier'        => true,
            'source_location_id'       => $this->lot_stock_location_id,
            'destination_location_id'  => $customerLocation->id,
            'route_id'                 => $this->delivery_route_id,
            'operation_type_id'        => $this->pick_type_id,
            'creator_id'               => $this->creator_id,
            'company_id'               => $this->company_id,
            'deleted_at'               => $this->delivery_steps === DeliveryStep::ONE_STEP ? now() : null,
        ])->id;

        $this->ruleIds[] = Rule::create([
            'sort'                     => 9,
            'key'                      => 'rule.packing-zone-output',
            'name'                     => __('inventories::seeders.rules.packing-zone-output', ['code' => $this->code]),
            'route_sort'               => 9,
            'group_propagation_option' => GroupPropagation::PROPAGATE,
            'action'                   => RuleAction::PUSH,
            'procure_method'           => ProcureMethod::MAKE_TO_ORDER,
            'auto'                     => RuleAuto::MANUAL,
            'propagate_cancel'         => false,
            'propagate_carrier'        => true,
            'source_location_id'       => $this->pack_stock_location_id,
            'destination_location_id'  => $this->output_stock_location_id,
            'route_id'                 => $this->delivery_route_id,
            'operation_type_id'        => $this->pack_type_id,
            'creator_id'               => $this->creator_id,
            'company_id'               => $this->company_id,
            'deleted_at'               => $this->delivery_steps === DeliveryStep::THREE_STEPS ? null : now(),
        ])->id;

        $this->ruleIds[] = Rule::create([
            'sort'                     => 10,
            'key'                      => 'rule.output-customers',
            'name'                     => __('inventories::seeders.rules.output-customers', ['code' => $this->code]),
            'route_sort'               => 10,
            'group_propagation_option' => GroupPropagation::PROPAGATE,
            'action'                   => RuleAction::PUSH,
            'procure_method'           => ProcureMethod::MAKE_TO_ORDER,
            'auto'                     => RuleAuto::MANUAL,
            'propagate_cancel'         => false,
            'propagate_carrier'        => true,
            'source_location_id'       => $this->output_stock_location_id,
            'destination_location_id'  => $customerLocation->id,
            'route_id'                 => $this->delivery_route_id,
            'operation_type_id'        => $this->out_type_id,
            'creator_id'               => $this->creator_id,
            'company_id'               => $this->company_id,
            'deleted_at'               => $this->delivery_steps === DeliveryStep::ONE_STEP ? now() : null,
        ])->id;

        $this->ruleIds[] = Rule::create([
            'sort'                     => 11,
            'key'                      => 'rule.input-stock',
            'name'                     => __('inventories::seeders.rules.input-stock', ['code' => $this->code]),
            'route_sort'               => 11,
            'group_propagation_option' => GroupPropagation::PROPAGATE,
            'action'                   => RuleAction::PUSH,
            'procure_method'           => ProcureMethod::MAKE_TO_ORDER,
            'auto'                     => RuleAuto::MANUAL,
            'propagate_cancel'         => false,
            'propagate_carrier'        => false,
            'source_location_id'       => $this->input_stock_location_id,
            'destination_location_id'  => $this->lot_stock_location_id,
            'route_id'                 => $this->reception_route_id,
            'operation_type_id'        => $this->store_type_id,
            'creator_id'               => $this->creator_id,
            'company_id'               => $this->company_id,
            'deleted_at'               => $this->reception_steps === ReceptionStep::TWO_STEPS ? null : now(),
        ])->id;

        $this->ruleIds[] = Rule::create([
            'sort'                     => 12,
            'key'                      => 'rule.buy-customers',
            'name'                     => __('inventories::seeders.rules.buy-customers', ['code' => $this->code]),
            'route_sort'               => 12,
            'group_propagation_option' => GroupPropagation::PROPAGATE,
            'action'                   => RuleAction::BUY,
            'procure_method'           => ProcureMethod::MAKE_TO_STOCK,
            'auto'                     => RuleAuto::MANUAL,
            'propagate_cancel'         => false,
            'propagate_carrier'        => false,
            'source_location_id'       => null,
            'destination_location_id'  => $customerLocation->id,
            'route_id'                 => $this->crossdock_route_id,
            'operation_type_id'        => $this->in_type_id,
            'creator_id'               => $this->creator_id,
            'company_id'               => $this->company_id,
            'deleted_at'               => in_array($this->reception_steps, [ReceptionStep::TWO_STEPS, ReceptionStep::THREE_STEPS]) &&
                in_array($this->delivery_steps, [DeliveryStep::TWO_STEPS, DeliveryStep::THREE_STEPS]) ? null : now(),
        ])->id;
    }

    protected function finalizeWarehouseCreation(): void
    {
        Location::withTrashed()->whereIn('id', [
            $this->view_location_id,
            $this->lot_stock_location_id,
            $this->input_stock_location_id,
            $this->qc_stock_location_id,
            $this->output_stock_location_id,
            $this->pack_stock_location_id,
        ])->update(['warehouse_id' => $this->id]);

        $operationTypeIds = [
            $this->in_type_id,
            $this->out_type_id,
            $this->pick_type_id,
            $this->pack_type_id,
            $this->qc_type_id,
            $this->store_type_id,
            $this->internal_type_id,
            $this->xdock_type_id,
        ];

        OperationType::withTrashed()->whereIn('id', $operationTypeIds)->update(['warehouse_id' => $this->id]);

        OperationType::withTrashed()->whereIn('id', $operationTypeIds)->get()->each(
            fn (OperationType $operationType) => $operationType->syncSequence()
        );

        $this->routes()->sync([
            $this->reception_route_id,
            $this->delivery_route_id,
            $this->crossdock_route_id,
        ]);

        Rule::withTrashed()->whereIn('id', $this->ruleIds)->update(['warehouse_id' => $this->id]);
    }

    protected function syncWarehouseConfiguration(): void
    {
        $supplierLocation = Location::where('type', LocationType::SUPPLIER)->first();

        $customerLocation = Location::where('type', LocationType::CUSTOMER)->first();

        if (! $supplierLocation || ! $customerLocation) {
            return;
        }

        $this->updateLocations(
            'reception_steps',
            [
                ReceptionStep::ONE_STEP->value => [
                    'archive' => [$this->input_stock_location_id, $this->qc_stock_location_id],
                ],
                ReceptionStep::TWO_STEPS->value => [
                    'restore' => [$this->input_stock_location_id],
                    'archive' => [$this->qc_stock_location_id],
                ],
                ReceptionStep::THREE_STEPS->value => [
                    'restore' => [$this->input_stock_location_id, $this->qc_stock_location_id],
                ],
            ]
        );

        $this->updateLocations(
            'delivery_steps',
            [
                DeliveryStep::ONE_STEP->value => [
                    'archive' => [$this->output_stock_location_id, $this->pack_stock_location_id],
                ],
                DeliveryStep::TWO_STEPS->value => [
                    'restore' => [$this->output_stock_location_id],
                    'archive' => [$this->pack_stock_location_id],
                ],
                DeliveryStep::THREE_STEPS->value => [
                    'restore' => [$this->output_stock_location_id, $this->pack_stock_location_id],
                ],
            ]
        );

        $this->updateOperationTypes(
            'reception_steps',
            [
                ReceptionStep::ONE_STEP->value => [
                    'update' => [
                        $this->in_type_id => [
                            'source_location_id'      => $supplierLocation->id,
                            'destination_location_id' => $this->lot_stock_location_id,
                            'deleted_at'              => null,
                        ],
                    ],
                    'archive' => [$this->store_type_id, $this->qc_type_id],
                ],
                ReceptionStep::TWO_STEPS->value => [
                    'update' => [
                        $this->in_type_id => [
                            'source_location_id'      => $supplierLocation->id,
                            'destination_location_id' => $this->input_stock_location_id,
                            'deleted_at'              => null,
                        ],
                        $this->store_type_id => [
                            'source_location_id'      => $this->input_stock_location_id,
                            'destination_location_id' => $this->lot_stock_location_id,
                            'deleted_at'              => null,
                        ],
                    ],
                    'archive' => [$this->qc_type_id],
                ],
                ReceptionStep::THREE_STEPS->value => [
                    'update' => [
                        $this->in_type_id => [
                            'source_location_id'      => $supplierLocation->id,
                            'destination_location_id' => $this->input_stock_location_id,
                            'deleted_at'              => null,
                        ],
                        $this->qc_type_id => [
                            'source_location_id'      => $this->input_stock_location_id,
                            'destination_location_id' => $this->qc_stock_location_id,
                            'deleted_at'              => null,
                        ],
                        $this->store_type_id => [
                            'source_location_id'      => $this->qc_stock_location_id,
                            'destination_location_id' => $this->lot_stock_location_id,
                            'deleted_at'              => null,
                        ],
                    ],
                ],
            ]
        );

        $this->updateOperationTypes(
            'delivery_steps',
            [
                DeliveryStep::ONE_STEP->value => [
                    'update' => [
                        $this->out_type_id => [
                            'source_location_id'      => $this->lot_stock_location_id,
                            'destination_location_id' => $customerLocation->id,
                            'deleted_at'              => null,
                        ],
                    ],
                    'archive' => [$this->pick_type_id, $this->pack_type_id],
                ],
                DeliveryStep::TWO_STEPS->value => [
                    'update' => [
                        $this->pick_type_id => [
                            'source_location_id'      => $this->lot_stock_location_id,
                            'destination_location_id' => $this->output_stock_location_id,
                            'deleted_at'              => null,
                        ],
                        $this->out_type_id => [
                            'source_location_id'      => $this->output_stock_location_id,
                            'destination_location_id' => $customerLocation->id,
                            'deleted_at'              => null,
                        ],
                    ],
                    'archive' => [$this->pack_type_id],
                ],
                DeliveryStep::THREE_STEPS->value => [
                    'update' => [
                        $this->pick_type_id => [
                            'source_location_id'      => $this->lot_stock_location_id,
                            'destination_location_id' => $this->pack_stock_location_id,
                            'deleted_at'              => null,
                        ],
                        $this->pack_type_id => [
                            'source_location_id'      => $this->pack_stock_location_id,
                            'destination_location_id' => $this->output_stock_location_id,
                            'deleted_at'              => null,
                        ],
                        $this->out_type_id => [
                            'source_location_id'      => $this->output_stock_location_id,
                            'destination_location_id' => $customerLocation->id,
                            'deleted_at'              => null,
                        ],
                    ],
                ],
            ]
        );

        if (
            in_array($this->reception_steps, [ReceptionStep::TWO_STEPS, ReceptionStep::THREE_STEPS], true)
            && in_array($this->delivery_steps, [DeliveryStep::TWO_STEPS, DeliveryStep::THREE_STEPS], true)
        ) {
            OperationType::withTrashed()->whereIn('id', [$this->xdock_type_id])->update(['deleted_at' => null]);

            Route::withTrashed()->whereIn('id', [$this->crossdock_route_id])->update(['deleted_at' => null]);

            Rule::withTrashed()->where('route_id', $this->crossdock_route_id)->update(['deleted_at' => null]);
        } else {
            OperationType::withTrashed()->whereIn('id', [$this->xdock_type_id])->update(['deleted_at' => now()]);

            Route::withTrashed()->whereIn('id', [$this->crossdock_route_id])->update(['deleted_at' => now()]);

            Rule::withTrashed()->where('route_id', $this->crossdock_route_id)->update(['deleted_at' => now()]);
        }

        if ($this->wasChanged(['name', 'reception_steps'])) {
            $this->receptionRoute?->update([
                'name' => match ($this->reception_steps) {
                    ReceptionStep::ONE_STEP    => __('inventories::seeders.routes.reception-one-step', ['warehouse' => $this->name]),
                    ReceptionStep::TWO_STEPS   => __('inventories::seeders.routes.reception-two-steps', ['warehouse' => $this->name]),
                    ReceptionStep::THREE_STEPS => __('inventories::seeders.routes.reception-three-steps', ['warehouse' => $this->name]),
                },
            ]);
        }

        if ($this->wasChanged(['name', 'delivery_steps'])) {
            $this->deliveryRoute?->update([
                'name' => match ($this->delivery_steps) {
                    DeliveryStep::ONE_STEP    => __('inventories::seeders.routes.delivery-one-step', ['warehouse' => $this->name]),
                    DeliveryStep::TWO_STEPS   => __('inventories::seeders.routes.delivery-two-steps', ['warehouse' => $this->name]),
                    DeliveryStep::THREE_STEPS => __('inventories::seeders.routes.delivery-three-steps', ['warehouse' => $this->name]),
                },
            ]);
        }

        $this->updateRules(
            'reception_steps',
            [
                ReceptionStep::ONE_STEP->value => [
                    'restore' => [
                        // WH: Vendors → Stock => Partners/Vendors → WH/Stock
                        ['source_location_id' => $supplierLocation->id, 'destination_location_id' => $this->lot_stock_location_id, 'operation_type_id' => $this->in_type_id],
                    ],
                    'archive' => [
                        // WH: Input → Quality Control => WH/Input → WH/Quality Control
                        ['source_location_id' => $this->input_stock_location_id, 'destination_location_id' => $this->qc_stock_location_id, 'operation_type_id' => $this->qc_type_id],
                        // WH: Quality Control → Stock => WH/Quality Control → WH/Stock
                        ['source_location_id' => $this->qc_stock_location_id, 'destination_location_id' => $this->lot_stock_location_id, 'operation_type_id' => $this->store_type_id],
                        // WH: Input → Stock => WH/Input → WH/Stock
                        ['source_location_id' => $this->input_stock_location_id, 'destination_location_id' => $this->lot_stock_location_id, 'operation_type_id' => $this->store_type_id],
                    ],
                ],
                ReceptionStep::TWO_STEPS->value => [
                    'restore' => [
                        // WH: Vendors → Stock => Partners/Vendors → WH/Stock
                        ['source_location_id' => $supplierLocation->id, 'destination_location_id' => $this->lot_stock_location_id, 'operation_type_id' => $this->in_type_id],
                        // WH: Input → Stock => WH/Input → WH/Stock
                        ['source_location_id' => $this->input_stock_location_id, 'destination_location_id' => $this->lot_stock_location_id, 'operation_type_id' => $this->store_type_id],
                    ],
                    'archive' => [
                        // WH: Input → Quality Control => WH/Input → WH/Quality Control
                        ['source_location_id' => $this->input_stock_location_id, 'destination_location_id' => $this->qc_stock_location_id, 'operation_type_id' => $this->qc_type_id],
                        // WH: Quality Control → Stock => WH/Quality Control → WH/Stock
                        ['source_location_id' => $this->qc_stock_location_id, 'destination_location_id' => $this->lot_stock_location_id, 'operation_type_id' => $this->store_type_id],
                    ],
                ],
                ReceptionStep::THREE_STEPS->value => [
                    'restore' => [
                        // WH: Vendors → Stock => Partners/Vendors → WH/Stock
                        ['source_location_id' => $supplierLocation->id, 'destination_location_id' => $this->lot_stock_location_id, 'operation_type_id' => $this->in_type_id],
                        // WH: Input → Quality Control => WH/Input → WH/Quality Control
                        ['source_location_id' => $this->input_stock_location_id, 'destination_location_id' => $this->qc_stock_location_id, 'operation_type_id' => $this->qc_type_id],
                        // WH: Quality Control → Stock => WH/Quality Control → WH/Stock
                        ['source_location_id' => $this->qc_stock_location_id, 'destination_location_id' => $this->lot_stock_location_id, 'operation_type_id' => $this->store_type_id],
                    ],
                    'archive' => [
                        // WH: Input → Stock => WH/Input → WH/Stock
                        ['source_location_id' => $this->input_stock_location_id, 'destination_location_id' => $this->lot_stock_location_id, 'operation_type_id' => $this->store_type_id],
                    ],
                ],
            ]
        );

        $this->updateRules(
            'delivery_steps',
            [
                DeliveryStep::ONE_STEP->value => [
                    'restore' => [
                        // WH: Stock → Customers => WH/Stock → Partners/Customers
                        ['source_location_id' => $this->lot_stock_location_id, 'destination_location_id' => $customerLocation->id, 'operation_type_id' => $this->out_type_id],
                    ],
                    'archive' => [
                        // WH: Stock → Customers => WH/Stock → Partners/Customers
                        ['source_location_id' => $this->lot_stock_location_id, 'destination_location_id' => $customerLocation->id, 'operation_type_id' => $this->pick_type_id],
                        // WH: Packing Zone → Output => WH/Packing Zone → WH/Output
                        ['source_location_id' => $this->pack_stock_location_id, 'destination_location_id' => $this->output_stock_location_id, 'operation_type_id' => $this->pack_type_id],
                        // WH: Output → Customers => WH/Output → Partners/Customers
                        ['source_location_id' => $this->output_stock_location_id, 'destination_location_id' => $customerLocation->id, 'operation_type_id' => $this->out_type_id],
                    ],
                ],
                DeliveryStep::TWO_STEPS->value => [
                    'restore' => [
                        // WH: Stock → Customers => WH/Stock → Partners/Customers
                        ['source_location_id' => $this->lot_stock_location_id, 'destination_location_id' => $customerLocation->id, 'operation_type_id' => $this->pick_type_id],
                        // WH: Output → Customers => WH/Output → Partners/Customers
                        ['source_location_id' => $this->output_stock_location_id, 'destination_location_id' => $customerLocation->id, 'operation_type_id' => $this->out_type_id],
                    ],
                    'archive' => [
                        // WH: Stock → Customers => WH/Stock → Partners/Customers
                        ['source_location_id' => $this->lot_stock_location_id, 'destination_location_id' => $customerLocation->id, 'operation_type_id' => $this->out_type_id],
                        // WH: Packing Zone → Output => WH/Packing Zone → WH/Output
                        ['source_location_id' => $this->pack_stock_location_id, 'destination_location_id' => $this->output_stock_location_id, 'operation_type_id' => $this->pack_type_id],
                    ],
                ],
                DeliveryStep::THREE_STEPS->value => [
                    'restore' => [
                        // WH: Stock → Customers => WH/Stock → Partners/Customers
                        ['source_location_id' => $this->lot_stock_location_id, 'destination_location_id' => $customerLocation->id, 'operation_type_id' => $this->pick_type_id],
                        // WH: Packing Zone → Output => WH/Packing Zone → WH/Output
                        ['source_location_id' => $this->pack_stock_location_id, 'destination_location_id' => $this->output_stock_location_id, 'operation_type_id' => $this->pack_type_id],
                        // WH: Output → Customers => WH/Output → Partners/Customers
                        ['source_location_id' => $this->output_stock_location_id, 'destination_location_id' => $customerLocation->id, 'operation_type_id' => $this->out_type_id],
                    ],
                    'archive' => [
                        // WH: Stock → Customers => WH/Stock → Partners/Customers
                        ['source_location_id' => $this->lot_stock_location_id, 'destination_location_id' => $customerLocation->id, 'operation_type_id' => $this->out_type_id],
                    ],
                ],
            ]
        );
    }

    protected function updateLocations(string $stepType, array $steps): void
    {
        $currentStep = $this->{$stepType}?->value ?? $this->{$stepType};

        if (! $currentStep || ! isset($steps[$currentStep])) {
            return;
        }

        $actions = $steps[$currentStep];

        if (isset($actions['archive'])) {
            Location::withTrashed()
                ->whereIn('id', $actions['archive'])
                ->whereNull('deleted_at')
                ->get()
                ->each(fn (Location $location) => $location->delete());
        }

        if (isset($actions['restore'])) {
            Location::withTrashed()
                ->whereIn('id', $actions['restore'])
                ->whereNotNull('deleted_at')
                ->get()
                ->each(fn (Location $location) => $location->restore());
        }
    }

    protected function updateOperationTypes(string $stepType, array $steps): void
    {
        $currentStep = $this->{$stepType}?->value ?? $this->{$stepType};

        if (! $currentStep || ! isset($steps[$currentStep])) {
            return;
        }

        $actions = $steps[$currentStep];

        if (isset($actions['archive'])) {
            OperationType::withTrashed()->whereIn('id', $actions['archive'])->update(['deleted_at' => now()]);
        }

        if (isset($actions['update'])) {
            foreach ($actions['update'] as $id => $update) {
                OperationType::withTrashed()
                    ->where('id', $id)
                    ->update($update);
            }
        }
    }

    protected function updateRules(string $stepType, array $steps): void
    {
        $currentStep = $this->{$stepType}?->value ?? $this->{$stepType};

        if (! $currentStep || ! isset($steps[$currentStep])) {
            return;
        }

        $actions = $steps[$currentStep];

        if (isset($actions['archive'])) {
            foreach ($actions['archive'] as $conditions) {
                Rule::withTrashed()
                    ->where($conditions)
                    ->update(['deleted_at' => now()]);
            }
        }

        if (isset($actions['restore'])) {
            foreach ($actions['restore'] as $conditions) {
                Rule::withTrashed()
                    ->where($conditions)
                    ->update(['deleted_at' => null]);
            }
        }
    }

    protected static function newFactory(): WarehouseFactory
    {
        return WarehouseFactory::new();
    }

    protected function resolveMtoRouteId(): int
    {
        $query = fn () => Route::withoutGlobalScopes()->where('key', 'route.mto');

        $route = $query()->where('company_id', $this->company_id)->first()
            ?? $query()->whereNull('company_id')->first();

        if ($route) {
            return $route->id;
        }

        return Route::create([
            'sort'                        => 1,
            'key'                         => 'route.mto',
            'name'                        => __('inventories::seeders.routes.mto'),
            'product_selectable'          => true,
            'product_category_selectable' => false,
            'warehouse_selectable'        => false,
            'packaging_selectable'        => false,
            'company_id'                  => $this->company_id,
            'creator_id'                  => $this->creator_id,
            'deleted_at'                  => now(),
        ])->id;
    }
}
