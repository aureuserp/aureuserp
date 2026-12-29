<?php

namespace Webkul\Support\Traits;

use Webkul\Support\Models\Scopes\CompanyScope;
use Webkul\Support\Services\CompanyContext;

trait BelongsToCompany
{
    public static function bootBelongsToCompany(): void
    {
        static::addGlobalScope(new CompanyScope);

        static::creating(function ($model): void {
            if (empty($model->company_id) && static::autoAssignsCompany()) {
                $model->company_id ??= app(CompanyContext::class)->currentId();
            }
        });
    }

    public static function autoAssignsCompany(): bool
    {
        return true;
    }
}
