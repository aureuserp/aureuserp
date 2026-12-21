@php
    $records = collect($records);
    $design = \Webkul\Support\Support\DocumentLayout::for($records->first()?->company);
    $showLots = settings(\Webkul\Inventory\Settings\TraceabilitySettings::class)->enable_lots_serial_numbers;
@endphp
<x-support::document-shell :design="$design" :is-pdf="true" :is-rtl="$isRtl ?? null">
    <style type="text/css">
        .barcode-container {
            display: inline-block;
            text-align: center;
            margin: 6px 0;
        }

        .barcode-text {
            font-size: 12px;
            margin-top: 5px;
        }
    </style>

    @foreach ($records as $record)
        @php
            $address = $record->destinationLocation->warehouse?->partnerAddress ?? $record->sourceLocation->warehouse?->partnerAddress;
        @endphp

        <x-support::document-page
            :company="$record->company"
            :party="$record->partner"
            :party-label="$record->operationType->type === \Webkul\Inventory\Enums\OperationType::OUTGOING ? __('inventories::app.documents.delivery-address') : __('inventories::app.documents.vendor-address')"
            :title="__('inventories::app.documents.packing-slip-title', ['name' => $record->name])"
            :is-pdf="true"
        >
            <div class="barcode-container">
                {!! DNS1D::getBarcodeHTML($record->name, 'C128', 2, 44) !!}
            </div>

            <table class="doc-meta">
                <tr>
                    @if ($address)
                        <td style="width: 34%;">
                            <div class="doc-label">{{ __('inventories::app.documents.warehouse-address') }}</div>

                            @if ($address->street1)
                                <div>{{ $address->street1 }}@if ($address->street2), {{ $address->street2 }}@endif</div>
                            @endif

                            <div>
                                {{ $address->city }}@if ($address->state), {{ $address->state->name }}@endif {{ $address->zip }}
                            </div>

                            @if ($address->country)
                                <div>{{ $address->country->name }}</div>
                            @endif

                            @if ($address->email)
                                <div>Email: {{ $address->email }}</div>
                            @endif

                            @if ($address->phone)
                                <div>Phone: {{ $address->phone }}</div>
                            @endif
                        </td>
                    @endif

                    <td style="width: 33%;">
                        <div class="doc-label">{{ __('inventories::app.documents.status') }}</div>
                        {{ $record->state->name }}
                    </td>

                    <td style="width: 33%;">
                        <div class="doc-label">{{ __('inventories::app.documents.scheduled-at') }}</div>
                        {{ $record->scheduled_at }}
                    </td>
                </tr>
            </table>

            @if (! $record->moveLines->isEmpty())
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>{{ __('inventories::app.documents.product') }}</th>
                            <th class="num">{{ __('inventories::app.documents.quantity') }}</th>
                            <th>{{ __('inventories::app.documents.to') }}</th>

                            @if ($showLots)
                                <th>{{ __('inventories::app.documents.lot-serial-number') }}</th>
                            @endif

                            <th>{{ __('inventories::app.documents.product-barcode') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($record->moveLines as $item)
                            <tr>
                                <td>{{ $item->product->name }}</td>
                                <td class="num">{{ number_format($item->qty) }} {{ $item->uom->name }}</td>
                                <td>
                                    {{ $item->destinationLocation->full_name }}

                                    @if ($item->result_package_id)
                                        - {{ $item->resultPackage->name }}
                                    @endif
                                </td>

                                @if ($showLots)
                                    <td>
                                        @if ($item->lot)
                                            <div class="barcode-container">
                                                {!! DNS1D::getBarcodeHTML($item->lot->name, 'C128', 1.5, 33) !!}
                                                <div class="barcode-text">{{ $item->lot->name }}</div>
                                            </div>
                                        @endif
                                    </td>
                                @endif

                                <td>
                                    @if ($item->product->barcode)
                                        <div class="barcode-container">
                                            {!! DNS1D::getBarcodeHTML($item->product->barcode, 'C128', 1.5, 33) !!}
                                            <div class="barcode-text">{{ $item->product->barcode }}</div>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <div class="doc-note" style="text-align: center; border: 0;">
                All items have been checked and packed according to quality standards.
            </div>
        </x-support::document-page>
    @endforeach
</x-support::document-shell>
