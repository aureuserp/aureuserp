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
        Schema::table('edge_devices', function (Blueprint $table): void {
            $table->index(
                ['company_id', 'status', 'last_seen_at'],
                'edge_devices_company_status_seen_index'
            );
        });

        Schema::table('sync_inbox_events', function (Blueprint $table): void {
            $table->index(
                ['source_edge_device_id', 'status', 'occurred_at'],
                'sync_inbox_device_status_time_index'
            );
        });

        Schema::table('sync_outbox_messages', function (Blueprint $table): void {
            $table->index(
                ['target_edge_device_id', 'status', 'available_at'],
                'sync_outbox_device_status_time_index'
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('edge_devices', function (Blueprint $table): void {
            $table->dropIndex('edge_devices_company_status_seen_index');
        });

        Schema::table('sync_inbox_events', function (Blueprint $table): void {
            $table->dropIndex('sync_inbox_device_status_time_index');
        });

        Schema::table('sync_outbox_messages', function (Blueprint $table): void {
            $table->dropIndex('sync_outbox_device_status_time_index');
        });
    }
};
