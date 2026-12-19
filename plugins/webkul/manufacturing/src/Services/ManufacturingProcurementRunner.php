<?php

namespace Webkul\Manufacturing\Services;

use Illuminate\Support\Collection;
use Webkul\Inventory\Services\ProcurementRunner;

class ManufacturingProcurementRunner extends ProcurementRunner
{
    protected function runManufactureRules(Collection $pairs): void
    {
        app(ManufacturingProcurement::class)->run($pairs);
    }
}
