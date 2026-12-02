<?php

use Illuminate\Database\Migrations\Migration;
use Webkul\Inventory\Models\Route;
use Webkul\Inventory\Settings\LogisticSettings;
use Webkul\Inventory\Support\DefaultRoutes;

return new class extends Migration
{
    public function up(): void
    {
        if (Route::withTrashed()->whereKey(DefaultRoutes::DROPSHIP_ROUTE_ID)->exists()
            && settings(LogisticSettings::class)->enable_dropshipping) {
            DefaultRoutes::setDropshipEnabled(true);
        }
    }

    public function down(): void {}
};
