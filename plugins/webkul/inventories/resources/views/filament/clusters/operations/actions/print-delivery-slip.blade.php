@php
    $design = app(\Webkul\Support\Settings\DocumentLayoutSettings::class)->toArray();
    $primary = $design['primary_color'] ?: '#1a4587';
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style type="text/css">
        @page {
            size: {{ strtolower($design['paper_format'] ?? 'a4') }};
        }

        html,
        body,
        table,
        th,
        td,
        div,
        span,
        p,
        b,
        strong {
            font-family: '{{ $design['font'] ?: 'DejaVu Sans' }}', 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif !important;
        }

        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: {{ (int) ($design['font_size'] ?? 14) }}px;
            color: #333333;
            line-height: 1.6;
            margin: 0;
        }

        .delivery-slip {
            margin-bottom: 50px;
            page-break-after: always;
        }

        .delivery-slip:last-child {
            page-break-after: auto;
        }

        .header {
            width: 100%;
            margin-bottom: 20px;
        }

        .left-info {
            width: 50%;
            float: left;
        }

        .right-info {
            width: 45%;
            float: right;
            text-align: right;
            border-left: 2px solid #f0f0f0;
            padding-left: 20px;
        }

        .clearfix {
            clear: both;
        }

        .slip-title {
            font-size: 22px;
            color: {{ $primary }};
            margin: 15px 0;
            padding: 8px 0;
            border-bottom: 2px solid {{ $primary }};
        }

        .details-table {
            width: 100%;
            margin: 10px 0;
            border-collapse: collapse;
        }

        .details-table td {
            padding: 6px 8px;
            vertical-align: top;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }

        .items-table th {
            background: {{ $primary }};
            color: white;
            padding: 8px 10px;
            text-align: left;
        }

        .items-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e9ecef;
        }

        .items-table tr:nth-child(even) {
            background: #f8f9fa;
        }

        .note {
            color: #666;
            font-size: 0.9em;
            margin-top: 15px;
            text-align: center;
        }
    </style>
</head>

<body>
    @foreach ($records as $record)
        <div class="delivery-slip">
            <!-- Header Section -->
            <div class="header">
                <div class="left-info">
                    @php
                        $logoSrc = ($design['show_logo'] ?? true)
                            ? \Webkul\Support\Support\DocumentLayout::logo($record->company)
                            : null;
                    @endphp

                    @if ($logoSrc)
                        <img src="{{ $logoSrc }}" alt="{{ $record->company->name }}" style="max-height: 54px; max-width: 190px; margin-bottom: 8px;">
                    @endif

                    <div style="font-size: 22px; color: {{ $primary }}; margin-bottom: 6px;">{{ $record->company->name }}</div>

                    @if ($record->company->partner)
                        <div>
                            {{ $record->company->partner->street1 }}

                            @if ($record->company->partner->street2)
                                ,{{ $record->company->partner->street2 }}
                            @endif
                        </div>

                        <div>
                            {{ $record->company->partner->city }},

                            @if ($record->company->partner->state)
                                {{ $record->company->partner->state->name }},
                            @endif

                            {{ $record->company->partner->zip }}
                        </div>

                        @if ($record->company->partner->country)
                            <div>{{ $record->company->partner->country->name }}</div>
                        @endif

                        @if ($record->company->email)
                            <div>Email: {{ $record->company->email }}</div>
                        @endif

                        @if ($record->company->phone)
                            <div>Phone: {{ $record->company->phone }}</div>
                        @endif
                    @endif
                </div>

                @if ($record->partner)
                    <div class="right-info">
                        <div style="font-weight: bold; margin-bottom: 15px;">{{ __('inventories::app.documents.delivery-address') }}</div>

                        <div style="margin-top: 15px;">
                            <div style="font-size: 22px; margin-bottom: 6px;">{{ $record->partner->name }}</div>

                            <div>
                                {{ $record->partner->street1 }}

                                @if ($record->partner->street2)
                                    ,{{ $record->partner->street2 }}
                                @endif
                            </div>

                            <div>
                                {{ $record->partner->city }},

                                @if ($record->partner->state)
                                    {{ $record->partner->state->name }},
                                @endif

                                {{ $record->partner->zip }}
                            </div>

                            @if ($record->partner->country)
                                <div>{{ $record->partner->country->name }}</div>
                            @endif

                            @if ($record->partner->email)
                                <div>Email: {{ $record->partner->email }}</div>
                            @endif

                            @if ($record->partner->phone)
                                <div>Phone: {{ $record->partner->phone }}</div>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="clearfix"></div>
            </div>

            <!-- Delivery Slip Title -->
            <div class="slip-title">
                {{ __('inventories::app.documents.delivery-slip-title', ['name' => $record->name]) }}
            </div>

            <!-- Details Table -->
            <table class="details-table">
                <tr>
                    <td width="25%">
                        <strong>{{ __('inventories::app.documents.shipping-date') }}</strong><br>
                        {{ $record->scheduled_at }}
                    </td>
                </tr>
            </table>

            <!-- Items Table -->
            @if (! $record->moveLines->isEmpty())
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>{{ __('inventories::app.documents.product') }}</th>

                            @if (settings(\Webkul\Inventory\Settings\TraceabilitySettings::class)->enable_lots_serial_numbers && settings(\Webkul\Inventory\Settings\TraceabilitySettings::class)->display_on_delivery_slips)
                                <th>{{ __('inventories::app.documents.lot-serial-number') }}</th>
                            @endif

                            <th>{{ __('inventories::app.documents.quantity') }}</th>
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

                                @if (settings(\Webkul\Inventory\Settings\TraceabilitySettings::class)->enable_lots_serial_numbers && settings(\Webkul\Inventory\Settings\TraceabilitySettings::class)->display_on_delivery_slips)
                                    <td>{{ $item->lot?->name }}</td>
                                @endif
                                
                                <td>{{ number_format($item->qty) }} {{ $item->uom->name }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <div class="note">
                Please inspect all items upon delivery. Report any discrepancies within 24 hours.
            </div>

            @include('support::pdf.footer', ['design' => $design])
        </div>
    @endforeach
</body>
</html>
