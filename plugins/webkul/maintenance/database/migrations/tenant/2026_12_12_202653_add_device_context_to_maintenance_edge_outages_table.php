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
        Schema::table('maintenance_edge_outages', function (Blueprint $table) {
            $table->string('device_name')->nullable();
            $table->string('terminal_name')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('maintenance_edge_outages', function (Blueprint $table) {
            $table->dropColumn(['device_name', 'terminal_name']);
        });
    }
};
