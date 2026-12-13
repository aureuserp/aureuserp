<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('restaurant_pos_scheduled_orders')) {
            Schema::create('restaurant_pos_scheduled_orders', function (Blueprint $table): void {
                $table->id();
                $table->uuid('public_id')->unique();
                $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
                $table->foreignId('profile_id')->nullable()->constrained('restaurant_pos_profiles')->nullOnDelete();
                $table->foreignId('order_type_id')->constrained('restaurant_pos_order_types')->restrictOnDelete();
                $table->string('source_channel')->default('call_center');
                $table->string('customer_name');
                $table->string('customer_phone')->nullable();
                $table->unsignedBigInteger('table_id')->nullable();
                $table->string('table_name')->nullable();
                $table->unsignedSmallInteger('covers_count')->nullable();
                $table->timestamp('scheduled_at');
                $table->timestamp('release_at');
                $table->string('status')->default('scheduled');
                $table->json('payload');
                $table->decimal('total', 15, 4)->default(0);
                $table->unsignedBigInteger('version')->default(1);
                $table->uuid('edge_order_id')->nullable()->index();
                $table->text('rejection_reason')->nullable();
                $table->timestamp('released_at')->nullable();
                $table->timestamp('acknowledged_at')->nullable();
                $table->timestamp('cancelled_at')->nullable();
                $table->timestamps();
                $table->index(['company_id', 'status', 'release_at'], 'pos_scheduled_due_idx');
                $table->index(['company_id', 'scheduled_at'], 'pos_scheduled_calendar_idx');
            });
        }

        if (! Schema::hasTable('restaurant_pos_scheduled_order_reminders')) {
            Schema::create('restaurant_pos_scheduled_order_reminders', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('scheduled_order_id');
                $table->string('channel')->default('in_app');
                $table->timestamp('remind_at');
                $table->string('status')->default('pending');
                $table->unsignedSmallInteger('attempts')->default(0);
                $table->timestamp('claimed_at')->nullable();
                $table->timestamp('sent_at')->nullable();
                $table->string('provider_message_id')->nullable();
                $table->text('last_error')->nullable();
                $table->timestamps();
            });
        }

        $reminders = 'restaurant_pos_scheduled_order_reminders';

        if (! Schema::hasIndex($reminders, ['provider_message_id'])) {
            Schema::table($reminders, function (Blueprint $table): void {
                $table->index('provider_message_id', 'pos_reminders_provider_msg_idx');
            });
        }

        if (! Schema::hasIndex($reminders, ['scheduled_order_id', 'channel', 'remind_at'], 'unique')) {
            Schema::table($reminders, function (Blueprint $table): void {
                $table->unique(['scheduled_order_id', 'channel', 'remind_at'], 'pos_scheduled_reminder_unique');
            });
        }

        if (! Schema::hasIndex($reminders, ['status', 'remind_at'])) {
            Schema::table($reminders, function (Blueprint $table): void {
                $table->index(['status', 'remind_at'], 'pos_scheduled_reminder_due_idx');
            });
        }

        if (! collect(Schema::getForeignKeys($reminders))->contains(
            fn (array $key): bool => $key['columns'] === ['scheduled_order_id']
                && $key['foreign_table'] === 'restaurant_pos_scheduled_orders',
        )) {
            Schema::table($reminders, function (Blueprint $table): void {
                $table->foreign('scheduled_order_id', 'pos_sched_reminder_order_fk')->references('id')->on('restaurant_pos_scheduled_orders')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_pos_scheduled_order_reminders');
        Schema::dropIfExists('restaurant_pos_scheduled_orders');
    }
};
