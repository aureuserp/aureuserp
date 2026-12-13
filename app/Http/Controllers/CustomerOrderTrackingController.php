<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Webkul\RestaurantPos\Models\OrderTracking;

class CustomerOrderTrackingController extends Controller
{
    public function show(string $token): Response
    {
        return response()->view('tenant.order-tracking', ['tracking' => $this->resolve($token), 'token' => $token])
            ->header('Cache-Control', 'no-store, private')
            ->header('Referrer-Policy', 'no-referrer');
    }

    public function status(string $token): JsonResponse
    {
        $tracking = $this->resolve($token);

        return response()->json([
            'order_number'  => $tracking->order_number,
            'order_type'    => $tracking->order_type_code,
            'status'        => $tracking->status,
            'version'       => (int) $tracking->version,
            'alert_version' => $this->alertVersion($tracking),
            'updated_at'    => $tracking->source_updated_at?->toIso8601String(),
            'history'       => $tracking->events->map(fn ($event): array => [
                'status'      => $event->status,
                'occurred_at' => $event->occurred_at?->toIso8601String(),
            ]),
        ])->header('Cache-Control', 'no-store, private');
    }

    private function alertVersion(OrderTracking $tracking): int
    {
        return (int) ($tracking->events->last(fn ($event): bool => in_array($event->status, [
            'ready_for_pickup', 'dispatched',
        ], true))?->version ?? 0);
    }

    private function resolve(string $token): OrderTracking
    {
        abort_unless(preg_match('/^[A-Za-z0-9_-]{32,128}$/', $token) === 1, 404);

        return OrderTracking::query()
            ->with('events')
            ->where('token_hash', hash('sha256', $token))
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->firstOrFail();
    }
}
