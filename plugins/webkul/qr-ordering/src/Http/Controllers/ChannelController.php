<?php

namespace Webkul\QrOrdering\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Webkul\QrOrdering\Http\Requests\SaveChannelRequest;
use Webkul\QrOrdering\Http\Resources\ChannelResource;
use Webkul\QrOrdering\Models\Channel;

class ChannelController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $this->authorize('viewAny', Channel::class);

        return ChannelResource::collection(Channel::query()->orderBy('name')->paginate());
    }

    public function store(SaveChannelRequest $request): ChannelResource
    {
        $this->authorize('create', Channel::class);

        return new ChannelResource(Channel::query()->create($request->validated()));
    }

    public function show(Channel $channel): ChannelResource
    {
        $this->authorize('view', $channel);

        return new ChannelResource($channel);
    }

    public function update(SaveChannelRequest $request, Channel $channel): ChannelResource
    {
        $this->authorize('update', $channel);

        $channel->update($request->validated());

        return new ChannelResource($channel->refresh());
    }

    public function destroy(Channel $channel): Response
    {
        $this->authorize('delete', $channel);

        abort_if($channel->orderIntents()->exists(), 409, 'A channel with order history cannot be deleted.');
        $channel->delete();

        return response()->noContent();
    }
}
