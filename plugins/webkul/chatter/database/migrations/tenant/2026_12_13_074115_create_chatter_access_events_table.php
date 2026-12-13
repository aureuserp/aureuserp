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
        Schema::create('chatter_access_events', function (Blueprint $table) {
            $table->id();
            $table->morphs('document');
            $table->unsignedBigInteger('company_id')->nullable();
            $table->unsignedBigInteger('actor_id')->nullable();
            $table->unsignedBigInteger('attachment_id')->nullable();
            $table->unsignedBigInteger('message_id')->nullable();
            $table->string('event', 32);
            $table->timestamp('occurred_at');
            $table->index(['company_id', 'occurred_at']);
            $table->index(['document_type', 'document_id', 'id'], 'chatter_document_history');
        });

        Schema::table('chatter_messages', function (Blueprint $table) {
            $table->timestamp('escalated_at')->nullable();
            $table->index(['type', 'escalated_at', 'date_deadline'], 'chatter_due_activities');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('chatter_messages', function (Blueprint $table) {
            $table->dropIndex('chatter_due_activities');
            $table->dropColumn('escalated_at');
        });

        Schema::dropIfExists('chatter_access_events');
    }
};
