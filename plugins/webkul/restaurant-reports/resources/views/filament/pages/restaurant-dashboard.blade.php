<x-filament-panels::page>
    @if ($channelMargins !== [])
        <x-filament::section :heading="__('restaurant-reports::reports.channel_margin.title')">
            <p>{{ __('restaurant-reports::reports.channel_margin.period') }}</p>
            <div style="overflow-x: auto">
                <table>
                    <thead>
                        <tr>
                            @foreach (['date', 'channel', 'currency', 'revenue', 'commission', 'delivery', 'missing', 'net'] as $field)
                                <th scope="col">{{ __('restaurant-reports::reports.channel_margin.' . $field) }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($channelMargins as $row)
                            <tr>
                                <td>{{ $row['date'] }}</td>
                                <td>{{ $row['source_channel'] }}</td>
                                <td>{{ $currencyCodes[$row['currency_id']] ?? '—' }}</td>
                                <td>{{ number_format($row['net_before_tax'], 4) }}</td>
                                <td>{{ number_format($row['commission'], 4) }}</td>
                                <td>{{ number_format($row['delivery_cost'], 4) }}</td>
                                <td>{{ $row['sales_missing_costs'] }}</td>
                                <td>{{ $row['net_after_channel_costs'] === null ? '—' : number_format($row['net_after_channel_costs'], 4) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    @endif
</x-filament-panels::page>
