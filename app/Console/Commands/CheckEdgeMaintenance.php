<?php

namespace App\Console\Commands;

use App\Models\EdgeDevice;
use App\Models\Tenant;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;
use Webkul\Maintenance\Enums\MaintenanceRequestType;
use Webkul\Maintenance\Models\Equipment;
use Webkul\Maintenance\Models\MaintenanceRequest;
use Webkul\Maintenance\Models\Stage;
use Webkul\Maintenance\Models\Team;
use Webkul\PluginManager\Models\Plugin;
use Webkul\RestaurantPos\Models\Terminal;

#[Signature('edge:check-maintenance')]
#[Description('Record maintenance incidents for linked branch devices that stopped reporting')]
class CheckEdgeMaintenance extends Command
{
    public function handle(): int
    {
        $failures = 0;
        Tenant::query()->eachById(function (Tenant $tenant) use (&$failures): void {
            if (! $tenant->isReadyForRequests()) {
                return;
            }

            try {
                $tenant->run(fn () => $this->checkBranchDevices());
            } catch (Throwable $exception) {
                $failures++;
                report($exception);
            }
        });

        return $failures === 0 ? self::SUCCESS : self::FAILURE;
    }

    private function checkBranchDevices(): void
    {
        if (! Schema::hasTable('edge_devices') || ! Schema::hasTable('maintenance_requests')
            || ! Schema::hasTable('maintenance_equipments') || ! Schema::hasTable('maintenance_teams')
            || ! Schema::hasTable('maintenance_stages') || ! Schema::hasTable('plugin_dependencies')
            || ! in_array('maintenance', Plugin::enabledNames(), true)) {
            return;
        }

        EdgeDevice::query()->where('status', 'active')->whereNotNull('last_seen_at')
            ->whereNotNull('metadata->maintenance_equipment_id')
            ->where('last_seen_at', '<=', now()->subMinutes(5))
            ->eachById(fn (EdgeDevice $device) => $this->recordIncident((int) $device->getKey()));
    }

    private function recordIncident(int $deviceId): void
    {
        DB::transaction(function () use ($deviceId): void {
            $device = EdgeDevice::query()->lockForUpdate()->find($deviceId);
            if (! $device?->isUsable() || $device->company_id === null
                || $device->last_seen_at === null || $device->last_seen_at->gt(now()->subMinutes(5))) {
                return;
            }

            $metadata = $device->metadata ?? [];
            $equipmentId = $metadata['maintenance_equipment_id'] ?? null;
            $outageKey = $device->last_seen_at->toIso8601String();
            $tracksPeriods = Schema::hasTable('maintenance_edge_outages');
            if ($equipmentId === null) {
                return;
            }
            if (($metadata['maintenance_outage_key'] ?? null) === $outageKey) {
                if ($tracksPeriods && ! empty($metadata['maintenance_request_id'])
                    && MaintenanceRequest::query()->whereKey($metadata['maintenance_request_id'])
                        ->where('company_id', $device->company_id)->where('equipment_id', $equipmentId)->exists()) {
                    $this->recordPeriod($device, (int) $metadata['maintenance_request_id']);
                }

                return;
            }

            $equipment = Equipment::query()->where('company_id', $device->company_id)
                ->whereNull('scraped_at')->find($equipmentId);
            $teamId = $equipment ? Team::query()->where('company_id', $device->company_id)
                ->whereKey($equipment->maintenance_team_id)->value('id') : null;
            $stageId = Stage::query()->where('done', false)->orderBy('sort')->orderBy('id')->value('id');
            if (! $equipment || ! $teamId || ! $stageId) {
                return;
            }

            $activeRequest = MaintenanceRequest::query()
                ->whereKey($metadata['maintenance_request_id'] ?? null)->where('equipment_id', $equipment->id)
                ->where('company_id', $device->company_id)->whereNull('closed_at')
                ->whereHas('stage', fn ($query) => $query->where('done', false))->first();
            if ($activeRequest === null) {
                $technicianId = $equipment->technician()->where('is_active', true)
                    ->where(fn ($query) => $query->where('default_company_id', $device->company_id)
                        ->orWhereHas('allowedCompanies', fn ($companies) => $companies->whereKey($device->company_id)))
                    ->value('id');
                $activeRequest = $equipment->requests()->create([
                    'name'                 => __('maintenance::edge-incidents.outage', ['device' => $device->name]),
                    'description'          => __('maintenance::edge-incidents.last_seen', ['time' => $outageKey]),
                    'maintenance_type'     => MaintenanceRequestType::CORRECTIVE,
                    'company_id'           => $device->company_id,
                    'category_id'          => $equipment->category_id,
                    'maintenance_team_id'  => $teamId,
                    'stage_id'             => $stageId,
                    'user_id'              => $technicianId,
                    'requested_at'         => now(),
                ]);
            }

            $metadata['maintenance_outage_key'] = $outageKey;
            $metadata['maintenance_request_id'] = $activeRequest->id;
            unset($metadata['maintenance_recovery_recorded_at']);
            if ($tracksPeriods) {
                $this->recordPeriod($device, (int) $activeRequest->getKey());
            }
            $device->update(['metadata' => $metadata]);
        }, 3);
    }

    private function recordPeriod(EdgeDevice $device, int $requestId): void
    {
        $context = [];
        if (Schema::hasColumn('maintenance_edge_outages', 'terminal_name')) {
            $terminalId = $device->metadata['maintenance_terminal_id'] ?? null;
            $context = [
                'device_name'   => $device->name,
                'terminal_name' => $terminalId !== null && Schema::hasTable('restaurant_pos_terminals')
                    ? Terminal::query()->where('company_id', $device->company_id)
                        ->where('edge_device_id', $device->getKey())->where('is_active', true)->whereKey($terminalId)->value('name')
                    : null,
            ];
        }

        DB::table('maintenance_edge_outages')->insertOrIgnore($context + [
            'edge_device_id'          => $device->getKey(),
            'maintenance_request_id'  => $requestId,
            'last_seen_at'            => $device->last_seen_at,
            'detected_at'             => now(),
        ]);
    }
}
