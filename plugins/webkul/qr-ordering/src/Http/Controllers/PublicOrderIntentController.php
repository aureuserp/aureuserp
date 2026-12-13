<?php

namespace Webkul\QrOrdering\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Webkul\QrOrdering\Actions\QuoteOrderIntent;
use Webkul\QrOrdering\Actions\ResolveBranchPreOrderAvailability;
use Webkul\QrOrdering\Actions\ResolveGuestSession;
use Webkul\QrOrdering\Actions\SubmitOrderIntent;
use Webkul\QrOrdering\Http\Requests\CreateOrderIntentRequest;
use Webkul\QrOrdering\Http\Resources\OrderIntentResource;
use Webkul\QrOrdering\Models\Channel;
use Webkul\QrOrdering\Models\OrderIntent;

class PublicOrderIntentController extends Controller
{
    public function quote(
        CreateOrderIntentRequest $request,
        Channel $channel,
        ResolveGuestSession $resolveGuestSession,
        ResolveBranchPreOrderAvailability $availability,
        QuoteOrderIntent $quoteOrderIntent,
    ): JsonResponse {
        abort_unless($channel->is_active && $channel->mode === 'browse_and_order', 404);
        $resolveGuestSession->execute($request, $channel);
        $policy = $availability->execute($channel);
        abort_unless($policy['enabled'], 422, $policy['message']);
        $attributes = $request->validated();
        $quote = $quoteOrderIntent->execute($channel, $attributes);

        return response()->json(['data' => [
            'subtotal'          => $quote['subtotal'],
            'tax'               => $quote['tax'],
            'delivery_fee'      => $quote['delivery_fee'],
            'total'             => $quote['total'],
            'currency'          => $quote['currency'],
            'quote_fingerprint' => $quoteOrderIntent->fingerprint($quote, $attributes['scheduled_at'] ?? null),
        ]])->header('Cache-Control', 'no-store');
    }

    public function store(
        CreateOrderIntentRequest $request,
        Channel $channel,
        ResolveGuestSession $resolveGuestSession,
        SubmitOrderIntent $submitOrderIntent,
    ): OrderIntentResource {
        abort_unless($channel->is_active && $channel->mode === 'browse_and_order', 404);
        $session = $resolveGuestSession->execute($request, $channel);

        return new OrderIntentResource($submitOrderIntent->execute($channel, $session, $request->validated()));
    }

    public function show(Request $request, Channel $channel, OrderIntent $orderIntent, ResolveGuestSession $resolveGuestSession): OrderIntentResource
    {
        abort_unless((int) $orderIntent->channel_id === (int) $channel->getKey(), 404);
        $session = $resolveGuestSession->execute($request, $channel);

        if ($orderIntent->guest_session_id !== null) {
            abort_unless((int) $orderIntent->guest_session_id === (int) $session?->getKey(), 404);
        }

        return new OrderIntentResource($orderIntent);
    }
}
