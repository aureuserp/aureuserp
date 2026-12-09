<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('accounting::filament/clusters/reporting/pages/balance-sheet.heading', ['report' => __('accounting::filament/clusters/reporting.pages.balance-sheet.navigation.title'), 'date' => format_date($data['date'])]) }}</title>
    <style>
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
            font-family: 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif !important;
        }

        @page {
            margin: 1.5cm 1.5cm;
            size: A4;
        }
        
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 11pt;
            color: #1f2937;
            line-height: 1.4;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #1f2937;
            padding-bottom: 15px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 20pt;
            font-weight: bold;
            color: #111827;
        }
        
        .header p {
            margin: 5px 0 0 0;
            font-size: 12pt;
            color: #6b7280;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        table th {
            background-color: #f3f4f6;
            padding: 10px;
            text-align: left;
            font-weight: bold;
            font-size: 10pt;
            text-transform: uppercase;
            color: #6b7280;
            border-bottom: 2px solid #d1d5db;
        }
        
        table th.text-right {
            text-align: right;
        }
        
        table td {
            padding: 6px 10px;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .section-header {
            background-color: #f9fafb;
            font-weight: bold;
            font-size: 12pt;
            color: #111827;
        }
        
        .subsection-header {
            background-color: #f3f4f6;
            padding-left: 30px !important;
            font-weight: {{ $isRtl ? 'bold' : '600' }};
            font-size: 11pt;
            color: #374151;
        }
        
        .account-row {
            padding-left: 50px !important;
            color: #4b5563;
        }
        
        .subsection-total {
            padding-left: 30px !important;
            font-weight: {{ $isRtl ? 'bold' : '600' }};
            background-color: #f9fafb;
            color: #1f2937;
        }
        
        .section-total {
            font-weight: bold;
            background-color: #f3f4f6;
            border-top: 2px solid #9ca3af;
            color: #111827;
            font-size: 11.5pt;
        }
        
        .grand-total {
            font-weight: bold;
            background-color: #e5e7eb;
            border-top: 3px solid #6b7280;
            color: #111827;
            font-size: 12pt;
        }
        
        .text-right {
            text-align: right;
        }
        
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 11pt;
            color: #9ca3af;
            border-top: 1px solid #e5e7eb;
            padding-top: 10px;
        }
        
        .page-number:after {
            content: "{{ addslashes(__('accounting::filament/clusters/reporting/pages/balance-sheet.footer.page')) }} " counter(page);
        }
    </style>
</head>
<body>
    <x-support::report-brand />

    <div class="header">
        <h1>{{ __('accounting::filament/clusters/reporting.pages.balance-sheet.navigation.title') }}</h1>
        <p>{{ __('accounting::filament/clusters/reporting/pages/balance-sheet.as-of', ['date' => format_date($data['date'], 'LL')]) }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>{{ __('accounting::filament/clusters/reporting.common.account') }}</th>
                <th class="text-right">{{ __('accounting::filament/clusters/reporting.common.balance') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data['sections'] as $section)
                {{-- Section Header --}}
                <tr class="section-header">
                    <td colspan="2">{{ $section['title'] }}</td>
                </tr>

                {{-- Subsections --}}
                @foreach($section['subsections'] as $subsection)
                    @php
                        $hasAccounts = count($subsection['accounts']) > 0;
                        $showSubsection = $hasAccounts || !isset($subsection['show_if_empty']) || $subsection['show_if_empty'];
                    @endphp

                    @if($showSubsection)
                        {{-- Subsection Header --}}
                        <tr class="subsection-header">
                            <td>{{ $subsection['title'] }}</td>
                            <td class="text-right"></td>
                        </tr>

                        {{-- Accounts --}}
                        @if($hasAccounts)
                            @foreach($subsection['accounts'] as $account)
                                <tr>
                                    <td class="account-row">
                                        {{ $account['code'] ? $account['code'] . ' - ' : '' }}{{ $account['name'] }}
                                    </td>
                                    <td class="text-right">{{ money($account['balance'], $currency) }}</td>
                                </tr>
                            @endforeach

                            {{-- Subsection Total --}}
                            <tr class="subsection-total">
                                <td>{{ $subsection['total_label'] }}</td>
                                <td class="text-right">{{ money($subsection['total'], $currency) }}</td>
                            </tr>
                        @endif
                    @endif
                @endforeach

                {{-- Section Total --}}
                <tr class="section-total">
                    <td>{{ $section['total_label'] }}</td>
                    <td class="text-right">{{ money($section['total'], $currency) }}</td>
                </tr>
            @endforeach

            {{-- Grand Total --}}
            <tr class="grand-total">
                <td>{{ $data['grand_total_label'] }}</td>
                <td class="text-right">{{ money($data['grand_total'], $currency) }}</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <div class="page-number"></div>
        <div>{{ __('accounting::filament/clusters/reporting/pages/balance-sheet.footer.generated-on', ['date' => format_date(now(), 'LLL')]) }}</div>
    </div>
</body>
</html>
