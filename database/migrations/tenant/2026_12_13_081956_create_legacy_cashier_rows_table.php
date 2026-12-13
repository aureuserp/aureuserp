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
        Schema::create('legacy_cashier_rows', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('company_id');
            $table->string('source',64);
            $table->string('entity',48);
            $table->string('reference',80);
            $table->string('kind',24);
            $table->char('digest',64);
            $table->longText('payload');
            $table->string('status',24);
            $table->string('reason')->nullable();
            $table->unsignedBigInteger('target_id')->nullable();
            $table->timestamps();
            $table->unique(['company_id','source','entity','reference'],'legacy_cashier_identity');
            $table->index(['company_id','status','kind'],'legacy_cashier_queue');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legacy_cashier_rows');
    }
};
