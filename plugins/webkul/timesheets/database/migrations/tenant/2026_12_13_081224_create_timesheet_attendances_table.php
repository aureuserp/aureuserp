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
        Schema::create('timesheet_attendances', function (Blueprint $table): void {
            $table->id();
            $table->uuid('session_id')->unique();
            $table->unsignedBigInteger('device_id');
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('company_id');
            $table->uuid('entry_event')->unique();
            $table->uuid('exit_event')->nullable()->unique();
            $table->dateTime('entered_at');
            $table->dateTime('exited_at')->nullable();
            $table->dateTime('effective_start');
            $table->dateTime('effective_end')->nullable();
            $table->string('timezone', 64);
            $table->date('business_date');
            $table->decimal('hourly_rate', 13, 4)->nullable();
            $table->unsignedBigInteger('currency_id')->nullable();
            $table->json('revisions')->nullable();
            $table->timestamps();
            $table->index(['company_id', 'business_date', 'user_id'], 'attendance_day');
            $table->index(['employee_id', 'effective_start', 'effective_end'], 'attendance_period');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timesheet_attendances');
    }
};
