<x-filament-panels::page>
    <div wire:poll.15s>
        <div class="mb-4 text-sm text-gray-500 dark:text-gray-400">
            {{ __('delivery::filament.board.auto_refresh') }}
        </div>

        <div class="grid gap-5 xl:grid-cols-2">
            @forelse ($runs as $run)
                @php
                    $total = $run->tasks->count();
                    $delivered = $run->tasks->where('status', 'delivered')->count();
                    $failed = $run->tasks->whereIn('status', ['failed', 'cancelled'])->count();
                    $remaining = $total - $delivered - $failed;
                    $progress = $total > 0 ? round(($delivered / $total) * 100) : 0;
                @endphp

                <x-filament::section>
                    <x-slot name="heading">{{ $run->driver->name }}</x-slot>
                    <x-slot name="description">
                        {{ $run->company->name }} · {{ __('delivery::filament.board.run_number', ['number' => $run->id]) }}
                    </x-slot>

                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach (['total' => $total, 'delivered' => $delivered, 'remaining' => $remaining, 'failed' => $failed] as $key => $value)
                            <div class="rounded-xl bg-gray-50 p-3 text-center dark:bg-white/5">
                                <div class="text-xs text-gray-500">{{ __('delivery::filament.board.metrics.'.$key) }}</div>
                                <div class="mt-1 text-2xl font-semibold">{{ $value }}</div>
                            </div>
                        @endforeach
                    </div>

                    <p class="mt-3 text-sm">
                        {{ __('delivery::filament.board.cash_collected') }}
                        <strong>{{ number_format((float) $run->tasks->where('status', 'delivered')->sum('cod_amount'), 2) }}</strong>
                    </p>

                    @if ($run->cash_remitted !== null)
                        <p class="text-sm">
                            {{ __('delivery::filament.board.cash_remitted') }}
                            <strong>{{ number_format((float) $run->cash_remitted, 2) }}</strong>
                        </p>
                    @endif

                    <div class="mt-4 h-2 overflow-hidden rounded-full bg-gray-200 dark:bg-white/10">
                        <div class="h-full rounded-full bg-success-500" style="width: {{ $progress }}%"></div>
                    </div>

                    <div class="mt-5 space-y-2">
                        @foreach ($run->tasks as $task)
                            <div class="flex items-center justify-between gap-3 rounded-lg border border-gray-200 px-3 py-2 dark:border-white/10">
                                <div>
                                    <div class="font-medium">{{ $task->order_number ?: '#'.$task->id }}</div>
                                    <div class="text-xs text-gray-500">{{ $task->source_updated_at?->diffForHumans() }}</div>
                                </div>
                                <x-filament::badge :color="match ($task->status) {
                                    'delivered' => 'success',
                                    'failed', 'cancelled' => 'danger',
                                    'out_for_delivery', 'picked_up' => 'warning',
                                    default => 'gray',
                                }">
                                    {{ __('delivery::filament.tasks.statuses.'.$task->status) }}
                                </x-filament::badge>
                            </div>
                        @endforeach
                    </div>
                </x-filament::section>
            @empty
                <x-filament::section>
                    <div class="py-8 text-center text-gray-500">{{ __('delivery::filament.board.empty') }}</div>
                </x-filament::section>
            @endforelse
        </div>
    </div>
</x-filament-panels::page>
