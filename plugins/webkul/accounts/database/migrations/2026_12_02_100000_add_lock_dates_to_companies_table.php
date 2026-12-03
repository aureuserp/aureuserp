<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            if (! Schema::hasColumn('companies', 'fiscalyear_lock_date')) {
                $table->date('fiscalyear_lock_date')->nullable();
            }

            if (! Schema::hasColumn('companies', 'period_lock_date')) {
                $table->date('period_lock_date')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            if (Schema::hasColumn('companies', 'fiscalyear_lock_date')) {
                $table->dropColumn('fiscalyear_lock_date');
            }

            if (Schema::hasColumn('companies', 'period_lock_date')) {
                $table->dropColumn('period_lock_date');
            }
        });
    }
};
