<?php

namespace App\Http\Controllers\Api\Platform;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use Illuminate\Http\JsonResponse;
use Stancl\Tenancy\Contracts\TenantWithDatabase;
use Stancl\Tenancy\Database\DatabaseManager;
use Stancl\Tenancy\Jobs\DeleteDatabase;

class DeleteTenantController extends Controller
{
    /**
     * Permanently delete the tenant, its domains and its database.
     */
    public function __invoke(Tenant $tenant, DatabaseManager $databaseManager): JsonResponse
    {
        $tenantId = $tenant->getTenantKey();

        if ($tenant instanceof TenantWithDatabase && $tenant->database()->manager()->databaseExists($tenant->database()->getName())) {
            (new DeleteDatabase($tenant))->handle($databaseManager);
        }

        $tenant->domains()->delete();
        $tenant->delete();

        return response()->json([
            'data' => [
                'tenant_id' => $tenantId,
                'status'    => 'deleted',
            ],
        ]);
    }
}
