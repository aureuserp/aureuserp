<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('restaurant_pos_terminals', function (Blueprint $table): void {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->foreignId('profile_id')->nullable()->constrained('restaurant_pos_profiles')->nullOnDelete();
            $table->foreignId('edge_device_id')->nullable()->constrained('edge_devices')->nullOnDelete();
            $table->string('code', 50);
            $table->string('name');
            $table->json('order_type_codes');
            $table->json('source_channels');
            $table->boolean('requires_user_assignment')->default(false);
            $table->boolean('is_active')->default(true);
            $table->json('settings')->nullable();
            $table->timestamps();

            $table->unique(['company_id', 'code']);
            $table->index(['company_id', 'is_active']);
        });

        Schema::create('restaurant_pos_terminal_user_assignments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('terminal_id')->constrained('restaurant_pos_terminals')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->json('order_type_codes')->nullable();
            $table->json('source_channels')->nullable();
            $table->boolean('can_view_all')->default(false);
            $table->timestamps();

            $table->unique(['terminal_id', 'user_id'], 'pos_term_user_unique');
            $table->index(['user_id', 'terminal_id'], 'pos_user_term_index');
        });

        Schema::table('restaurant_pos_order_type_assignments', function (Blueprint $table): void {
            $table->dropUnique(['order_number']);
            $table->foreignId('company_id')->nullable()->after('id')->constrained('companies')->nullOnDelete();
            $table->foreignId('terminal_id')->nullable()->after('order_type_id')->constrained('restaurant_pos_terminals')->nullOnDelete();
            $table->foreignId('edge_device_id')->nullable()->after('terminal_id')->constrained('edge_devices')->nullOnDelete();
            $table->foreignId('created_by_user_id')->nullable()->after('edge_device_id')->constrained('users')->nullOnDelete();
            $table->string('source_channel', 32)->default('pos')->after('created_by_user_id');
            $table->string('terminal_code')->nullable()->after('source_channel');
            $table->string('terminal_name')->nullable()->after('terminal_code');
            $table->string('created_by_user_name')->nullable()->after('terminal_name');
            $table->timestamp('source_created_at')->nullable()->after('created_by_user_name');

            $table->unique('order_uuid');
            $table->unique(['company_id', 'order_number'], 'pos_order_company_num_unique');
            $table->index(['company_id', 'terminal_id', 'created_at'], 'restaurant_pos_order_terminal_report');
            $table->index(['company_id', 'source_channel', 'created_at'], 'restaurant_pos_order_channel_report');
            $table->index(['company_id', 'created_by_user_id', 'created_at'], 'restaurant_pos_order_user_report');
        });
    }

    public function down(): void
    {
        Schema::table('restaurant_pos_order_type_assignments', function (Blueprint $table): void {
            $table->dropIndex('restaurant_pos_order_terminal_report');
            $table->dropIndex('restaurant_pos_order_channel_report');
            $table->dropIndex('restaurant_pos_order_user_report');
            $table->dropUnique(['order_uuid']);
            $table->dropUnique('pos_order_company_num_unique');
            $table->dropConstrainedForeignId('company_id');
            $table->dropConstrainedForeignId('terminal_id');
            $table->dropConstrainedForeignId('edge_device_id');
            $table->dropConstrainedForeignId('created_by_user_id');
            $table->dropColumn([
                'source_channel',
                'terminal_code',
                'terminal_name',
                'created_by_user_name',
                'source_created_at',
            ]);
            $table->unique('order_number');
        });

        Schema::dropIfExists('restaurant_pos_terminal_user_assignments');
        Schema::dropIfExists('restaurant_pos_terminals');
    }
};
