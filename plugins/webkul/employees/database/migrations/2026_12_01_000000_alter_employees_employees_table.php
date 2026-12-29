<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees_employees', function (Blueprint $table): void {
            $table->string('distance_home_work_unit')->default('kilometer')->nullable()->comment('Distance Home Work Unit')->change();
        });

        DB::table('employees_employees')
            ->where('distance_home_work_unit', 'km')
            ->update(['distance_home_work_unit' => 'kilometer']);
    }

    public function down(): void
    {
        Schema::table('employees_employees', function (Blueprint $table): void {
            $table->string('distance_home_work_unit')->default('km')->nullable()->comment('Distance Home Work Unit')->change();
        });
    }
};
