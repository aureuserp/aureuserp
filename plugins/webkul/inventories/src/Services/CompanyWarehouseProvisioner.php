<?php

namespace Webkul\Inventory\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Webkul\Inventory\Models\Warehouse;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\Scopes\CompanyScope;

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

        return Warehouse::create([
            'name'       => $company->name,
            'code'       => 'WH',
            'company_id' => $company->id,
            'creator_id' => $company->creator_id ?? Auth::id(),
        ]);
    }
}
