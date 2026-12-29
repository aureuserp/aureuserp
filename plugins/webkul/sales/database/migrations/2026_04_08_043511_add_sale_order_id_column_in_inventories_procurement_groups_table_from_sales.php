<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('inventories_procurement_groups')) {
            Schema::table('inventories_procurement_groups', function (Blueprint $table): void {
                if (! Schema::hasColumn('inventories_procurement_groups', 'sale_order_id')) {
                    $table->foreignId('sale_order_id')
                        ->nullable()
                        ->constrained('sales_orders')
                        ->restrictOnDelete();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('inventories_procurement_groups')) {
            Schema::table('inventories_procurement_groups', function (Blueprint $table): void {
                if (Schema::hasColumn('inventories_procurement_groups', 'sale_order_id')) {
                    $table->dropForeign(['sale_order_id']);
                    $table->dropColumn('sale_order_id');
                }
            });
        }
    }
};
