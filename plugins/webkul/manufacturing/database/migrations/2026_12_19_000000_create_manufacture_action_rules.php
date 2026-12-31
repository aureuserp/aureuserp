<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Webkul\Inventory\Enums\GroupPropagation;
use Webkul\Inventory\Enums\ManufactureStep;
use Webkul\Inventory\Enums\ProcureMethod;
use Webkul\Inventory\Enums\RuleAction;
use Webkul\Inventory\Enums\RuleAuto;

return new class extends Migration
{
    public function up(): void
    {
        if (
            ! Schema::hasTable('inventories_warehouses')
            || ! Schema::hasTable('inventories_rules')
            || ! Schema::hasColumn('inventories_warehouses', 'manufacture_pull_id')
            || ! Schema::hasColumn('inventories_rules', 'key')
        ) {
            return;
        }

        foreach (DB::table('inventories_warehouses')->whereNotNull('pbm_route_id')->whereNotNull('manu_type_id')->get() as $warehouse) {
            $existingRule = DB::table('inventories_rules')
                ->where('warehouse_id', $warehouse->id)
                ->where('route_id', $warehouse->pbm_route_id)
                ->where('operation_type_id', $warehouse->manu_type_id)
                ->where('action', RuleAction::MANUFACTURE)
                ->first();

            if ($existingRule) {
                DB::table('inventories_rules')
                    ->where('id', $existingRule->id)
                    ->update([
                        'key'        => $existingRule->key ?? 'rule.manufacture',
                        'deleted_at' => null,
                        'updated_at' => now(),
                    ]);

                $ruleId = $existingRule->id;
            } else {
                $ruleId = DB::table('inventories_rules')->insertGetId([
                    'sort'                     => 14,
                    'key'                      => 'rule.manufacture',
                    'name'                     => trans('manufacturing::seeders.rules.manufacture', ['code' => $warehouse->code]),
                    'route_sort'               => 10,
                    'delay'                    => 0,
                    'group_propagation_option' => GroupPropagation::PROPAGATE,
                    'action'                   => RuleAction::MANUFACTURE,
                    'procure_method'           => ProcureMethod::MAKE_TO_ORDER,
                    'auto'                     => RuleAuto::MANUAL,
                    'location_dest_from_rule'  => false,
                    'propagate_cancel'         => $warehouse->manufacture_steps === ManufactureStep::THREE_STEPS->value,
                    'propagate_carrier'        => false,
                    'source_location_id'       => null,
                    'destination_location_id'  => $warehouse->lot_stock_location_id,
                    'route_id'                 => $warehouse->pbm_route_id,
                    'operation_type_id'        => $warehouse->manu_type_id,
                    'warehouse_id'             => $warehouse->id,
                    'company_id'               => $warehouse->company_id,
                    'creator_id'               => $warehouse->creator_id,
                    'created_at'               => now(),
                    'updated_at'               => now(),
                ]);
            }

            DB::table('inventories_warehouses')
                ->where('id', $warehouse->id)
                ->whereNull('manufacture_pull_id')
                ->update(['manufacture_pull_id' => $ruleId]);
        }
    }

    public function down(): void {}
};
