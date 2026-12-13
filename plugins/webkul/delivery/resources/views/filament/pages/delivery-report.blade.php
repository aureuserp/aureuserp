<x-filament-panels::page>
    @if (! ($report['available'] ?? false))
        <x-filament::section>{{ __('delivery::filament.report.unavailable') }}</x-filament::section>
    @else
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                'total' => $report['total'],
                'delivered' => $report['delivered'],
                'success_rate' => $report['success_rate'].'%',
                'average_delivery_minutes' => $report['average_delivery_minutes'],
                'delivery_fees' => number_format($report['delivery_fees'], 2),
                'cod_collected' => number_format($report['cod_collected'], 2),
                'current_custody' => number_format($report['current_custody'], 2),
                'failed' => $report['failed'],
            ] as $key => $value)
                <x-filament::section>
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ __('delivery::filament.report.metrics.'.$key) }}</div>
                    <div class="mt-2 text-2xl font-semibold">{{ $value }}</div>
                </x-filament::section>
            @endforeach
        </div>

        <x-filament::section>
            <x-slot name="heading">{{ __('delivery::filament.report.driver_performance') }}</x-slot>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-gray-200 text-start dark:border-white/10">
                            @foreach (['driver', 'tasks', 'delivered', 'failed', 'cod_collected', 'current_custody'] as $heading)
                                <th class="px-3 py-3 text-start font-medium">{{ __('delivery::filament.report.columns.'.$heading) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($report['drivers'] as $driver)
                            <tr class="border-b border-gray-100 dark:border-white/5">
                                <td class="px-3 py-3">{{ $driver->driver_name ?? '—' }}</td>
                                <td class="px-3 py-3">{{ $driver->tasks_count }}</td>
                                <td class="px-3 py-3">{{ $driver->delivered_count }}</td>
                                <td class="px-3 py-3">{{ $driver->failed_count }}</td>
                                <td class="px-3 py-3">{{ number_format((float) $driver->cod_collected, 2) }}</td>
                                <td class="px-3 py-3">{{ number_format((float) $driver->current_custody, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td class="px-3 py-6 text-center" colspan="6">{{ __('delivery::filament.report.empty') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    @endif
</x-filament-panels::page>
