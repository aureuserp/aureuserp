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
        Schema::table('restaurant_pos_order_type_assignments', function (Blueprint $table): void {
            $table->string('display_number', 16)->nullable()->after('order_number');
            $table->uuid('shift_public_id')->nullable()->after('display_number');
            $table->string('shift_number', 100)->nullable()->after('shift_public_id');
            $table->char('source_code', 1)->nullable()->after('shift_number');
            $table->unsignedInteger('shift_sequence')->nullable()->after('source_code');

            $table->unique(
                ['company_id', 'shift_public_id', 'source_code', 'shift_sequence'],
                'pos_order_shift_source_sequence_unique',
            );
            $table->index(['company_id', 'display_number', 'created_at'], 'pos_order_display_number_lookup');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurant_pos_order_type_assignments', function (Blueprint $table): void {
            $table->dropUnique('pos_order_shift_source_sequence_unique');
            $table->dropIndex('pos_order_display_number_lookup');
            $table->dropColumn(['display_number', 'shift_public_id', 'shift_number', 'source_code', 'shift_sequence']);
        });
    }
};
