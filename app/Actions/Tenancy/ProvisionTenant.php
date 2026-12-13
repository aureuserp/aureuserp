<?php

namespace App\Actions\Tenancy;

use App\Jobs\ProvisionTenantDatabase;
use App\Models\Tenant;
use Illuminate\Support\Facades\Hash;
use Throwable;

class ProvisionTenant
{
    /** @param array<string, mixed> $attributes */
    public function execute(array $attributes): Tenant
    {
        $tenant = null;

        try {
            $tenant = (new Tenant)->getConnection()->transaction(function () use ($attributes): Tenant {
                $tenant = Tenant::query()->create([
                    'platform_customer_id' => $attributes['platform_customer_id'],
                    'provisioning_status'  => 'provisioning',
                    'subscription'         => $attributes['subscription'],
                    'plugin_purchases'     => [],
                ]);

                $domain = $attributes['subdomain'].'.'.config('services.platform_api.tenant_root_domain');
                $tenant->domains()->create(['domain' => $domain]);

                return $tenant;
            });

            $admin = isset($attributes['admin']) ? [
                'name'     => $attributes['admin']['name'],
                'email'    => $attributes['admin']['email'],
                'password' => Hash::make($attributes['admin']['password']),
            ] : null;

            ProvisionTenantDatabase::dispatch(
                $tenant->getTenantKey(),
                $attributes['plugins'] ?? [],
                $admin,
                isset($attributes['currency']) ? strtoupper($attributes['currency']) : null,
            );

            return $tenant->refresh();
        } catch (Throwable $exception) {
            if ($tenant?->exists && $tenant->refresh()->provisioning_status !== 'ready') {
                $tenant->update(['provisioning_status' => 'failed']);
            }

            throw $exception;
        }
    }
}
