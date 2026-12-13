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
        Schema::table('table_views', function (Blueprint $table) {
            $table->unsignedBigInteger('company_id')->nullable();
            $table->foreignId('shared_role_id')->nullable()->constrained('roles')->nullOnDelete();
            $table->index(['company_id', 'filterable_type', 'shared_role_id'], 'table_views_by_role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_views', function (Blueprint $table) {
            $table->dropIndex('table_views_by_role');
            $table->dropConstrainedForeignId('shared_role_id');
            $table->dropColumn('company_id');
        });
    }
};
