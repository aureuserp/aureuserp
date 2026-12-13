<?php

namespace App\Http\Controllers\Api\Edge;

use App\Actions\Edge\PairEdgeDevice;
use App\Http\Controllers\Controller;
use App\Http\Requests\Edge\PairEdgeDeviceRequest;
use Illuminate\Http\JsonResponse;

class EdgePairingController extends Controller
{
    public function __invoke(PairEdgeDeviceRequest $request, PairEdgeDevice $pairEdgeDevice): JsonResponse
    {
        abort_if(config('edge.require_tls', false) && ! $request->isSecure(), 426, 'Edge pairing requires HTTPS.');

        $pairing = $pairEdgeDevice->execute($request->validated());

        return response()->json([
            ...$pairing,
            'website_name'  => $request->getHost(),
            'websocket'     => [
                'app_key'       => config('broadcasting.connections.reverb.key'),
                'host'          => config('reverb.apps.apps.0.options.host') ?: $request->getHost(),
                'port'          => (int) config('reverb.apps.apps.0.options.port', 443),
                'scheme'        => config('reverb.apps.apps.0.options.scheme', 'https'),
                'auth_endpoint' => '/api/v1/edge/broadcasting/auth',
                'channel'       => 'private-edge.'.$pairing['edge_id'],
            ],
        ], 200)->header('Cache-Control', 'no-store');
    }
}
