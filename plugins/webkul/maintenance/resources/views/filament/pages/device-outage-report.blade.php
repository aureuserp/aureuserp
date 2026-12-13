<x-filament-panels::page>
    <x-filament::section :heading="__('maintenance::edge-incidents.report_period')">
        <div style="overflow-x: auto">
            <table style="width: 100%; text-align: start">
                <thead>
                    <tr>
                        @foreach (['device', 'terminal', 'outages', 'requests', 'active', 'minutes', 'service_cost'] as $column)
                            <th scope="col" style="padding: .5rem; text-align: start">{{ __('maintenance::edge-incidents.' . $column) }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @forelse ($outages as $row)
                        <tr>
                            <td style="padding: .5rem">{{ $row->device_name ?? '#' . $row->edge_device_id }}</td>
                            <td style="padding: .5rem">{{ $row->terminal_name ?? '—' }}</td>
                            <td style="padding: .5rem">{{ $row->outage_count }}</td>
                            <td style="padding: .5rem">{{ $row->request_count }}</td>
                            <td style="padding: .5rem">{{ $row->active_count }}</td>
                            <td style="padding: .5rem">{{ number_format($row->total_seconds / 60, 1) }}</td>
                            <td style="padding: .5rem">
                                @forelse ($costs->get($row->edge_device_id, []) as $cost)
                                    <div>{{ number_format($cost->total, 2) }} {{ $currencies[$cost->service_currency_id] ?? '—' }}</div>
                                @empty
                                    —
                                @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7">{{ __('maintenance::edge-incidents.empty') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </x-filament::section>
</x-filament-panels::page>
