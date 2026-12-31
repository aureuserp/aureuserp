@props([
    'company' => null,
    'party' => null,
    'partyLabel' => null,
    'title' => null,
    'isPdf' => false,
    'isRtl' => null,
])

@php
    $design = \Webkul\Support\Support\DocumentLayout::for($company);
@endphp
<x-support::document-shell :design="$design" :is-pdf="$isPdf" :is-rtl="$isRtl">
    <x-support::document-page :company="$company" :party="$party" :party-label="$partyLabel" :title="$title" :design="$design" :is-pdf="$isPdf">
        {{ $slot }}
    </x-support::document-page>
</x-support::document-shell>
