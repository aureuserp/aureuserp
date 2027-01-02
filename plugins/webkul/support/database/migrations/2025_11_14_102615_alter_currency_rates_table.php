<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        db_dialect()->alterColumnType('currency_rates', 'name', 'date', 'date', 'name::date');
    }

    public function down(): void
    {
        db_dialect()->alterColumnType('currency_rates', 'name', 'string', 'varchar(255)', 'name::text');
    }
};
