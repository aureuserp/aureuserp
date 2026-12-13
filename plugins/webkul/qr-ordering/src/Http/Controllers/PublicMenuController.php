<?php

namespace Webkul\QrOrdering\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Webkul\Delivery\Models\Zone;
use Webkul\PluginManager\Models\Plugin;
use Webkul\QrOrdering\Actions\ResolveBranchPreOrderAvailability;
use Webkul\QrOrdering\Actions\ResolveGuestSession;
use Webkul\QrOrdering\Models\Channel;
use Webkul\RestaurantPos\Actions\ScheduleOrder;

class PublicMenuController extends Controller
{
    public function __invoke(
        Request $request,
        Channel $channel,
        ResolveGuestSession $resolveGuestSession,
        ResolveBranchPreOrderAvailability $resolveBranchPreOrderAvailability,
        ScheduleOrder $scheduleOrder,
    ): JsonResponse {
        abort_unless($channel->is_active, 404);
        $session = $resolveGuestSession->execute($request, $channel);
        $publication = $channel->profile->publications()->latest('version')->firstOrFail();
        $payload = $publication->payload;
        $payload['menus'] = collect($payload['menus'] ?? [])
            ->filter(fn (array $menu): bool => in_array('qr', $menu['channels'] ?? [], true))
            ->values()
            ->all();
        $preOrder = $resolveBranchPreOrderAvailability->execute($channel);
        $preOrder['pickup_slots'] = $preOrder['enabled'] && $channel->mode === 'browse_and_order'
            && in_array('takeaway', $payload['profile']['enabled_order_types'] ?? [], true)
            ? $scheduleOrder->availableSlots($channel->profile)
            : [];
        $preOrder['delivery_zones'] = $preOrder['enabled'] && $channel->mode === 'browse_and_order'
            && in_array('delivery', $payload['profile']['enabled_order_types'] ?? [], true)
            && Schema::hasTable('delivery_zones') && in_array('delivery', Plugin::enabledNames(), true)
            ? Zone::query()->where('company_id', $channel->profile->company_id)->where('is_active', true)
                ->orderBy('name')->get(['id', 'name', 'delivery_fee', 'minimum_order'])
            : [];

        return response()->json([
            'data' => [
                'channel' => [
                    'slug'      => $channel->slug,
                    'name'      => $channel->name,
                    'mode'      => $channel->mode,
                    'settings'  => $channel->settings ?? [],
                    'pre_order' => $preOrder,
                ],
                'session' => $session ? [
                    'id'              => $session->public_id,
                    'table_reference' => $session->table_reference,
                    'expires_at'      => $session->expires_at->toIso8601String(),
                ] : null,
                'catalog' => [
                    'version'      => $publication->version,
                    'checksum'     => $publication->checksum,
                    'payload'      => $payload,
                    'published_at' => $publication->published_at?->toIso8601String(),
                ],
            ],
        ]);
    }
}
