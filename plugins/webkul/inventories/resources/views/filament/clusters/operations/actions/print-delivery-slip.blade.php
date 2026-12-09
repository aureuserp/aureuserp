@php
    $records = collect($records);
    $design = \Webkul\Support\Support\DocumentLayout::for($records->first()?->company);
    $traceability = settings(\Webkul\Inventory\Settings\TraceabilitySettings::class);
    $showLots = $traceability->enable_lots_serial_numbers && $traceability->display_on_delivery_slips;
@endphp
<x-support::document-shell :design="$design" :is-pdf="true" :is-rtl="$isRtl ?? null">
    @foreach ($records as $record)
        <x-support::document-page
            :company="$record->company"
            :party="$record->partner"
            :party-label="__('inventories::app.documents.delivery-address')"
            :title="__('inventories::app.documents.delivery-slip-title', ['name' => $record->name])"
            :is-pdf="true"
        >
            <table class="doc-meta">
                <tr>
                    <td style="width: 25%;">
                        <div class="doc-label">{{ __('inventories::app.documents.shipping-date') }}</div>
                        {{ $record->scheduled_at }}
                    </td>
                </tr>
            </table>

            @if (! $record->moveLines->isEmpty())
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>{{ __('inventories::app.documents.product') }}</th>

                            @if ($showLots)
                                <th>{{ __('inventories::app.documents.lot-serial-number') }}</th>
                            @endif

                            <th class="num">{{ __('inventories::app.documents.quantity') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($record->moveLines as $item)
                            <tr>
                                <td>
                                    {{ $item->product->name }}

                                    @if (filled($item->picking_description))
                                        <br>
                                        {!! str($item->picking_description)->sanitizeHtml() !!}
                                    @endif
                                </td>

                                @if ($showLots)
                                    <td>{{ $item->lot?->name }}</td>
                                @endif

                                <td class="num">{{ number_format($item->qty) }} {{ $item->uom->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <div class="doc-note" style="text-align: center; border: 0;">
                Please inspect all items upon delivery. Report any discrepancies within 24 hours.
            </div>
        </x-support::document-page>
    @endforeach
</x-support::document-shell>
