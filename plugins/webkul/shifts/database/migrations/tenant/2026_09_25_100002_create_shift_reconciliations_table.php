<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shift_reconciliations', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('shift_id')->unique();
            $table->decimal('opening_float', 18, 4)->default(0.0000);
            $table->decimal('cash_sales_total', 18, 4)->default(0.0000);
            $table->decimal('cash_returns_total', 18, 4)->default(0.0000);
            $table->decimal('cash_in_total', 18, 4)->default(0.0000);
            $table->decimal('cash_out_total', 18, 4)->default(0.0000);
            $table->decimal('expected_cash_in_drawer', 18, 4)->default(0.0000);
            $table->decimal('actual_counted_cash', 18, 4)->default(0.0000);
            $table->decimal('cash_variance', 18, 4)->default(0.0000);
            $table->decimal('card_sales_total', 18, 4)->default(0.0000);
            $table->decimal('other_sales_total', 18, 4)->default(0.0000);
            $table->decimal('gross_sales_total', 18, 4)->default(0.0000);
            $table->decimal('net_sales_total', 18, 4)->default(0.0000);
            $table->decimal('total_tax_collected', 18, 4)->default(0.0000);
            $table->decimal('total_discounts_given', 18, 4)->default(0.0000);
            $table->integer('total_orders_count')->default(0);
            $table->integer('voided_orders_count')->default(0);
            $table->json('cash_denominations')->nullable();
            $table->text('variance_reason')->nullable();
            $table->unsignedBigInteger('approved_by_user_id')->nullable();
            $table->timestamps();

            $table->foreign('shift_id')->references('id')->on('shifts')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shift_reconciliations');
    }
};
