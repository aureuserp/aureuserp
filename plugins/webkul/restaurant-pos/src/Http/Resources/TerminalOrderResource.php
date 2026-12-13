<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TerminalOrderResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                   => $this->getKey(),
            'order_uuid'           => $this->order_uuid,
            'order_number'         => $this->order_number,
            'display_number'       => $this->display_number,
            'shift'                => ['id' => $this->shift_public_id, 'number' => $this->shift_number, 'sequence' => $this->shift_sequence],
            'company_id'           => $this->company_id,
            'order_type'           => $this->orderType?->code,
            'source_channel'       => $this->source_channel,
            'origin_terminal'      => ['id' => $this->terminal_id, 'code' => $this->terminal_code, 'name' => $this->terminal_name],
            'created_by'           => ['id' => $this->created_by_user_id, 'name' => $this->created_by_user_name],
            'table'                => ['id' => $this->table_id, 'name' => $this->table_name],
            'covers_count'         => $this->covers_count,
            'guest_name'           => $this->guest_name,
            'notes'                => $this->notes,
            'metadata'             => $this->metadata,
            'source_created_at'    => $this->source_created_at?->toIso8601String(),
            'received_by_cloud_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
