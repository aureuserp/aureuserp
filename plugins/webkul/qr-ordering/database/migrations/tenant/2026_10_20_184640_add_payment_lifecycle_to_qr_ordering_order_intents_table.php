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
        Schema::table('qr_ordering_order_intents', function (Blueprint $table) {
            $table->string('source_channel')->default('online_qr')->after('status');
            $table->string('payment_status')->default('unpaid')->after('source_channel');
            $table->string('payment_method')->nullable()->after('payment_status');
            $table->string('payment_reference')->nullable()->unique()->after('payment_method');
            $table->timestamp('paid_at')->nullable()->after('payment_reference');
            $table->index(['payment_status', 'status', 'submitted_at'], 'qr_intents_payment_dispatch_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('qr_ordering_order_intents', function (Blueprint $table) {
            $table->dropIndex('qr_intents_payment_dispatch_idx');
            $table->dropColumn(['source_channel', 'payment_status', 'payment_method', 'payment_reference', 'paid_at']);
        });
    }
};
