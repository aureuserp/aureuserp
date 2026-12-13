<?php

declare(strict_types=1);

namespace App\Models;

use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\Concerns\HasDatabase;
use Stancl\Tenancy\Database\Concerns\HasDomains;
use Stancl\Tenancy\Database\Models\Tenant as BaseTenant;

class Tenant extends BaseTenant implements TenantWithDatabase
{
    use HasDatabase;
    use HasDomains;

    public function isReadyForRequests(): bool
    {
        return in_array($this->provisioning_status, [null, 'ready'], true);
    }

    public function run(callable $callback): mixed
    {
        $originalTenant = tenant();

        try {
            tenancy()->initialize($this);

            return $callback($this);
        } finally {
            if ($originalTenant !== null) {
                tenancy()->initialize($originalTenant);
            } else {
                tenancy()->end();
            }
        }
    }
}
