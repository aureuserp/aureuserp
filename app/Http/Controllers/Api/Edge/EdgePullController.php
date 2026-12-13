<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\Edge;

use App\Actions\Edge\PullSyncUpdates;
use App\Http\Controllers\Controller;
use App\Http\Requests\Edge\PullEdgeConfigurationRequest;
use App\Models\EdgeDevice;
use Illuminate\Http\JsonResponse;

class EdgePullController extends Controller
{
    public function __invoke(PullEdgeConfigurationRequest $request, PullSyncUpdates $pullSyncUpdates): JsonResponse
    {
        /** @var EdgeDevice $device */
        $device = $request->user();

        return response()->json($pullSyncUpdates->execute($device, $request->validated()));
    }
}
