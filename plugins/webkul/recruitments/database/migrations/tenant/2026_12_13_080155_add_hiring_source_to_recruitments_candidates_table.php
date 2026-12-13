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
        Schema::table('recruitments_candidates', function (Blueprint $table) {
            $table->unsignedBigInteger('hired_applicant_id')->nullable()->unique();
            $table->unsignedBigInteger('hired_by')->nullable();
            $table->timestamp('converted_at')->nullable();
            $table->unsignedBigInteger('login_approved_by')->nullable();
            $table->timestamp('login_approved_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recruitments_candidates', function (Blueprint $table) {
            $table->dropUnique(['hired_applicant_id']);
            $table->dropColumn(['hired_applicant_id', 'hired_by', 'converted_at', 'login_approved_by', 'login_approved_at']);
        });
    }
};
