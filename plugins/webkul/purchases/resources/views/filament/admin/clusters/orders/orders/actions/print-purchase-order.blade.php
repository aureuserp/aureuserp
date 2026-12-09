@php
    $records = collect($records);
    $design = \Webkul\Support\Support\DocumentLayout::for($records->first()?->company);
@endphp
<x-support::document-shell :design="$design" :is-pdf="true" :is-rtl="$isRtl ?? null">
    @foreach ($records as $record)
        <x-support::document-page
            :company="$record->company"
            :party="$record->partner"
            :title="__('purchases::app.documents.purchase-order-title', ['name' => $record->name])"
            :is-pdf="true"
        >
            <table class="doc-meta">
                <tr>
                    @if ($record->user_id)
                        <td style="width: 25%;">
                            <div class="doc-label">{{ __('purchases::app.documents.buyer') }}</div>
                            {{ $record->user->name }}
                        </td>
                    @endif

                    @if ($record->partner_reference)
                        <td style="width: 25%;">
                            <div class="doc-label">{{ __('purchases::app.documents.order-reference') }}</div>
                            {{ $record->partner_reference }}
                        </td>
                    @endif

                    @if ($record->ordered_at)
                        <td style="width: 25%;">
                            <div class="doc-label">{{ __('purchases::app.documents.order-deadline') }}</div>
                            {{ $record->ordered_at }}
                        </td>
                    @endif

                    @if ($record->planned_at)
                        <td style="width: 25%;">
                            <div class="doc-label">{{ __('purchases::app.documents.expected-arrival') }}</div>
                            {{ $record->planned_at }}
                        </td>
                    @endif
                </tr>
            </table>

            @if (! $record->lines->isEmpty())
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>{{ __('purchases::app.documents.description') }}</th>
                            <th class="num">{{ __('purchases::app.documents.quantity') }}</th>
                            <th class="num">{{ __('purchases::app.documents.unit-price') }}</th>
                            <th class="num">{{ __('purchases::app.documents.discount') }}</th>
                            <th>{{ __('purchases::app.documents.taxes') }}</th>
                            <th class="num">{{ __('purchases::app.documents.amount') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($record->lines as $item)
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td class="num">{{ $item->product_qty.' '.$item->uom->name }}</td>
                                <td class="num">{{ money($item->price_unit, $record->currency->name) }}</td>
                                <td class="num">{{ round($item->discount, 2) }}%</td>
                                <td>{{ $item->taxes->pluck('name')->implode(', ') }}</td>
                                <td class="num">{{ money($item->price_subtotal, $record->currency->name) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <table class="doc-totals">
                    <tr class="doc-sub">
                        <td>{{ __('purchases::app.documents.untaxed-amount') }}</td>
                        <td>{{ money($record->untaxed_amount, $record->currency->name) }}</td>
                    </tr>

                    <tr>
                        <td>{{ __('purchases::app.documents.tax') }}</td>
                        <td>{{ money($record->tax_amount, $record->currency->name) }}</td>
                    </tr>

                    <tr class="doc-grand">
                        <td>{{ __('purchases::app.documents.total') }}</td>
                        <td>{{ money($record->total_amount, $record->currency->name) }}</td>
                    </tr>
                </table>

                <div class="clearfix"></div>
            @endif

            @if ($record->payment_term_id)
                <div class="doc-note">
                    <strong>{{ __('purchases::app.documents.payment-terms') }}</strong><br>
                    {{ $record->paymentTerm->name }}
                </div>
            @endif

            <div class="doc-note" style="text-align: center; border: 0;">
                Thank you for your business! Please contact us if you have any questions.
            </div>
        </x-support::document-page>
    @endforeach
</x-support::document-shell>
