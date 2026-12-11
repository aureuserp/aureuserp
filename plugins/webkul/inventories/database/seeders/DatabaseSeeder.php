<?php

namespace Webkul\Inventory\Database\Seeders;

use Illuminate\Database\Seeder;
use Webkul\Inventory\Support\DefaultRoutes;
use Webkul\PluginManager\Package;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            LocationSeeder::class,
            RouteSeeder::class,
            OperationTypeSeeder::class,
            RuleSeeder::class,
            WarehouseSeeder::class,
            SequenceSeeder::class,
        ]);

        if (Package::isPluginInstalled('purchases')) {
            DefaultRoutes::setBuyEnabled(true);
        }
    }
}
