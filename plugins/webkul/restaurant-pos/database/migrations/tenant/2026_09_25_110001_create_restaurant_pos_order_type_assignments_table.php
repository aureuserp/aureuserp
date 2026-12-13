<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurant_pos_order_type_assignments', function (Blueprint $table): void {
            $table->id();
            $table->string('order_number')->unique();
            $table->uuid('order_uuid')->nullable()->index();
            $table->foreignId('order_type_id')->constrained('restaurant_pos_order_types')->cascadeOnDelete();
            $table->unsignedBigInteger('table_id')->nullable()->index();
            $table->string('table_name')->nullable();
            $table->unsignedSmallInteger('covers_count')->nullable();
            $table->string('guest_name')->nullable();
            $table->text('notes')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_pos_order_type_assignments');
    }
};
