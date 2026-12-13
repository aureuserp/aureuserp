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
        Schema::create('edge_device_heartbeats', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('edge_device_id')->constrained('edge_devices')->cascadeOnDelete();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->timestamp('observed_at');
            $table->string('minute_bucket', 16);
            $table->unsignedInteger('pending_sync_count')->default(0);
            $table->boolean('has_sync_error')->default(false);
            $table->unsignedInteger('latency_ms')->nullable();

            $table->unique(['edge_device_id', 'minute_bucket'], 'edge_heartbeat_device_minute_unique');
            $table->index(['company_id', 'observed_at'], 'edge_heartbeat_company_period');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('edge_device_heartbeats');
    }
};
