@php
    $design = app(\Webkul\Support\Settings\DocumentLayoutSettings::class)->toArray();
    $primary = $design['primary_color'] ?: '#1a4587';
    $isPdf = $isPdf ?? false;
    $isRtl = $isRtl ?? \Webkul\Support\SupportServiceProvider::isRtl();
    $enableUom = settings(\Webkul\Product\Settings\ProductSettings::class)->enable_uom;
    $showDiscount = $record->invoiceLines->contains(fn ($line) => (float) $line->discount > 0);
    $showBank = $design['show_bank_account'] ?? true;
    $showQr = $design['show_qr_code'] ?? false;
    $qr = $showQr ? \Webkul\Support\Support\DocumentLayout::qr($record->name) : null;
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    @include('support::pdf.styles', ['design' => $design])
    <style type="text/css">
        .items-table th:first-child,
        .items-table td:first-child {
            width: 38%;
        }

        :is(.dark .fi-modal-window:has(.agreement)) {
            background-color: #ffffff;
            --tw-ring-color: rgb(3 7 18 / 0.1);
        }

        :is(.dark .fi-modal-window:has(.agreement) .fi-modal-heading) {
            color: #030712;
        }

        :is(.dark .fi-modal-window:has(.agreement) .fi-modal-header),
        :is(.dark .fi-modal-window:has(.agreement) .fi-modal-footer) {
            border-color: rgb(3 7 18 / 0.1);
        }

        :is(.dark .fi-modal-window:has(.agreement) .fi-modal-close-btn) {
            color: #9ca3af;
        }

        :is(.dark .fi-modal-window:has(.agreement) .fi-modal-footer .fi-btn:not(.fi-color)) {
            background-color: #ffffff;
            color: #030712;
            --tw-ring-color: rgb(3 7 18 / 0.1);
        }
    </style>
</head>

<body dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    <div class="doc-root agreement">
        @include('support::pdf.background', ['design' => $design, 'company' => $record->company])

        @include('support::pdf.decorations', ['design' => $design])

        <div class="doc-content">
            @include('support::pdf.header', ['design' => $design, 'company' => $record->company, 'party' => $record->partner, 'partyLabel' => __('support::filament/clusters/manage-document-layout.document.billed-to')])

            <div class="doc-title">
                {{ __('accounts::account-manager.documents.titles.invoice', ['name' => $record->name]) }}
            </div>

            <table class="doc-meta">
                <tr>
                    @if ($record->invoice_date)
                        <td style="width: 33%;">
                            <div class="doc-label">{{ __('accounts::account-manager.documents.labels.invoice-date') }}</div>
                            {{ $record->invoice_date }}
                        </td>
                    @endif

                    @if ($record->ref)
                        <td style="width: 33%;">
                            <div class="doc-label">{{ __('accounts::account-manager.documents.labels.source') }}</div>
                            {{ $record->ref }}
                        </td>
                    @endif

                    @if ($record->invoice_date_due)
                        <td style="width: 34%;">
                            <div class="doc-label">{{ __('accounts::account-manager.documents.labels.due-date') }}</div>
                            {{ $record->invoice_date_due?->format('Y-m-d') }}
                        </td>
                    @endif
                </tr>
            </table>

            @if (! $record->invoiceLines->isEmpty())
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>{{ __('accounts::account-manager.documents.labels.product') }}</th>
                            <th class="num">{{ __('accounts::account-manager.documents.labels.quantity') }}</th>

                            @if ($enableUom)
                                <th>{{ __('accounts::account-manager.documents.labels.unit') }}</th>
                            @endif

                            <th class="num">{{ __('accounts::account-manager.documents.labels.unit-price') }}</th>

                            @if ($showDiscount)
                                <th class="num">{{ __('accounts::account-manager.documents.labels.discount-percentage') }}</th>
                            @endif

                            <th>{{ __('accounts::account-manager.documents.labels.taxes') }}</th>
                            <th class="num">{{ __('accounts::account-manager.documents.labels.amount') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($record->invoiceLines as $item)
                            <tr>
                                <td>{{ $item->product->name }}</td>
                                <td class="num">{{ number_format($item->quantity) }}</td>

                                @if ($enableUom)
                                    <td>{{ $item->product->uom->name }}</td>
                                @endif

                                <td class="num">{{ money($item->price_unit, $record->currency->name) }}</td>

                                @if ($showDiscount)
                                    <td class="num">{{ floatval($item->discount) }}%</td>
                                @endif

                                <td>{{ $item->taxes->pluck('name')->implode(', ') ?: '-' }}</td>
                                <td class="num">{{ money($item->price_subtotal, $record->currency->name) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <table class="doc-totals">
                <tr class="doc-sub">
                    <td>{{ __('accounts::account-manager.documents.labels.subtotal') }}</td>
                    <td>{{ money($record->amount_untaxed, $record->currency->name) }}</td>
                </tr>
                <tr>
                    <td>{{ __('accounts::account-manager.documents.labels.tax') }}</td>
                    <td>{{ money($record->amount_tax, $record->currency->name) }}</td>
                </tr>
                <tr class="doc-grand">
                    <td>{{ __('accounts::account-manager.documents.labels.grand-total') }}</td>
                    <td>{{ money($record->amount_total, $record->currency->name) }}</td>
                </tr>
            </table>

            <div class="clearfix"></div>

            @if ($record->name)
                <div class="doc-note">
                    <table style="width: 100%; border-collapse: collapse;">
                        <tr>
                            <td style="vertical-align: middle;">
                                <div style="font-weight: bold; margin-bottom: 4px;">{{ __('accounts::account-manager.documents.labels.payment-information') }}</div>

                                {{ __('accounts::account-manager.documents.labels.payment-communication') }}: {{ $record->name }}

                                @if ($showBank && ($record?->partnerBank?->bank?->name || $record?->partnerBank?->account_number))
                                    <br>
                                    <span>{{ __('accounts::account-manager.documents.labels.account-details') }}</span>
                                    {{ $record?->partnerBank?->bank?->name ?? 'N/A' }}
                                    ({{ $record?->partnerBank?->account_number ?? 'N/A' }})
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
