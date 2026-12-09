@php
    $records = collect($records);
    $design = \Webkul\Support\Support\DocumentLayout::for($records->first()?->company);
    $enableUom = settings(\Webkul\Purchase\Settings\ProductSettings::class)->enable_uom;
@endphp
<x-support::document-shell :design="$design" :is-pdf="true" :is-rtl="$isRtl ?? null">
    @foreach ($records as $record)
        <x-support::document-page
            :company="$record->company"
            :party="$record->partner"
            :title="($record->type == 'blanket_order' ? 'Blanket Order #' : 'Purchase Agreement #').$record->name"
            :is-pdf="true"
        >
            <table class="doc-meta">
                <tr>
                    @if ($record->ends_at)
                        <td style="width: 33%;">
                            <div class="doc-label">{{ __('purchases::app.documents.agreement-validity') }}</div>
                            {{ $record->ends_at }}
                        </td>
                    @endif

                    @if ($record->user_id)
                        <td style="width: 33%;">
                            <div class="doc-label">{{ __('purchases::app.documents.contact') }}</div>
                            {{ $record->user->name }}
                        </td>
                    @endif

                    @if ($record->reference)
                        <td style="width: 33%;">
                            <div class="doc-label">{{ __('purchases::app.documents.reference') }}</div>
                            {{ $record->reference }}
                        </td>
                    @endif
                </tr>
            </table>

            @if (! $record->lines->isEmpty())
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>{{ __('purchases::app.documents.product') }}</th>
                            <th class="num">{{ __('purchases::app.documents.quantity') }}</th>

                            @if ($enableUom)
                                <th>{{ __('purchases::app.documents.unit') }}</th>
                            @endif

                            <th class="num">{{ __('purchases::app.documents.unit-price') }}</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($record->lines as $item)
                            <tr>
                                <td>{{ $item->product->name }}</td>
                                <td class="num">{{ number_format($item->qty) }}</td>

                                @if ($enableUom)
                                    <td>{{ $item->product->uom->name }}</td>
                                @endif

                                <td class="num">{{ number_format($item->price_unit, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <div class="doc-note">
                <div style="font-weight: bold; margin-bottom: 4px;">{{ __('purchases::app.documents.terms-and-conditions') }}</div>

                @if ($record->payment_term_id)
                    <div style="margin-top: 8px;">
                        <strong>{{ __('purchases::app.documents.payment-terms') }}</strong><br>
                        {{ $record->paymentTerm->name }}
                    </div>
                @endif

                @if ($record->notes)
                    <div style="margin-top: 8px;">
                        <strong>{{ __('purchases::app.documents.additional-terms') }}</strong><br>
                        {{ $record->notes }}
                    </div>
                @endif
            </div>

            <div class="doc-note" style="text-align: center;">
                This agreement constitutes the entire understanding between the parties.
            </div>
        </x-support::document-page>
    @endforeach
</x-support::document-shell>
