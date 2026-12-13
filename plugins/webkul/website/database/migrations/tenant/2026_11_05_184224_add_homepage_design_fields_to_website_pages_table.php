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
        Schema::table('website_pages', function (Blueprint $table): void {
            $table->string('hero_image')->nullable()->after('content');
            $table->string('story_image')->nullable()->after('hero_image');
            $table->json('settings')->nullable()->after('story_image');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('website_pages', function (Blueprint $table): void {
            $table->dropColumn(['hero_image', 'story_image', 'settings']);
        });
    }
};
