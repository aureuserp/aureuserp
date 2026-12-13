<?php

namespace App\Http\Controllers\Api\Edge;

use App\Actions\Edge\ValidateEdgeAccountingMapping;
use App\Http\Controllers\Controller;
use App\Http\Requests\Edge\RegisterEdgeDeviceRequest;
use App\Http\Requests\Edge\UpdateEdgeAccountingRequest;
use App\Models\EdgeDevice;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Webkul\Security\Enums\PermissionType;
use Webkul\Security\Models\User;

class EdgeDeviceController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        return response()->json($this->visibleDevices($request->user())->latest()->paginate(50));
    }

    public function store(RegisterEdgeDeviceRequest $request, ValidateEdgeAccountingMapping $validator): JsonResponse
    {
        $attributes = $request->validated();
        $user = $request->user();
        $companyId = $attributes['company_id'] ?? null;

        abort_unless($this->canManageAllCompanies($user)
            || ($companyId !== null && $user->allowedCompanies()->whereKey($companyId)->exists()), 403);

        if (isset($attributes['metadata']['erp_accounting'])) {
            $attributes['metadata']['erp_accounting'] = $validator->execute(
                $companyId === null ? null : (int) $companyId,
                $attributes['metadata']['erp_accounting'],
            );
        }

        return DB::transaction(function () use ($attributes): JsonResponse {
            $device = EdgeDevice::query()->create($attributes);

            return $this->issueCredentials($device, 201);
        });
    }

    public function updateAccounting(
        UpdateEdgeAccountingRequest $request,
        EdgeDevice $edgeDevice,
        ValidateEdgeAccountingMapping $validator,
    ): JsonResponse {
        return DB::transaction(function () use ($request, $edgeDevice, $validator): JsonResponse {
            $device = $this->lockedDevice($request, $edgeDevice);
            $metadata = $device->metadata ?? [];
            $metadata['erp_accounting'] = $validator->execute($device->company_id, [
                ...($metadata['erp_accounting'] ?? []),
                ...$request->validated('erp_accounting'),
            ]);
            $device->update(['metadata' => $metadata]);

            return response()->json(['data' => $device]);
        });
    }

    public function rotate(Request $request, EdgeDevice $edgeDevice): JsonResponse
    {
        return DB::transaction(function () use ($request, $edgeDevice): JsonResponse {
            $device = $this->lockedDevice($request, $edgeDevice);
            abort_unless($device->isUsable(), 409);

            $device->tokens()->delete();
            $device->forceFill([
                'signing_secret'           => base64_encode(random_bytes(32)),
                'pairing_token'            => null,
                'pairing_token_expires_at' => null,
                'token_version'            => $device->token_version + 1,
            ])->save();

            return $this->issueCredentials($device);
        });
    }

    public function pairingToken(Request $request, EdgeDevice $edgeDevice): JsonResponse
    {
        return DB::transaction(function () use ($request, $edgeDevice): JsonResponse {
            $device = $this->lockedDevice($request, $edgeDevice);
            abort_if($device->status === 'revoked' || $device->revoked_at !== null
                || $device->expires_at?->isPast(), 409);

            $token = $device->generatePairingToken();

            return response()->json([
                'data'          => $device,
                'pairing_token' => $token,
                'expires_at'    => $device->pairing_token_expires_at?->toIso8601String(),
            ])->header('Cache-Control', 'no-store');
        });
    }

    public function revoke(Request $request, EdgeDevice $edgeDevice): JsonResponse
    {
        return DB::transaction(function () use ($request, $edgeDevice): JsonResponse {
            $device = $this->lockedDevice($request, $edgeDevice);

            $device->tokens()->delete();

            if ($device->status !== 'revoked') {
                $device->forceFill([
                    'status'                   => 'revoked',
                    'revoked_at'               => now(),
                    'pairing_token'            => null,
                    'pairing_token_expires_at' => null,
                    'token_version'            => $device->token_version + 1,
                ])->save();
            }

            return response()->json(['data' => $device]);
        });
    }

    private function issueCredentials(EdgeDevice $device, int $status = 200): JsonResponse
    {
        $token = $device->createToken(
            'edge:'.$device->public_id.':v'.$device->token_version,
            $device->abilities,
            $device->expires_at,
        );

        return response()->json([
            'data'               => $device,
            'plain_token'        => $token->plainTextToken,
            'device_signing_key' => $device->signing_secret,
        ], $status)->header('Cache-Control', 'no-store');
    }

    private function visibleDevices(User $user): Builder
    {
        $devices = EdgeDevice::query();

        if (! $this->canManageAllCompanies($user)) {
            $companies = $user->allowedCompanies()->select('companies.id');

            $devices->whereIn('company_id', $companies->toBase());
        }

        return $devices;
    }

    private function canManageAllCompanies(User $user): bool
    {
        return $user->is_default || $user->resource_permission === PermissionType::GLOBAL;
    }

    private function lockedDevice(Request $request, EdgeDevice $device): EdgeDevice
    {
        return $this->visibleDevices($request->user())->lockForUpdate()->findOrFail($device->getKey());
    }
}
