<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurant_table_session_projections', function (Blueprint $table): void {
            $table->index(['table_id', 'status'], 'table_sessions_table_status_index');
            $table->index(['status', 'source_updated_at'], 'table_sessions_status_updated_index');
            $table->index('last_synced_at', 'table_sessions_last_synced_index');
        });
    }

    public function down(): void
    {
        Schema::table('restaurant_table_session_projections', function (Blueprint $table): void {
            $table->dropIndex('table_sessions_table_status_index');
            $table->dropIndex('table_sessions_status_updated_index');
            $table->dropIndex('table_sessions_last_synced_index');
        });
    }
};
