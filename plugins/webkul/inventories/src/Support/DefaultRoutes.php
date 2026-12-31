<?php

namespace Webkul\Inventory\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Webkul\Inventory\Enums\OperationType as OperationTypeEnum;
use Webkul\Inventory\Enums\RuleAction;
use Webkul\Inventory\Models\OperationType;
use Webkul\Inventory\Models\Route;
use Webkul\Support\Models\Scopes\CompanyScope;

final class DefaultRoutes
{
    private const BUY_ROUTE_ID = 5;

    public const DROPSHIP_ROUTE_ID = 6;

    public const DROPSHIP_OPERATION_TYPE_ID = 9;

    public static function setBuyEnabled(bool $enabled): void
    {
        if (Schema::hasTable('inventories_routes') && Schema::hasTable('inventories_rules')) {
            self::setEnabled(self::BUY_ROUTE_ID, 13, 1, $enabled);
        }
    }

    public static function setDropshipEnabled(bool $enabled): void
    {
        self::setEnabled(self::DROPSHIP_ROUTE_ID, 14, self::DROPSHIP_OPERATION_TYPE_ID, $enabled);
    }

    private static function setEnabled(int $routeId, int $ruleId, int $operationTypeId, bool $enabled): void
    {
        DB::transaction(function () use ($routeId, $ruleId, $operationTypeId, $enabled): void {
            $route = Route::withTrashed()->whereNull('company_id')->lockForUpdate()->find($routeId);

            // The global route's seeded rule and operation type belong to the installer's company.
            $rule = $route?->rules()
                ->withTrashed()
                ->withoutGlobalScope(CompanyScope::class)
                ->where('operation_type_id', $operationTypeId)
                ->where('action', RuleAction::BUY)
                ->find($ruleId);

            $deletedAt = $enabled ? null : now();

            if ($rule) {
                $route->update(['deleted_at' => $deletedAt]);
                $rule->update(['deleted_at' => $deletedAt]);
            }

            if ($routeId === self::DROPSHIP_ROUTE_ID) {
                OperationType::withTrashed()
                    ->withoutGlobalScope(CompanyScope::class)
                    ->whereKey(self::DROPSHIP_OPERATION_TYPE_ID)
                    ->where('type', OperationTypeEnum::DROPSHIP)
                    ->update(['deleted_at' => $deletedAt]);
            }
        });
    }
}
