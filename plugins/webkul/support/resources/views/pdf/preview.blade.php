@php
    $isRtl = $isRtl ?? \Webkul\Support\SupportServiceProvider::isRtl();

    $company = (current_company() ?: \Webkul\Support\Models\Company::query()->first()) ?? [
        'name'    => 'My Company (San Francisco)',
        'street1' => '8000 Marina Blvd, Suite 300',
        'city'    => 'Brisbane',
        'zip'     => 'CA 94005',
        'email'   => 'info@yourcompany.com',
        'phone'   => '+1 555-555-5556',
        'website' => 'www.example.com',
        'tax_id'  => 'US123456789',
        'logo'    => null,
    ];

    $lines = [
        ['name' => '[FURN_8999] Three-Seat Sofa', 'desc' => 'Three Seater Sofa with Lounger in Steel Grey Colour', 'qty' => 5, 'price' => 1500, 'tax' => '15%', 'total' => 7500],
        ['name' => '[FURN_8220] Four Person Desk', 'desc' => 'Four person modern office workstation', 'qty' => 5, 'price' => 2350, 'tax' => '15%', 'total' => 11750],
    ];

    $party = [
        'name'    => 'Acme Corporation',
        'street1' => '77 Santa Barbara Rd',
        'city'    => 'Pleasant Hill',
        'zip'     => 'CA 94523',
        'email'   => 'billing@acme.com',
        'phone'   => '+1 555-123-4567',
        'mobile'  => '+1 555-987-6543',
        'tax_id'  => 'US987654321',
    ];

    $showBank = $design['show_bank_account'] ?? true;
    $showQr = $design['show_qr_code'] ?? false;
    $qr = $showQr ? \Webkul\Support\Support\DocumentLayout::qr('INV/2026/0007|BANK134567890|2530.00') : null;
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    @include('support::pdf.styles', ['design' => $design])
    <style type="text/css">
        html {
            background: #ffffff;
        }

        body {
            background: transparent;
        }

        .doc-root {
            min-height: 1123px;
            display: flex;
            flex-direction: column;
        }

        .doc-content {
            flex: 1 0 auto;
        }
    </style>
</head>
<body>
    <div class="doc-root">
    @include('support::pdf.background', ['design' => $design, 'company' => $company])

    @include('support::pdf.decorations', ['design' => $design])

    <div class="doc-content">
    @include('support::pdf.header', ['design' => $design, 'company' => $company, 'logoPlaceholder' => true, 'party' => $party, 'partyLabel' => __('support::filament/clusters/manage-document-layout.document.billed-to')])

    <div class="doc-title">{{ __('support::filament/clusters/manage-document-layout.document.invoice') }} INV/2026/0007</div>

    <table class="doc-meta">
        <tr>
            <td style="width: 33%;">
                <div class="doc-label">{{ __('support::filament/clusters/manage-document-layout.document.invoice-number') }}</div>
                INV/2026/0007
            </td>
            <td style="width: 33%;">
                <div class="doc-label">{{ __('support::filament/clusters/manage-document-layout.document.invoice-date') }}</div>
                08 Dec 2026
            </td>
            <td style="width: 34%;">
                <div class="doc-label">{{ __('support::filament/clusters/manage-document-layout.document.due-date') }}</div>
                22 Dec 2026
            </td>
        </tr>
    </table>

    <table class="items-table">
        <thead>
            <tr>
                <th>{{ __('support::filament/clusters/manage-document-layout.document.description') }}</th>
                <th class="num">{{ __('support::filament/clusters/manage-document-layout.document.quantity') }}</th>
                <th class="num">{{ __('support::filament/clusters/manage-document-layout.document.unit-price') }}</th>
                <th class="num">{{ __('support::filament/clusters/manage-document-layout.document.taxes') }}</th>
                <th class="num">{{ __('support::filament/clusters/manage-document-layout.document.amount') }}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($lines as $line)
                <tr>
                    <td>
                        {{ $line['name'] }}
                        <div class="doc-label">{{ $line['desc'] }}</div>
                    </td>
                    <td class="num">{{ number_format($line['qty']) }}</td>
                    <td class="num">{{ number_format($line['price'], 2) }}</td>
                    <td class="num">{{ $line['tax'] }}</td>
                    <td class="num">{{ number_format($line['total'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="doc-totals">
        <tr class="doc-sub">
            <td>{{ __('support::filament/clusters/manage-document-layout.document.untaxed-amount') }}</td>
            <td>19,250.00</td>
        </tr>
        <tr>
            <td>{{ __('support::filament/clusters/manage-document-layout.document.tax') }} 15%</td>
            <td>2,887.50</td>
        </tr>
        <tr class="doc-grand">
            <td>{{ __('support::filament/clusters/manage-document-layout.document.total') }}</td>
            <td>22,137.50</td>
        </tr>
    </table>

    <div class="clearfix"></div>

    @if ($showBank || $qr)
        <div class="doc-note">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="vertical-align: middle;">
                        <strong>{{ __('support::filament/clusters/manage-document-layout.document.payment-terms') }}:</strong> 30 Days<br>
                        <strong>{{ __('support::filament/clusters/manage-document-layout.document.payment-communication') }}:</strong> INV/2026/0007
                        @if ($showBank)
                            <br><strong>{{ __('support::filament/clusters/manage-document-layout.document.bank-account') }}:</strong> BANK134567890
                        @endif
                    </td>
                    @if ($qr)
                        <td style="width: 90px; text-align: {{ $isRtl ? 'left' : 'right' }};">
                            <img src="{{ $qr }}" style="width: 78px; height: 78px;" alt="QR">
                        </td>
                    @endif
                </tr>
            </table>
        </div>
    @endif
    </div>

    @include('support::pdf.footer', ['design' => $design, 'layout' => true])
    </div>
</body>
</html>
