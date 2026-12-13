<?php

namespace App\Actions\Edge;

use App\Models\EdgeDevice;
use Illuminate\Support\Facades\Schema;
use Webkul\Maintenance\Enums\MaintenanceRequestType;
use Webkul\Maintenance\Models\Equipment;
use Webkul\Maintenance\Models\MaintenanceRequest;
use Webkul\Maintenance\Models\Stage;
use Webkul\PluginManager\Models\Plugin;

class RecordPrinterFailure
{
    public function execute(EdgeDevice $device, array $payload): void
    {
        $station = $payload['station'] ?? null;
        if (! is_string($station) || ! preg_match('/^[A-Z0-9_-]{1,64}$/D', $station)
            || ! is_int($payload['attempts'] ?? null) || $payload['attempts'] < 5
            || $device->company_id === null || ! Schema::hasTable('maintenance_requests')
            || ! Schema::hasTable('maintenance_equipments') || ! Schema::hasTable('maintenance_stages')
            || ! Schema::hasTable('maintenance_teams') || ! Schema::hasTable('plugin_dependencies')
            || ! in_array('maintenance', Plugin::enabledNames(), true)) {
            return;
        }

        $current = EdgeDevice::query()->lockForUpdate()->findOrFail($device->getKey());
        if (! $current->isUsable() || $current->company_id === null) {
            return;
        }
        $metadata = $current->metadata ?? [];
        $equipmentId = $metadata['maintenance_printer_equipment_ids'][$station] ?? null;
        if ($equipmentId === null) {
            return;
        }

        $equipment = Equipment::query()->where('company_id', $current->company_id)->whereNull('scraped_at')
            ->whereHas('team', fn ($teams) => $teams->where('company_id', $current->company_id)->whereNull('deleted_at'))
            ->find($equipmentId);
        $stageId = Stage::query()->where('done', false)->orderBy('sort')->orderBy('id')->value('id');
        if ($equipment === null || $stageId === null) {
            return;
        }

        $requestId = $metadata['maintenance_printer_request_ids'][$station] ?? null;
        if ($requestId !== null && MaintenanceRequest::query()->whereKey($requestId)->where('equipment_id', $equipment->id)
            ->where('company_id', $current->company_id)->whereNull('closed_at')
            ->whereHas('stage', fn ($stages) => $stages->where('done', false))->exists()) {
            return;
        }

        $technicianId = $equipment->technician()->where('is_active', true)
            ->where(fn ($users) => $users->where('default_company_id', $current->company_id)
                ->orWhereHas('allowedCompanies', fn ($companies) => $companies->whereKey($current->company_id)))
            ->value('id');
        $request = $equipment->requests()->create([
            'name'                 => __('maintenance::edge-incidents.printer_failure', ['station' => $station, 'device' => $current->name]),
            'description'          => __('maintenance::edge-incidents.printer_attempts', ['attempts' => $payload['attempts']]),
            'maintenance_type'     => MaintenanceRequestType::CORRECTIVE,
            'company_id'           => $current->company_id,
            'category_id'          => $equipment->category_id,
            'maintenance_team_id'  => $equipment->maintenance_team_id,
            'stage_id'             => $stageId,
            'user_id'              => $technicianId,
            'requested_at'         => now(),
        ]);

        $metadata['maintenance_printer_request_ids'][$station] = $request->getKey();
        $current->update(['metadata' => $metadata]);
    }
}
