<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('delivery_runs', function (Blueprint $table): void {
            $table->id();
            $table->uuid('edge_run_id')->nullable()->unique();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->foreignId('driver_id')->constrained('delivery_drivers')->restrictOnDelete();
            $table->string('status')->default('preparing');
            $table->timestamp('departed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['company_id', 'status', 'departed_at'], 'delivery_runs_company_status_date_idx');
        });

        Schema::table('delivery_task_projections', function (Blueprint $table): void {
            $table->foreignId('run_id')->nullable()->after('zone_id')->constrained('delivery_runs')->nullOnDelete();
        });

        DB::table('delivery_task_projections')
            ->whereNotNull('company_id')
            ->whereNotNull('driver_id')
            ->whereIn('status', ['assigned', 'accepted', 'picked_up', 'out_for_delivery'])
            ->select(['company_id', 'driver_id'])
            ->distinct()
            ->get()
            ->each(function (object $group): void {
                $departedAt = DB::table('delivery_task_projections')
                    ->where('company_id', $group->company_id)
                    ->where('driver_id', $group->driver_id)
                    ->whereIn('status', ['picked_up', 'out_for_delivery'])
                    ->min('dispatched_at');

                $runId = DB::table('delivery_runs')->insertGetId([
                    'company_id'  => $group->company_id,
                    'driver_id'   => $group->driver_id,
                    'status'      => $departedAt === null ? 'preparing' : 'dispatched',
                    'departed_at' => $departedAt,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ]);

                DB::table('delivery_task_projections')
                    ->where('company_id', $group->company_id)
                    ->where('driver_id', $group->driver_id)
                    ->whereIn('status', ['assigned', 'accepted', 'picked_up', 'out_for_delivery'])
                    ->update(['run_id' => $runId]);
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('delivery_task_projections', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('run_id');
        });

        Schema::dropIfExists('delivery_runs');
    }
};
