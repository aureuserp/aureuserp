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
        Schema::table('restaurant_pos_order_types', function (Blueprint $table): void {
            $table->boolean('customer_tracking_enabled')->default(false)->after('is_active');
            $table->boolean('customer_whatsapp_enabled')->default(false)->after('customer_tracking_enabled');
            $table->json('customer_notification_statuses')->nullable()->after('customer_whatsapp_enabled');
        });

        Schema::create('restaurant_pos_order_trackings', function (Blueprint $table): void {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->foreignId('order_type_id')->nullable()->constrained('restaurant_pos_order_types')->nullOnDelete();
            $table->uuid('order_uuid')->unique();
            $table->string('order_number', 64);
            $table->string('order_type_code', 32);
            $table->string('status', 32);
            $table->unsignedBigInteger('version')->default(1);
            $table->char('token_hash', 64)->unique();
            $table->string('customer_name')->nullable();
            $table->string('customer_phone', 32)->nullable();
            $table->timestamp('source_created_at');
            $table->timestamp('source_updated_at');
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('last_notified_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'status', 'source_updated_at'], 'pos_tracking_company_status_idx');
            $table->index(['order_number', 'source_created_at'], 'pos_tracking_order_number_idx');
        });

        Schema::create('restaurant_pos_order_tracking_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tracking_id')->constrained('restaurant_pos_order_trackings')->cascadeOnDelete();
            $table->uuid('event_id')->unique();
            $table->string('status', 32);
            $table->unsignedBigInteger('version');
            $table->timestamp('occurred_at');
            $table->json('metadata')->nullable();
            $table->timestamp('notified_at')->nullable();
            $table->string('provider_message_id')->nullable();
            $table->text('notification_error')->nullable();
            $table->timestamps();

            $table->unique(['tracking_id', 'version'], 'pos_tracking_event_version_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurant_pos_order_tracking_events');
        Schema::dropIfExists('restaurant_pos_order_trackings');

        Schema::table('restaurant_pos_order_types', function (Blueprint $table): void {
            $table->dropColumn([
                'customer_tracking_enabled',
                'customer_whatsapp_enabled',
                'customer_notification_statuses',
            ]);
        });
    }
};
