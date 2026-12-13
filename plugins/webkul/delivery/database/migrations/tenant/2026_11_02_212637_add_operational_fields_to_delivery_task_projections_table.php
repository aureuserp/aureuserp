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
        Schema::table('delivery_task_projections', function (Blueprint $table) {
            $table->foreignId('company_id')->nullable()->after('edge_order_id')->constrained('companies')->nullOnDelete();
            $table->foreignId('zone_id')->nullable()->after('company_id')->constrained('delivery_zones')->nullOnDelete();
            $table->string('order_number')->nullable()->after('edge_order_id')->index();
            $table->decimal('delivery_fee', 12, 4)->default(0)->after('status');
            $table->decimal('cod_amount', 12, 4)->default(0)->after('delivery_fee');
            $table->timestamp('assigned_at')->nullable()->after('source_updated_at');
            $table->timestamp('dispatched_at')->nullable()->after('assigned_at');
            $table->timestamp('delivered_at')->nullable()->after('dispatched_at');
            $table->timestamp('failed_at')->nullable()->after('delivered_at');
            $table->timestamp('cancelled_at')->nullable()->after('failed_at');
            $table->timestamp('cod_settled_at')->nullable()->after('cancelled_at');
            $table->index(['company_id', 'status', 'source_updated_at'], 'delivery_tasks_company_status_date_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('delivery_task_projections', function (Blueprint $table) {
            $table->dropIndex('delivery_tasks_company_status_date_idx');
            $table->dropConstrainedForeignId('zone_id');
            $table->dropConstrainedForeignId('company_id');
            $table->dropColumn([
                'order_number',
                'delivery_fee',
                'cod_amount',
                'assigned_at',
                'dispatched_at',
                'delivered_at',
                'failed_at',
                'cancelled_at',
                'cod_settled_at',
            ]);
        });
    }
};
