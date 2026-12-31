@php
    $isPdf = $isPdf ?? false;
    $enableUom = settings(\Webkul\Product\Settings\ProductSettings::class)->enable_uom;

    $showDiscount = settings(\Webkul\Sale\Settings\PriceSettings::class)->enable_discount
        && ($record->lines->contains(fn ($line) => (float) $line->discount > 0)
            || $record->optionalLines->contains(fn ($option) => (float) $option->discount > 0));

    $terms = filled(trim(strip_tags((string) $record->note, '<img>'))) ? $record->note : null;

    $documentType = $record->state == \Webkul\Sale\Enums\OrderState::SALE ? 'Order' : 'Quotation';

    $partnerAddress = $record->partner->addresses->firstWhere('id', $record->partner_invoice_id)
        ?? $record->partner->addresses->firstWhere('sub_type', \Webkul\Partner\Enums\AddressType::INVOICE->value);

    $party = $partnerAddress
        ? [
            'name'    => $record->partner->name,
            'street1' => $partnerAddress->street1,
            'street2' => $partnerAddress->street2,
            'city'    => $partnerAddress->city,
            'state'   => $partnerAddress->state,
            'zip'     => $partnerAddress->zip,
            'country' => $partnerAddress->country,
            'email'   => $partnerAddress->email,
            'phone'   => $partnerAddress->phone,
            'tax_id'  => $record->partner->tax_id,
        ]
        : $record->partner;
@endphp
<x-support::document
    :company="$record->company"
    :party="$party"
    :party-label="__('support::filament/clusters/manage-document-layout.document.billed-to')"
    :title="__('sales::app.documents.title', ['document' => $documentType, 'name' => $record->name])"
    :is-pdf="$isPdf"
    :is-rtl="$isRtl ?? null"
>
    <table class="doc-meta">
        <tr>
            @if ($record->date_order)
                <td style="width: 33%;">
                    <div class="doc-label">{{ __('sales::app.documents.date', ['document' => $documentType]) }}</div>
                    {{ $record->date_order }}
                </td>
            @endif

            @if ($record->validity_date)
                <td style="width: 33%;">
                    <div class="doc-label">{{ __('sales::app.documents.expiration-date') }}</div>
                    {{ $record->validity_date }}
                </td>
            @endif
        </tr>
    </table>

    @if (! $record->lines->isEmpty())
        <table class="items-table">
            <thead>
                <tr>
                    <th>{{ __('sales::app.documents.product') }}</th>
                    <th class="num">{{ __('sales::app.documents.quantity') }}</th>

                    @if ($enableUom)
                        <th>{{ __('sales::app.documents.unit') }}</th>
                    @endif

                    <th class="num">{{ __('sales::app.documents.unit-price') }}</th>

                    @if ($showDiscount)
                        <th class="num">{{ __('sales::app.documents.discount-percentage') }}</th>
                    @endif

                    <th class="num">{{ __('sales::app.documents.amount') }}</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($record->lines as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td class="num">{{ number_format($item->product_uom_qty) }}</td>

                        @if ($enableUom)
                            <td>{{ $item->product->uom->name }}</td>
                        @endif

                        <td class="num">{{ $record->currency->symbol }} {{ number_format($item->price_unit, 2) }}</td>

                        @if ($showDiscount)
                            <td class="num">{{ floatval($item->discount) }}%</td>
                        @endif

                        <td class="num">{{ $record->currency->symbol }} {{ number_format($item->price_subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if (in_array($record->state, [\Webkul\Sale\Enums\OrderState::DRAFT, \Webkul\Sale\Enums\OrderState::SENT]) && ! $record->optionalLines->isEmpty())
        <div class="doc-label" style="margin-top: 18px; font-weight: bold;">{{ __('sales::app.documents.options') }}</div>

        <table class="items-table">
            <thead>
                <tr>
                    <th>{{ __('sales::app.documents.product') }}</th>
                    <th class="num">{{ __('sales::app.documents.quantity') }}</th>

                    @if ($enableUom)
                        <th>{{ __('sales::app.documents.unit') }}</th>
                    @endif

                    <th class="num">{{ __('sales::app.documents.unit-price') }}</th>

                    @if ($showDiscount)
                        <th class="num">{{ __('sales::app.documents.discount-percentage') }}</th>
                    @endif

                    <th class="num">{{ __('sales::app.documents.amount') }}</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($record->optionalLines as $option)
                    @php
                        $optionAmount = $option->price_unit * $option->quantity * (1 - (($option->discount ?? 0) / 100));
                    @endphp

                    <tr>
                        <td>{{ filled($option->name) ? $option->name : $option->product->name }}</td>
                        <td class="num">{{ number_format($option->quantity) }}</td>

                        @if ($enableUom)
                            <td>{{ $option->uom?->name ?? $option->product->uom->name }}</td>
                        @endif

                        <td class="num">{{ $record->currency->symbol }} {{ number_format($option->price_unit, 2) }}</td>

                        @if ($showDiscount)
                            <td class="num">{{ floatval($option->discount) }}%</td>
                        @endif

                        <td class="num">{{ $record->currency->symbol }} {{ number_format($optionAmount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <table class="doc-totals">
        <tr class="doc-sub">
            <td>{{ __('sales::app.documents.subtotal') }}</td>
            <td>{{ $record->currency->symbol }} {{ number_format($record->amount_untaxed, 2) }}</td>
        </tr>

        <tr>
            <td>{{ __('sales::app.documents.tax') }}</td>
            <td>{{ $record->currency->symbol }} {{ number_format($record->amount_tax, 2) }}</td>
        </tr>

        <tr class="doc-grand">
            <td>{{ __('sales::app.documents.grand-total') }}</td>
            <td>{{ $record->currency->symbol }} {{ number_format($record->amount_total, 2) }}</td>
        </tr>
    </table>

    <div class="clearfix"></div>

    @if ($terms)
        <div class="doc-note">
            <div style="font-weight: bold; margin-bottom: 4px;">{{ __('sales::app.documents.terms-and-conditions') }}</div>

            {!! str($terms)->sanitizeHtml() !!}
        </div>
    @endif

    @if ($record->name)
        <div class="doc-note">
            <div style="font-weight: bold; margin-bottom: 4px;">{{ __('sales::app.documents.payment-information') }}</div>

            {{ __('sales::app.documents.payment-communication') }}: {{ $record->name }}

            @if ($record?->partnerBank?->bank?->name || $record?->partnerBank?->account_number)
                <br>
                <span>{{ __('sales::app.documents.account-details') }}</span>
                {{ $record?->partnerBank?->bank?->name ?? 'N/A' }}
                ({{ $record?->partnerBank?->account_number ?? 'N/A' }})
            @endif
        </div>
    @endif
</x-support::document>
