<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Webkul\RestaurantPos\Http\Requests\TerminalWorkQueueRequest;
use Webkul\RestaurantPos\Http\Resources\TerminalOrderResource;
use Webkul\RestaurantPos\Models\OrderTypeAssignment;
use Webkul\RestaurantPos\Models\Terminal;

class TerminalWorkQueueController extends Controller
{
    public function __invoke(TerminalWorkQueueRequest $request, Terminal $terminal): AnonymousResourceCollection
    {
        $orderTypeCodes = $terminal->order_type_codes;
        $sourceChannels = $terminal->source_channels;
        $user = $request->user();
        $userAssignment = $terminal->userAssignments()->where('user_id', $user->getKey())->first();

        if ($userAssignment && ! $userAssignment->can_view_all) {
            $orderTypeCodes = $this->narrowScope($orderTypeCodes, $userAssignment->order_type_codes);
            $sourceChannels = $this->narrowScope($sourceChannels, $userAssignment->source_channels);
        }

        $query = OrderTypeAssignment::query()
            ->with('orderType')
            ->where('company_id', $terminal->company_id)
            ->when(! in_array('*', $orderTypeCodes, true), fn ($query) => $query->whereHas('orderType', fn ($query) => $query->whereIn('code', $orderTypeCodes)))
            ->when(! in_array('*', $sourceChannels, true), fn ($query) => $query->whereIn('source_channel', $sourceChannels))
            ->when($request->filled('source_channel'), fn ($query) => $query->where('source_channel', $request->string('source_channel')))
            ->when($request->filled('order_type'), fn ($query) => $query->whereHas('orderType', fn ($query) => $query->where('code', $request->string('order_type'))))
            ->latest('source_created_at')
            ->latest('id');

        return TerminalOrderResource::collection($query->paginate($request->integer('per_page', 50)));
    }

    /** @param array<int, string>|null $userScope */
    private function narrowScope(array $terminalScope, ?array $userScope): array
    {
        if ($userScope === null || $userScope === []) {
            return $terminalScope;
        }

        if (in_array('*', $terminalScope, true)) {
            return $userScope;
        }

        if (in_array('*', $userScope, true)) {
            return $terminalScope;
        }

        return array_values(array_intersect($terminalScope, $userScope));
    }
}
