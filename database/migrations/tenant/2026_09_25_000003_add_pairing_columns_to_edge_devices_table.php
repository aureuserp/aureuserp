<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('edge_devices', function (Blueprint $table): void {
            $table->string('pairing_token', 64)->nullable()->unique()->after('status');
            $table->timestamp('pairing_token_expires_at')->nullable()->after('pairing_token');
        });
    }

    public function down(): void
    {
        Schema::table('edge_devices', function (Blueprint $table): void {
            $table->dropColumn(['pairing_token', 'pairing_token_expires_at']);
        });
    }
};
