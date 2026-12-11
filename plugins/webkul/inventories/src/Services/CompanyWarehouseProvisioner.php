<?php

namespace Webkul\Inventory\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Webkul\Inventory\Models\Warehouse;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\Scopes\CompanyScope;
use Webkul\Support\Services\CompanyContext;

class CompanyWarehouseProvisioner
{
    public function provision(Company $company): ?Warehouse
    {
        if (Auth::guest() || ! Schema::hasTable('inventories_warehouses')) {
            return null;
        }

        $exists = Warehouse::withoutGlobalScope(CompanyScope::class)
            ->where('company_id', $company->id)
            ->exists();

        if ($exists) {
            return null;
        }

        $taken = Warehouse::withoutGlobalScope(CompanyScope::class)
            ->withTrashed()
            ->where('company_id', $company->id)
            ->get(['name', 'code']);

        $suffix = 1;

        while ($taken->contains(fn (Warehouse $warehouse) => $warehouse->code === self::code($suffix) || $warehouse->name === self::name($company, $suffix))) {
            $suffix++;
        }

        return app(CompanyContext::class)->withoutScope(fn () => Warehouse::create([
            'name'       => self::name($company, $suffix),
            'code'       => self::code($suffix),
            'company_id' => $company->id,
            'creator_id' => $company->creator_id ?? Auth::id(),
        ]));
    }

    protected static function code(int $suffix): string
    {
        return $suffix > 1 ? 'WH'.$suffix : 'WH';
    }

    protected static function name(Company $company, int $suffix): string
    {
        return $suffix > 1 ? $company->name.' '.$suffix : $company->name;
    }
}
