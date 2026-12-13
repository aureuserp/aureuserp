<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cash_movements', function (Blueprint $table): void {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->unsignedBigInteger('company_id')->nullable()->index();
            $table->unsignedBigInteger('shift_id')->index();
            $table->unsignedBigInteger('vault_id')->index();
            $table->string('type', 32)->index(); // FLOAT_IN, PAY_IN, PAY_OUT, SAFE_DROP, DRIVER_SETTLE
            $table->decimal('amount', 18, 4);
            $table->string('reason_category', 100)->nullable();
            $table->text('description')->nullable();
            $table->unsignedBigInteger('user_id')->index();
            $table->unsignedBigInteger('authorized_by_id')->nullable();
            $table->timestamps();

            $table->foreign('shift_id')->references('id')->on('shifts')->cascadeOnDelete();
            $table->foreign('vault_id')->references('id')->on('shifts_vaults')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cash_movements');
    }
};
