<?php

namespace App\Http\Middleware;

use App\Models\EdgeDevice;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class VerifyEdgeRequestSignature
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (config('edge.require_tls', false) && ! $request->isSecure()) {
            return new JsonResponse(['message' => 'Edge API requests require HTTPS.'], 426);
        }

        if (! config('edge.require_request_signatures', true)) {
            return $next($request);
        }

        $device = $request->user();
        if (! $device instanceof EdgeDevice || ! is_string($device->signing_secret) || $device->signing_secret === '') {
            return new JsonResponse(['message' => 'This edge device has no signing key. Pair it again.'], 403);
        }

        $timestamp = $request->header('X-Edge-Timestamp');
        $nonce = $request->header('X-Edge-Nonce');
        $signature = $request->header('X-Edge-Signature');
        if (! is_string($timestamp) || ! ctype_digit($timestamp)
            || ! is_string($nonce) || ! preg_match('/^[0-9a-f-]{36}$/i', $nonce)
            || ! is_string($signature) || ! preg_match('/^[0-9a-f]{64}$/i', $signature)) {
            return new JsonResponse(['message' => 'The edge request signature headers are invalid.'], 401);
        }

        $ttl = (int) config('edge.signature_ttl_seconds', 120);
        if (abs(now()->timestamp - (int) $timestamp) > $ttl) {
            return new JsonResponse(['message' => 'The edge request signature has expired.'], 401);
        }

        $canonical = implode("\n", [
            $timestamp,
            strtolower($nonce),
            strtoupper($request->method()),
            $request->getRequestUri(),
            hash('sha256', $request->getContent()),
        ]);
        $expected = hash_hmac('sha256', $canonical, $device->signing_secret);
        if (! hash_equals($expected, strtolower($signature))) {
            return new JsonResponse(['message' => 'The edge request signature is invalid.'], 401);
        }

        $nonceKey = 'edge-signature:'.$device->getKey().':'.hash('sha256', strtolower($nonce));
        $now = now()->timestamp;
        DB::table('cache')
            ->where('key', $nonceKey)
            ->where('expiration', '<=', $now)
            ->delete();

        $nonceWasStored = DB::table('cache')->insertOrIgnore([
            'key'        => $nonceKey,
            'value'      => serialize(true),
            'expiration' => $now + $ttl,
        ]) === 1;

        if (! $nonceWasStored) {
            return new JsonResponse(['message' => 'The edge request signature was already used.'], 409);
        }

        return $next($request);
    }
}
