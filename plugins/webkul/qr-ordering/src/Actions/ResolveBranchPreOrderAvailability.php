<?php

declare(strict_types=1);

namespace Webkul\QrOrdering\Actions;

use App\Models\EdgeDevice;
use Webkul\QrOrdering\Models\Channel;

class ResolveBranchPreOrderAvailability
{
    /**
     * @return array{enabled: bool, message: ?string, branch_online: bool, fulfilment: string, checked_at: string}
     */
    public function execute(Channel $channel): array
    {
        $companyId = (int) $channel->profile()->value('company_id');
        $policy = $this->forCompany($companyId);

        return [
            'enabled'       => $policy['enabled'],
            'message'       => $policy['enabled'] ? null : ($policy['disabled_message'] ?? __('qr-ordering::filament.pre_order.unavailable')),
            'branch_online' => $policy['branch_online'],
            'fulfilment'    => $policy['branch_online'] ? 'live' : 'queued',
            'checked_at'    => now()->toIso8601String(),
        ];
    }

    /** @return array{enabled: bool, disabled_message: ?string, revision: int, branch_online: bool} */
    public function forCompany(int $companyId): array
    {
        $now = now();
        $devices = EdgeDevice::query()
            ->where('company_id', $companyId)
            ->where('status', 'active')
            ->whereNull('revoked_at')
            ->orderByDesc('last_seen_at')
            ->orderByDesc('id')
            ->get(['id', 'metadata', 'last_seen_at', 'expires_at']);
        $device = $devices->filter(fn (EdgeDevice $candidate): bool => isset($candidate->metadata['pre_order_enabled']))
            ->sortByDesc(fn (EdgeDevice $candidate): int => (int) ($candidate->metadata['pre_order_revision'] ?? 0))
            ->first();
        $metadata = $device?->metadata ?? [];
        $heartbeatThreshold = $now->copy()->subMinutes(2);
        $branchOnline = $devices->contains(fn (EdgeDevice $candidate): bool => ($candidate->expires_at === null || $candidate->expires_at->gt($now))
            && ($candidate->last_seen_at?->gte($heartbeatThreshold) ?? false));

        return [
            'enabled'          => ($metadata['pre_order_enabled'] ?? false) === true,
            'disabled_message' => $metadata['pre_order_disabled_message'] ?? null,
            'revision'         => (int) ($metadata['pre_order_revision'] ?? 0),
            'branch_online'    => $branchOnline,
        ];
    }
}
