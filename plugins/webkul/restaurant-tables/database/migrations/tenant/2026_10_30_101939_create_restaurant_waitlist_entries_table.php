<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('restaurant_waitlist_entries')) {
            Schema::table('restaurant_waitlist_entries', function (Blueprint $table): void {
                $table->uuid('public_id')->unique()->after('id');
                $table->foreignId('company_id')->after('public_id')->constrained('companies')->cascadeOnDelete();
                $table->foreignId('table_id')->nullable()->after('company_id')->constrained('restaurant_tables')->nullOnDelete();
                $table->string('guest_name')->after('table_id');
                $table->string('guest_phone', 50)->nullable()->after('guest_name');
                $table->unsignedSmallInteger('party_size')->after('guest_phone');
                $table->timestamp('requested_at')->after('party_size');
                $table->unsignedSmallInteger('estimated_wait_minutes')->nullable()->after('requested_at');
                $table->string('status')->default('waiting')->after('estimated_wait_minutes');
                $table->text('notes')->nullable()->after('status');
                $table->unsignedBigInteger('version')->default(1)->after('notes');
                $table->timestamp('notified_at')->nullable()->after('version');
                $table->timestamp('seated_at')->nullable()->after('notified_at');
                $table->timestamp('cancelled_at')->nullable()->after('seated_at');
                $table->index(['company_id', 'status', 'requested_at'], 'waitlist_company_status_requested_index');
                $table->index(['table_id', 'status'], 'waitlist_table_status_index');
            });

            return;
        }

        Schema::create('restaurant_waitlist_entries', function (Blueprint $table): void {
            $table->id();
            $table->uuid('public_id')->unique();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('table_id')->nullable()->constrained('restaurant_tables')->nullOnDelete();
            $table->string('guest_name');
            $table->string('guest_phone', 50)->nullable();
            $table->unsignedSmallInteger('party_size');
            $table->timestamp('requested_at');
            $table->unsignedSmallInteger('estimated_wait_minutes')->nullable();
            $table->string('status')->default('waiting');
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('version')->default(1);
            $table->timestamp('notified_at')->nullable();
            $table->timestamp('seated_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'status', 'requested_at'], 'waitlist_company_status_requested_index');
            $table->index(['table_id', 'status'], 'waitlist_table_status_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('restaurant_waitlist_entries');
    }
};
