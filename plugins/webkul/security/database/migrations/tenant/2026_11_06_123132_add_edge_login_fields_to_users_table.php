<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('user_id', 50)->nullable()->unique()->after('id');
            $table->text('edge_password_hash')->nullable()->after('password');
            $table->timestamp('edge_credentials_updated_at')->nullable()->after('edge_password_hash');
        });

        DB::table('users')
            ->whereNull('user_id')
            ->orderBy('id')
            ->eachById(function (object $user): void {
                DB::table('users')->where('id', $user->id)->update([
                    'user_id' => 'USR'.str_pad((string) $user->id, 6, '0', STR_PAD_LEFT),
                ]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
            $table->dropColumn(['user_id', 'edge_password_hash', 'edge_credentials_updated_at']);
        });
    }
};
