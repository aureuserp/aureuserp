@props([
    'company' => null,
    'party' => null,
    'partyLabel' => null,
    'title' => null,
    'design' => null,
    'isPdf' => false,
])

@php
    $design = $design ?? \Webkul\Support\Support\DocumentLayout::for($company);
@endphp
<div class="doc-page">
    <div class="doc-root agreement">
        @include('support::pdf.background', ['design' => $design, 'company' => $company])

        @include('support::pdf.decorations', ['design' => $design, 'isPdf' => $isPdf])

        <div class="doc-content">
            @include('support::pdf.header', ['design' => $design, 'company' => $company, 'party' => $party, 'partyLabel' => $partyLabel, 'isPdf' => $isPdf])

            @if ($title)
                <div class="doc-title">{{ $title }}</div>
            @endif

            {{ $slot }}
        </div>

        @include('support::pdf.footer', ['design' => $design, 'layout' => true, 'isPdf' => $isPdf])
    </div>
</div>
