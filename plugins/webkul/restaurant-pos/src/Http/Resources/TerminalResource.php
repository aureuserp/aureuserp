<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TerminalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                       => $this->getKey(),
            'public_id'                => $this->public_id,
            'company_id'               => $this->company_id,
            'profile_id'               => $this->profile_id,
            'edge_device_id'           => $this->edge_device_id,
            'code'                     => $this->code,
            'name'                     => $this->name,
            'order_type_codes'         => $this->order_type_codes,
            'source_channels'          => $this->source_channels,
            'requires_user_assignment' => $this->requires_user_assignment,
            'is_active'                => $this->is_active,
            'settings'                 => $this->settings,
            'users'                    => $this->whenLoaded('users', fn (): array => $this->users->map(fn ($user): array => [
                'id'               => $user->getKey(),
                'name'             => $user->name,
                'order_type_codes' => $user->pivot->order_type_codes,
                'source_channels'  => $user->pivot->source_channels,
                'can_view_all'     => $user->pivot->can_view_all,
            ])->all()),
        ];
    }
}
