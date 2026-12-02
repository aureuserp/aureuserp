<?php

namespace Webkul\Account\Models;

use Carbon\CarbonImmutable;
use Webkul\Support\Models\Company as BaseCompany;

class Company extends BaseCompany
{
    public function __construct(array $attributes = [])
    {
        $this->mergeFillable([
            'fiscalyear_lock_date',
            'period_lock_date',
        ]);

        $this->mergeCasts([
            'fiscalyear_lock_date' => 'immutable_date',
            'period_lock_date'     => 'immutable_date',
        ]);

        parent::__construct($attributes);
    }

    public function lockDateFor(bool $isAdviser): ?CarbonImmutable
    {
        if ($isAdviser) {
            return $this->fiscalyear_lock_date;
        }

        return collect([$this->fiscalyear_lock_date, $this->period_lock_date])
            ->filter()
            ->max();
    }
}
