<?php

declare(strict_types=1);

namespace Webkul\RestaurantReports\Support;

use Carbon\CarbonImmutable;

class ReportContext
{
    public static function companyId(): ?int
    {
        $companyId = auth()->user()?->default_company_id;

        return $companyId === null ? null : (int) $companyId;
    }

    public static function from(): CarbonImmutable
    {
        return CarbonImmutable::now()->startOfMonth();
    }

    public static function to(): CarbonImmutable
    {
        return CarbonImmutable::now()->endOfDay();
    }
}
