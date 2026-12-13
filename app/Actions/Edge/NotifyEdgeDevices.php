<?php

declare(strict_types=1);

namespace App\Actions\Edge;

use App\Events\EdgeCommandAvailable;
use App\Models\EdgeDevice;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class NotifyEdgeDevices
{
    public function execute(?int $companyId = null): void
    {
        if (! tenancy()->initialized || ! Schema::hasTable('edge_devices')) {
            return;
        }

        $devices = EdgeDevice::query()
            ->where('status', 'active')
            ->whereNull('revoked_at')
            ->when($companyId !== null, fn ($query) => $query->where('company_id', $companyId))
            ->get();

        foreach ($devices as $device) {
            $messageId = (string) Str::uuid();
            $device->forceFill(['config_refresh_requested_at' => now()])->saveQuietly();
            DB::afterCommit(fn () => EdgeCommandAvailable::dispatch($device->public_id, $messageId));
        }
    }
}
