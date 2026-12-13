<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_instances', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('name')->index();
            $table->string('number');
            $table->string('instance_id')->nullable();
            $table->string('profile_picture_url')->nullable();
            $table->string('status')->nullable()->index();
            $table->boolean('reject_call')->default(false);
            $table->string('msg_call')->nullable();
            $table->boolean('groups_ignore')->default(false);
            $table->boolean('always_online')->default(false);
            $table->boolean('read_messages')->default(false);
            $table->boolean('read_status')->default(false);
            $table->boolean('sync_full_history')->default(false);
            $table->string('count')->nullable();
            $table->string('pairing_code')->nullable();
            $table->longText('qr_code')->nullable();
            $table->timestamp('qr_code_updated_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('whatsapp_messages', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('instance_id')->constrained('whatsapp_instances')->cascadeOnDelete();
            $table->string('message_id')->index();
            $table->string('remote_jid');
            $table->string('phone');
            $table->string('direction');
            $table->string('type')->default('text');
            $table->text('content')->nullable();
            $table->json('media')->nullable();
            $table->string('status')->default('pending')->index();
            $table->json('raw_payload')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['instance_id', 'phone']);
            $table->index(['instance_id', 'created_at']);
            $table->index('direction');
        });

        Schema::create('whatsapp_webhooks', function (Blueprint $table): void {
            $table->id();
            $table->foreignUuid('instance_id')->nullable()->constrained('whatsapp_instances')->nullOnDelete();
            $table->string('event');
            $table->json('payload');
            $table->boolean('processed')->default(false);
            $table->text('error')->nullable();
            $table->integer('processing_time_ms')->nullable();
            $table->timestamps();
            $table->index(['event', 'processed']);
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_webhooks');
        Schema::dropIfExists('whatsapp_messages');
        Schema::dropIfExists('whatsapp_instances');
    }
};
