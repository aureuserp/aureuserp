<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Actions;

use App\Models\EdgeDevice;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Webkul\RestaurantPos\Models\OrderType;
use Webkul\RestaurantPos\Models\OrderTypeAssignment;
use Webkul\RestaurantPos\Models\Terminal;

class AssignOrderType
{
    /**
     * Assign or update an order type for a given order number
     */
    public function execute(array $data): OrderTypeAssignment
    {
        $orderNumber = $data['order_number'] ?? null;
        if (! $orderNumber) {
            throw ValidationException::withMessages(['order_number' => 'Order number is required.']);
        }

        $orderType = null;
        if (! empty($data['order_type_id'])) {
            $orderType = OrderType::query()->where('is_active', true)->find($data['order_type_id']);
        } elseif (! empty($data['order_type_code'])) {
            $orderType = OrderType::query()->where('is_active', true)->where('code', $data['order_type_code'])->first();
        }

        if (! $orderType) {
            $code = strtolower($data['order_type_code'] ?? 'takeaway');
            $orderType = OrderType::query()->firstOrCreate(
                ['code' => $code],
                [
                    'name'           => Str::headline($code),
                    'name_ar'        => $code === 'dine_in' ? 'صالة' : ($code === 'delivery' ? 'توصيل' : 'سفري'),
                    'name_en'        => Str::headline($code),
                    'is_active'      => true,
                    'requires_table' => $code === 'dine_in',
                ]
            );
        }

        $companyId = isset($data['company_id']) ? (int) $data['company_id'] : null;
        $terminal = $this->resolveTerminal($data, $companyId);
        $edgeDevice = $this->resolveEdgeDevice($data, $companyId, $terminal);
        $user = $this->resolveUser($data, $terminal);
        $sourceChannel = strtolower((string) ($data['source_channel'] ?? 'pos'));
        $expectedSourceCode = match ($sourceChannel) {
            'online'      => 'O',
            'call_center' => 'C',
            'qr'          => 'Q',
            'delivery'    => 'D',
            'kiosk'       => 'K',
            default       => 'P',
        };

        if (isset($data['display_number'], $data['shift_public_id'], $data['shift_sequence'])) {
            $shiftSequence = (int) $data['shift_sequence'];
            $sourceCode = strtoupper((string) ($data['source_code'] ?? $expectedSourceCode));
            $expectedDisplayNumber = $sourceCode.'-'.str_pad((string) $shiftSequence, 3, '0', STR_PAD_LEFT);

            if ($shiftSequence < 1 || ! Str::isUuid((string) $data['shift_public_id']) || $sourceCode !== $expectedSourceCode || $data['display_number'] !== $expectedDisplayNumber) {
                throw ValidationException::withMessages([
                    'display_number' => 'The shift order display number does not match its source and sequence.',
                ]);
            }
        }

        if ($terminal && ! $terminal->accepts($orderType->code, $sourceChannel)) {
            throw ValidationException::withMessages([
                'terminal_public_id' => 'This terminal is not assigned to the selected order type or source channel.',
            ]);
        }

        $identity = ! empty($data['order_uuid'])
            ? ['order_uuid' => $data['order_uuid']]
            : ['company_id' => $companyId, 'order_number' => $orderNumber];

        $assignmentQuery = OrderTypeAssignment::query();
        if ($data['merge_metadata'] ?? false) {
            $assignmentQuery->lockForUpdate();
        }
        $assignment = $assignmentQuery->firstOrNew($identity);
        $existingMetadata = $assignment->metadata ?? [];
        $incomingMetadata = $data['metadata'] ?? $existingMetadata;
        $metadata = ($data['merge_metadata'] ?? false) ? array_replace($existingMetadata, $incomingMetadata) : $incomingMetadata;
        foreach (['channel_costs', 'channel_cost_revisions'] as $field) {
            unset($metadata[$field]);
            if (isset($existingMetadata[$field])) {
                $metadata[$field] = $existingMetadata[$field];
            }
        }

        $assignmentValues = [
            'company_id'          => $companyId ?? $assignment->company_id,
            'order_number'        => $orderNumber,
            'order_uuid'          => $data['order_uuid'] ?? $assignment->order_uuid,
            'order_type_id'       => $orderType->getKey(),
            'terminal_id'         => $terminal?->getKey() ?? $assignment->terminal_id,
            'edge_device_id'      => $edgeDevice?->getKey() ?? $assignment->edge_device_id,
            'created_by_user_id'  => $user?->getKey() ?? $assignment->created_by_user_id,
            'source_channel'      => array_key_exists('source_channel', $data) ? $sourceChannel : ($assignment->source_channel ?? $sourceChannel),
            'terminal_code'       => $terminal?->code ?? $data['terminal_code'] ?? $assignment->terminal_code,
            'terminal_name'       => $terminal?->name ?? $data['terminal_name'] ?? $assignment->terminal_name,
            'created_by_user_name'=> $user?->name ?? $data['user_name'] ?? $assignment->created_by_user_name,
            'source_created_at'   => ! empty($data['source_created_at']) ? Carbon::parse($data['source_created_at']) : $assignment->source_created_at,
            'table_id'            => $data['table_id'] ?? $assignment->table_id,
            'table_name'          => $data['table_name'] ?? $assignment->table_name,
            'covers_count'        => $data['covers_count'] ?? $assignment->covers_count,
            'guest_name'          => $data['guest_name'] ?? $assignment->guest_name,
            'notes'               => $data['notes'] ?? $assignment->notes,
            'metadata'            => $metadata,
        ];

        if (Schema::hasColumn('restaurant_pos_order_type_assignments', 'display_number')) {
            $assignmentValues += [
                'display_number'  => $data['display_number'] ?? $assignment->display_number,
                'shift_public_id' => $data['shift_public_id'] ?? $assignment->shift_public_id,
                'shift_number'    => $data['shift_number'] ?? $assignment->shift_number,
                'source_code'     => $data['source_code'] ?? $assignment->source_code,
                'shift_sequence'  => $data['shift_sequence'] ?? $assignment->shift_sequence,
            ];
        }

        $assignment->fill($assignmentValues);
        $assignment->save();

        return $assignment;
    }

    private function resolveTerminal(array $data, ?int $companyId): ?Terminal
    {
        $publicId = $data['terminal_public_id'] ?? null;
        $terminalId = $data['terminal_id'] ?? null;

        if (! $publicId && ! $terminalId) {
            return null;
        }

        $terminal = Terminal::query()
            ->where('is_active', true)
            ->when($publicId, fn ($query) => $query->where('public_id', $publicId))
            ->when(! $publicId && $terminalId, fn ($query) => $query->whereKey($terminalId))
            ->first();

        if (! $terminal || ($companyId !== null && $terminal->company_id !== $companyId)) {
            throw ValidationException::withMessages(['terminal_public_id' => 'The terminal is invalid for this branch.']);
        }

        return $terminal;
    }

    private function resolveEdgeDevice(array $data, ?int $companyId, ?Terminal $terminal): ?EdgeDevice
    {
        $edgeDeviceId = $data['edge_device_id'] ?? null;
        if (! $edgeDeviceId) {
            return $terminal?->edgeDevice;
        }

        $edgeDevice = EdgeDevice::query()->find($edgeDeviceId);
        if (! $edgeDevice || ($companyId !== null && $edgeDevice->company_id !== $companyId)) {
            throw ValidationException::withMessages(['edge_device_id' => 'The Edge device is invalid for this branch.']);
        }

        if ($terminal?->edge_device_id && $terminal->edge_device_id !== $edgeDevice->getKey()) {
            throw ValidationException::withMessages(['terminal_public_id' => 'The terminal is not attached to this Edge server.']);
        }

        return $edgeDevice;
    }

    private function resolveUser(array $data, ?Terminal $terminal): ?User
    {
        $userId = $data['user_id'] ?? $data['created_by_user_id'] ?? null;
        if (! $userId) {
            if ($terminal?->requires_user_assignment) {
                throw ValidationException::withMessages(['user_id' => 'A terminal user is required.']);
            }

            return null;
        }

        $user = User::query()->find($userId);
        if (! $user) {
            throw ValidationException::withMessages(['user_id' => 'The terminal user does not exist.']);
        }

        if ($terminal?->requires_user_assignment && ! $terminal->users()->whereKey($user->getKey())->exists()) {
            throw ValidationException::withMessages(['user_id' => 'This user is not assigned to the terminal.']);
        }

        return $user;
    }
}
