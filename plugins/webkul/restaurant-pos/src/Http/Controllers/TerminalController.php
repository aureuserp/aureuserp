<?php

declare(strict_types=1);

namespace Webkul\RestaurantPos\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Webkul\RestaurantPos\Http\Requests\SaveTerminalRequest;
use Webkul\RestaurantPos\Http\Resources\TerminalResource;
use Webkul\RestaurantPos\Models\Terminal;

class TerminalController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $this->authorizeAccess($request, 'view_any_restaurant_pos_terminal');

        return TerminalResource::collection(Terminal::query()->with('users:id,name')->orderBy('company_id')->orderBy('name')->paginate(50));
    }

    public function store(SaveTerminalRequest $request): TerminalResource
    {
        $terminal = Terminal::query()->create(Arr::except($request->validated(), ['user_ids', 'user_assignments']));
        $this->syncUsers($terminal, $request);

        return new TerminalResource($terminal->load('users:id,name'));
    }

    public function show(Request $request, Terminal $terminal): TerminalResource
    {
        $this->authorizeAccess($request, 'view_restaurant_pos_terminal');

        return new TerminalResource($terminal->load('users:id,name'));
    }

    public function update(SaveTerminalRequest $request, Terminal $terminal): TerminalResource
    {
        $terminal->update(Arr::except($request->validated(), ['user_ids', 'user_assignments']));
        if ($request->hasAny(['user_ids', 'user_assignments'])) {
            $this->syncUsers($terminal, $request);
        }

        return new TerminalResource($terminal->refresh()->load('users:id,name'));
    }

    public function destroy(Request $request, Terminal $terminal): Response
    {
        $this->authorizeAccess($request, 'delete_restaurant_pos_terminal');
        abort_if($terminal->orders()->exists(), 409, 'A terminal with order history cannot be deleted; deactivate it instead.');
        $terminal->delete();

        return response()->noContent();
    }

    private function authorizeAccess(Request $request, string $permission): void
    {
        $user = $request->user();
        abort_unless($user?->is_default || $user?->can($permission), 403);
    }

    private function syncUsers(Terminal $terminal, SaveTerminalRequest $request): void
    {
        if ($request->has('user_assignments')) {
            $assignments = collect($request->validated('user_assignments', []))->mapWithKeys(fn (array $assignment): array => [
                $assignment['user_id'] => [
                    'order_type_codes' => isset($assignment['order_type_codes']) ? json_encode($assignment['order_type_codes'], JSON_THROW_ON_ERROR) : null,
                    'source_channels'  => isset($assignment['source_channels']) ? json_encode($assignment['source_channels'], JSON_THROW_ON_ERROR) : null,
                    'can_view_all'     => $assignment['can_view_all'] ?? false,
                ],
            ])->all();
            $terminal->users()->sync($assignments);

            return;
        }

        $terminal->users()->sync($request->validated('user_ids', []));
    }
}
