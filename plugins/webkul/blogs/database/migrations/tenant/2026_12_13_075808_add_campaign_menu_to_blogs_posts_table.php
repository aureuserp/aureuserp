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
        Schema::table('blogs_posts', function (Blueprint $table) {
            $table->unsignedBigInteger('campaign_menu_id')->nullable();
            $table->index(['is_published', 'published_at'], 'blogs_publication_window');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('blogs_posts', function (Blueprint $table) {
            $table->dropIndex('blogs_publication_window');
            $table->dropColumn('campaign_menu_id');
        });
    }
};
