<?php

namespace Webkul\QrOrdering\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\EdgeDevice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Webkul\QrOrdering\Actions\AcknowledgeOrderIntent;
use Webkul\QrOrdering\Http\Requests\AcknowledgeOrderIntentRequest;
use Webkul\QrOrdering\Http\Resources\OrderIntentResource;
use Webkul\QrOrdering\Models\OrderIntent;

class EdgeOrderIntentController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $device = $request->user();
        abort_unless($device instanceof EdgeDevice && $device->company_id !== null, 403);

        return OrderIntentResource::collection(
            OrderIntent::query()->where('status', 'pending_edge')
                ->whereHas('channel.profile', fn ($query) => $query->where('company_id', $device->company_id))
                ->orderBy('submitted_at')->paginate()
        );
    }

    public function update(
        AcknowledgeOrderIntentRequest $request,
        OrderIntent $orderIntent,
        AcknowledgeOrderIntent $acknowledgeOrderIntent,
    ): JsonResponse {
        $device = $request->user();
        abort_unless($device instanceof EdgeDevice && $device->company_id !== null, 403);
        abort_unless($orderIntent->channel()->whereHas('profile', fn ($query) => $query->where('company_id', $device->company_id))->exists(), 404);

        $result = $acknowledgeOrderIntent->execute($orderIntent, $request->validated());

        return response()->json([
            'data' => [
                'applied'      => $result['applied'],
                'order_intent' => (new OrderIntentResource($result['order_intent']))->resolve($request),
            ],
        ]);
    }
}
