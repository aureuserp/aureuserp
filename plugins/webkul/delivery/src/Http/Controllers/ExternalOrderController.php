<?php

namespace Webkul\Delivery\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\EdgeDevice;
use App\Models\SyncOutboxMessage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;
use Webkul\Delivery\Actions\IngestExternalOrder;
use Webkul\Delivery\Http\Requests\AcknowledgeExternalOrderRequest;
use Webkul\Delivery\Http\Requests\IngestExternalOrderRequest;
use Webkul\Delivery\Http\Resources\ExternalOrderResource;
use Webkul\Delivery\Models\Channel;
use Webkul\Delivery\Models\ExternalOrder;

class ExternalOrderController extends Controller
{
    public function ingest(IngestExternalOrderRequest $request, Channel $channel, IngestExternalOrder $ingestExternalOrder): ExternalOrderResource
    {
        $device = $request->user();
        abort_unless($channel->is_active && $device instanceof EdgeDevice
            && (int) $device->company_id === (int) $channel->company_id, 404);

        return new ExternalOrderResource($ingestExternalOrder->execute($channel, $request->validated()));
    }

    public function pending(Request $request): AnonymousResourceCollection
    {
        $device = $request->user();
        abort_unless($device instanceof EdgeDevice && $device->company_id !== null, 403);

        return ExternalOrderResource::collection(ExternalOrder::query()
            ->where('status', 'pending_review')
            ->whereHas('channel', fn (Builder $query) => $query->where('company_id', $device->company_id))
            ->whereNotExists($this->routedOrder())
            ->orderBy('received_at')->paginate());
    }

    public function acknowledge(AcknowledgeExternalOrderRequest $request, ExternalOrder $externalOrder): ExternalOrderResource
    {
        $device = $request->user();
        abort_unless($device instanceof EdgeDevice && $device->company_id !== null, 403);

        return DB::transaction(function () use ($request, $externalOrder, $device): ExternalOrderResource {
            $order = ExternalOrder::query()->whereKey($externalOrder->getKey())
                ->whereHas('channel', fn (Builder $query) => $query->where('company_id', $device->company_id))
                ->whereNotExists($this->routedOrder())
                ->lockForUpdate()->firstOrFail();
            if ($order->status === 'pending_review') {
                $order->update($request->validated() + ['acknowledged_at' => now()]);
            }

            return new ExternalOrderResource($order);
        }, 3);
    }

    private function routedOrder(): QueryBuilder
    {
        return SyncOutboxMessage::query()->where('command_type', 'delivery.external_order.created')
            ->whereColumn('payload->external_order_id', 'delivery_external_orders.id')
            ->selectRaw('1')->toBase();
    }
}
