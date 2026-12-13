<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurant_pos_recipes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('product_id')->constrained('products_products')->cascadeOnDelete();
            $table->string('code')->nullable();
            $table->string('name');
            $table->string('type')->default('standard'); // standard, sub_recipe, prep
            $table->decimal('yield_quantity', 12, 4)->default(1.0000);
            $table->foreignId('uom_id')->nullable();
            $table->decimal('estimated_cost', 15, 4)->default(0);
            $table->boolean('is_active')->default(true);
            $table->text('instructions')->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'product_id'], 'pos_recipes_comp_prod_unique');
        });

        Schema::create('restaurant_pos_recipe_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('recipe_id')->constrained('restaurant_pos_recipes')->cascadeOnDelete();
            $table->foreignId('raw_product_id')->constrained('products_products')->restrictOnDelete();
            $table->decimal('quantity', 12, 4)->default(1.0000);
            $table->foreignId('uom_id')->nullable();
            $table->decimal('waste_percent', 5, 2)->default(0.00); // e.g. 5.00% waste
            $table->decimal('unit_cost', 15, 4)->default(0);
            $table->boolean('is_optional')->default(false);
            $table->timestamps();
        });

        Schema::create('restaurant_pos_inventory_wastes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('product_id')->constrained('products_products')->restrictOnDelete();
            $table->decimal('quantity', 12, 4);
            $table->string('reason'); // expired, burned, spilled, quality_fail, prep_waste
            $table->decimal('cost_amount', 15, 4)->default(0);
            $table->string('logged_by')->nullable();
            $table->string('approved_by')->nullable();
            $table->string('reference')->nullable()->unique();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
        Schema::create('restaurant_pos_inventory_consumptions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->string('order_number');
            $table->string('reference')->index();
            $table->foreignId('product_id')->nullable()->constrained('products_products')->nullOnDelete();
            $table->foreignId('raw_product_id')->constrained('products_products')->restrictOnDelete();
            $table->decimal('quantity_consumed', 12, 4);
            $table->decimal('unit_cost', 15, 4)->default(0);
            $table->decimal('total_cost', 15, 4)->default(0);
            $table->string('state')->default('consumed'); // consumed, reversed
            $table->timestamps();

            $table->unique(['reference', 'raw_product_id'], 'pos_consume_ref_raw_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_pos_inventory_consumptions');
        Schema::dropIfExists('restaurant_pos_inventory_wastes');
        Schema::dropIfExists('restaurant_pos_recipe_items');
        Schema::dropIfExists('restaurant_pos_recipes');
    }
};
