<?php

namespace App\Jobs;

use App\Actions\Tenancy\InstallTenantPlugins;
use App\Actions\Tenancy\SyncTenantPlugins;
use App\Models\Tenant;
use BezhanSalleh\FilamentShield\Support\Utils;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Stancl\Tenancy\Jobs\CreateDatabase;
use Throwable;
use Webkul\PluginManager\Database\Seeders\PluginSeeder;
use Webkul\Security\Models\User;
use Webkul\Support\Models\Company;
use Webkul\Support\Models\Currency;

class ProvisionTenantDatabase implements ShouldQueue
{
    use Queueable;

    public int $tries = 0;

    public int $maxExceptions = 3;

    public int $timeout = 1500;

    public bool $failOnTimeout = true;

    /** @return list<WithoutOverlapping> */
    public function middleware(): array
    {
        return [(new WithoutOverlapping($this->tenantId))->releaseAfter(60)->expireAfter($this->timeout + 60)];
    }

    /**
     * @param  array<int, array<string, mixed>>  $plugins
     * @param  array{name: string, email: string, password: string}|null  $admin  Password must already be hashed.
     */
    public function __construct(
        public readonly string $tenantId,
        public readonly array $plugins = [],
        public readonly ?array $admin = null,
        public readonly ?string $currency = null,
    ) {
        $this->onQueue('tenant-provisioning');
    }

    public function handle(
        InstallTenantPlugins $installTenantPlugins,
        SyncTenantPlugins $syncTenantPlugins,
    ): void {
        set_time_limit($this->timeout);

        $tenant = Tenant::query()->findOrFail($this->tenantId);
        if ($tenant->provisioning_status === 'ready') {
            return;
        }

        $tenant->update(['provisioning_status' => 'provisioning']);

        $this->runStep($tenant, 'database', function () use ($tenant): void {
            $database = $tenant->database();

            if (! $database->manager()->databaseExists($database->getName())) {
                app()->call([new CreateDatabase($tenant), 'handle']);
            }
        });

        $this->runStep($tenant, 'migrations', function () use ($tenant): void {
            $exitCode = $tenant->run(fn (): int => Artisan::call('migrate', [
                ...config('tenancy.migration_parameters', []),
                '--database' => 'tenant',
                '--force'    => true,
            ]));

            if ($exitCode !== 0) {
                throw new RuntimeException('Tenant migrations failed.');
            }
        });

        $this->runStep($tenant, 'core_data', fn () => $this->seedCoreInstallationData($tenant));

        if ($this->currency !== null) {
            $this->runStep($tenant, 'currency', fn () => $tenant->run(
                fn () => DB::transaction(fn () => $this->applyBaseCurrency($this->currency)),
            ));
        }

        if ($this->admin !== null) {
            $this->runStep($tenant, 'administrator', fn () => $tenant->run(
                fn () => DB::transaction(fn () => $this->createAdminUser()),
            ));
        }

        $this->runStep($tenant, 'essential_plugins', fn () => $tenant->run(
            fn () => $installTenantPlugins->execute(config('tenancy.essential_plugins', [])),
        ));

        if ($this->plugins !== []) {
            $this->runStep($tenant, 'plugin_catalog', fn () => $syncTenantPlugins->execute($tenant, $this->plugins));
        }

        $this->runStep($tenant, 'permissions', fn () => $tenant->run(fn () => $this->generateRolesAndPermissions()));

        $tenant->refresh()->update([
            'provisioning_status' => 'ready',
            'provisioning_step'   => null,
            'provisioned_at'      => now()->toIso8601String(),
        ]);
    }

    private function runStep(Tenant $tenant, string $step, callable $operation): void
    {
        $completed = $tenant->provisioning_completed_steps ?? [];

        if (array_key_exists($step, $completed)) {
            return;
        }

        $tenant->refresh()->update(['provisioning_step' => $step]);

        $operation();

        $tenant->refresh()->update([
            'provisioning_completed_steps' => [...$completed, $step => now()->toIso8601String()],
        ]);
    }

    private function seedCoreInstallationData(Tenant $tenant): void
    {
        $tenant->run(function (): void {
            $hasCurrencies = DB::table('currencies')->exists();
            $hasCompany = DB::table('companies')->exists();

            if ($hasCurrencies && $hasCompany) {
                if (! DB::table('plugins')->exists()) {
                    app(PluginSeeder::class)->run();
                }

                $this->generateRolesAndPermissions();

                return;
            }

            if ($hasCurrencies || $hasCompany) {
                throw new RuntimeException('Tenant core seed data is incomplete; refusing to seed over a partially initialized tenant database.');
            }

            DB::connection('tenant')->transaction(function (): void {
                $exitCode = Artisan::call('db:seed', ['--force' => true]);

                if ($exitCode !== 0) {
                    throw new RuntimeException('Tenant core seeders failed with exit code '.$exitCode.'.');
                }
            });

            $this->generateRolesAndPermissions();
        });
    }

    /**
     * Sets the website-selected base currency on the tenant's company and settings.
     */
    private function applyBaseCurrency(string $code): void
    {
        $currency = Currency::findByCode($code);

        if (! $currency) {
            throw new RuntimeException("Currency [{$code}] is not available in the tenant database.");
        }

        Company::query()->update(['currency_id' => $currency->id]);

        DB::table('settings')->updateOrInsert(
            ['group' => 'currency', 'name' => 'default_currency_id'],
            ['payload' => json_encode($currency->id), 'updated_at' => now()],
        );
    }

    /**
     * Mirrors the admin user step of erp:install inside the tenant database.
     */
    private function createAdminUser(): void
    {
        $company = Company::query()->firstOrFail();

        $user = User::query()->updateOrCreate(['email' => $this->admin['email']], [
            'name'                => $this->admin['name'],
            'password'            => $this->admin['password'],
            'resource_permission' => 'global',
            'default_company_id'  => $company->id,
            'is_default'          => true,
        ]);

        $user->allowedCompanies()->syncWithoutDetaching(Company::query()->pluck('id')->all());

        if (! $user->hasRole(Utils::getPanelUserRoleName())) {
            $user->assignRole(Utils::getPanelUserRoleName());
        }

        $company->update(['creator_id' => $user->id]);

        foreach ([
            ['general', 'default_company_id', $company->id],
            ['general', 'default_role_id', Role::query()->value('id')],
            ['currency', 'default_currency_id', $company->currency_id],
        ] as [$group, $name, $payload]) {
            if ($payload === null) {
                continue;
            }

            DB::table('settings')->updateOrInsert(
                ['group' => $group, 'name' => $name],
                ['payload' => json_encode($payload), 'updated_at' => now()],
            );
        }
    }

    /**
     * Mirrors the roles and permissions step of erp:install inside the tenant database.
     */
    private function generateRolesAndPermissions(): void
    {
        $adminRole = Role::query()->firstOrCreate([
            'name'       => Utils::getPanelUserRoleName(),
            'is_default' => true,
        ]);

        $exitCode = Artisan::call('shield:generate', [
            '--all'    => true,
            '--option' => 'permissions',
            '--panel'  => 'admin',
        ]);

        if ($exitCode !== 0) {
            throw new RuntimeException('Tenant roles and permissions generation failed with exit code '.$exitCode.'.');
        }

        $adminRole->syncPermissions(Permission::all());
    }

    public function failed(?Throwable $exception): void
    {
        $tenant = Tenant::query()->find($this->tenantId);

        if ($tenant !== null && $tenant->provisioning_status !== 'ready') {
            $tenant->update(['provisioning_status' => 'failed']);
        }
    }
}
