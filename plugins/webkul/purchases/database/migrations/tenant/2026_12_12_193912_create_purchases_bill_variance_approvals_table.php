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
        Schema::create('purchases_bill_variance_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('move_id')->constrained('accounts_account_moves')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reviewer_name');
            $table->char('fingerprint', 64);
            $table->text('reason');
            $table->json('snapshot');
            $table->timestamp('approved_at');
            $table->index(['move_id', 'fingerprint'], 'purchases_bill_variance_fingerprint_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases_bill_variance_approvals');
    }
};
