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
        Schema::table('projects_projects', function (Blueprint $table) {
            $table->string('template_key', 40)->nullable()->index();
            $table->string('cost_center_key', 94)->nullable();
        });
        Schema::table('projects_tasks', function (Blueprint $table) {
            $table->foreignId('prerequisite_task_id')->nullable()->constrained('projects_tasks')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects_tasks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('prerequisite_task_id');
        });
        Schema::table('projects_projects', function (Blueprint $table) {
            $table->dropColumn(['template_key', 'cost_center_key']);
        });
    }
};
