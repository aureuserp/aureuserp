<?php

use Illuminate\Database\Migrations\Migration;
use Webkul\Inventory\Support\DefaultRoutes;

return new class extends Migration
{
    public function up(): void
    {
        DefaultRoutes::setBuyEnabled(true);
    }

    public function down(): void {}
};
