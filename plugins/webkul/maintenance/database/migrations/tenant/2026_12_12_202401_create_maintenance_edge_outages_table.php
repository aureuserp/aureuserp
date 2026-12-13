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
        Schema::create('maintenance_edge_outages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('edge_device_id');
            $table->foreignId('maintenance_request_id')->constrained('maintenance_requests')->cascadeOnDelete();
            $table->timestamp('last_seen_at');
            $table->timestamp('detected_at');
            $table->timestamp('recovered_at')->nullable();
            $table->unique(['edge_device_id', 'last_seen_at'], 'maintenance_edge_outage_unique');
            $table->index(['edge_device_id', 'recovered_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('maintenance_edge_outages');
    }
};
