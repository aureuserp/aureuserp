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

        .quotation {
            margin-bottom: 50px;
            page-break-after: always;
        }

        .quotation:last-child {
            page-break-after: auto;
        }

        .header {
            width: 100%;
            margin-bottom: 20px;
        }

        .company-info {
            width: 50%;
            float: left;
        }

        .vendor-info {
            width: 45%;
            float: right;
            text-align: right;
            border-left: 2px solid #f0f0f0;
            padding-left: 20px;
        }

        .clearfix {
            clear: both;
        }

        .quote-number {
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

        .summary-table {
            width: 300px;
            float: right;
            margin-top: 15px;
            background: #f8f9fa;
            border-collapse: collapse;
        }

        .summary-table td {
            padding: 8px 10px;
            border-bottom: 1px solid #e9ecef;
        }

        .total-row {
            font-weight: bold;
            border-top: 2px solid {{ $primary }};
        }

        .terms {
            margin-top: 20px;
            padding: 12px 0;
            border-top: 1px solid #e9ecef;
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
        <div class="quotation">
            <!-- Header Section -->
            <div class="header">
                <div class="company-info">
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
                            <div>
                                {{ $record->company->partner->country->name }}
                            </div>
                        @endif
                        
                        @if ($record->company->email)
                            <div>
                                Email: 
                                {{ $record->company->email }}
                            </div>
                        @endif
                        
                        @if ($record->company->phone)
                            <div>
                                Phone: 
                                {{ $record->company->phone }}
                            </div>
                        @endif
                    @endif
                </div>

                <div class="vendor-info">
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
                        <div>
                            {{ $record->partner->country->name }}
                        </div>
                    @endif
                    
                    @if ($record->partner->email)
                        <div>
                            Email: 
                            {{ $record->partner->email }}
                        </div>
                    @endif
                    
                    @if ($record->partner->phone)
                        <div>
                            Phone: 
                            {{ $record->partner->phone }}
                        </div>
                    @endif
                </div>
                
                <div class="clearfix"></div>
            </div>

            <!-- Quote Number -->
            <div class="quote-number">
                Request for Quotation #{{ $record->name }}
            </div>

            <!-- Details Table -->
            <table class="details-table">
                <tr>
                    @if ($record->user_id)
                        <td width="25%">
                            <strong>{{ __('purchases::app.documents.buyer') }}</strong><br>
                            {{ $record->user->name }}
                        </td>
                    @endif
                    
                    @if ($record->partner_reference)
                        <td width="25%">
                            <strong>{{ __('purchases::app.documents.order-reference') }}</strong><br>
                            {{ $record->partner_reference }}
                        </td>
                    @endif

                    @if ($record->ordered_at)
                        <td width="25%">
                            <strong>{{ __('purchases::app.documents.order-deadline') }}</strong><br>
                            {{ $record->ordered_at }}
                        </td>
                    @endif

                    @if ($record->planned_at)
                        <td width="25%">
                            <strong>{{ __('purchases::app.documents.expected-arrival') }}</strong><br>
                            {{ $record->planned_at }}
                        </td>
                    @endif
                </tr>
            </table>

            <!-- Items Table -->
            @if (! $record->lines->isEmpty())
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>{{ __('purchases::app.documents.description') }}</th>
                            <th>{{ __('purchases::app.documents.quantity') }}</th>
                            <th>{{ __('purchases::app.documents.unit-price') }}</th>
                            <th>{{ __('purchases::app.documents.discount') }}</th>
                            <th>{{ __('purchases::app.documents.taxes') }}</th>
                            <th>{{ __('purchases::app.documents.amount') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($record->lines as $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->product_qty.' '.$item->uom->name }}</td>
                                <td>{{ money($item->price_unit, $record->currency->name) }}</td>
                                <td>{{ round($item->discount, 2) }}%</td>
                                <td>{{ $item->taxes->pluck('name')->implode(', ') }}</td>
                                <td>{{ money($item->price_subtotal, $record->currency->name) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Summary Table -->
                <table class="summary-table">
                    <tr>
                        <td>{{ __('purchases::app.documents.untaxed-amount') }}</td>
                        <td style="text-align: right;">{{ money($record->untaxed_amount, $record->currency->name) }}</td>
                    </tr>

                    <tr>
                        <td>{{ __('purchases::app.documents.tax') }}</td>
                        <td style="text-align: right;">{{ money($record->tax_amount, $record->currency->name) }}</td>
                    </tr>

                    <tr class="total-row">
                        <td>{{ __('purchases::app.documents.total') }}</td>
                        <td style="text-align: right;">{{ money($record->total_amount, $record->currency->name) }}</td>
                    </tr>
                </table>
                
                <div class="clearfix"></div>
            @endif

            <!-- Additional Information -->
            @if ($record->valid_until)
                <div class="terms">
                    <strong>{{ __('purchases::app.documents.quotation-valid-until') }}</strong><br>
                    {{ $record->valid_until }}
                </div>
            @endif

            <div class="note">
                We look forward to your response. Please contact us for any clarifications.
            </div>

            @include('support::pdf.footer', ['design' => $design])
        </div>
    @endforeach
</body>
</html>
