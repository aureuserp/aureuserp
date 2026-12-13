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
        Schema::table('edge_devices', function (Blueprint $table) {
            $table->string('desired_config_version', 64)->nullable()->after('last_seen_at');
            $table->string('reported_config_version', 64)->nullable()->after('desired_config_version');
            $table->char('reported_config_checksum', 64)->nullable()->after('reported_config_version');
            $table->timestamp('config_applied_at')->nullable()->after('reported_config_checksum');
            $table->timestamp('config_refresh_requested_at')->nullable()->after('config_applied_at');
            $table->unsignedInteger('pending_sync_count')->default(0)->after('config_refresh_requested_at');
            $table->text('last_sync_error')->nullable()->after('pending_sync_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('edge_devices', function (Blueprint $table) {
            $table->dropColumn([
                'desired_config_version',
                'reported_config_version',
                'reported_config_checksum',
                'config_applied_at',
                'config_refresh_requested_at',
                'pending_sync_count',
                'last_sync_error',
            ]);
        });
    }
};
