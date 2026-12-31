<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_tags', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('creator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name')->unique()->comment('Name');
            $table->string('color')->nullable()->comment('Color');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_tags');
    }
};
