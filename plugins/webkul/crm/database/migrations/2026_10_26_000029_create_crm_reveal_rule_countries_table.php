<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('crm_reveal_rule_countries', function (Blueprint $table): void {
            $table->foreignId('rule_id')->constrained('crm_reveal_rules')->cascadeOnDelete();
            $table->foreignId('country_id')->constrained('countries')->cascadeOnDelete();

            $table->primary(['rule_id', 'country_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('crm_reveal_rule_countries');
    }
};
