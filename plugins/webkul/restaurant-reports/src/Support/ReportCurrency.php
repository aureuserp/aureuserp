<?php

namespace Webkul\RestaurantReports\Support;

use Illuminate\Support\Facades\Schema;
use Webkul\Support\Models\Company;

class ReportCurrency
{
    /**
     * ISO code of the base currency configured for the tenant's company.
     */
    public static function code(): string
    {
        $fallback = (string) config('app.currency');

        if (! Schema::hasTable('companies')) {
            return $fallback;
        }

        $company = auth()->user()?->defaultCompany ?? Company::query()->first();

        return $company?->currency?->name ?? $fallback;
    }
}
