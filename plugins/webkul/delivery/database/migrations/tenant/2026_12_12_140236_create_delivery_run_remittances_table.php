<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('delivery_run_remittances', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('run_id')->constrained('delivery_runs')->restrictOnDelete();
            $table->foreignId('cash_movement_id')->constrained('cash_movements')->restrictOnDelete();
            $table->decimal('amount', 18, 4);
            $table->unique(['run_id', 'cash_movement_id'], 'delivery_remittances_run_movement_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_run_remittances');
    }
};
