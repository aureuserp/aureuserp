@php
    $logoSrc = null;

    if (array_key_exists('logo_src', $design)) {
        $logoSrc = $design['logo_src'];
    } elseif ($design['show_logo'] ?? true) {
        $logoSrc = filled($design['logo'] ?? null)
            ? \Webkul\Support\Support\DocumentLayout::logoFromPath($design['logo'])
            : \Webkul\Support\Support\DocumentLayout::logo($company instanceof \Webkul\Support\Models\Company ? $company : null);
    }

    $tagline = $design['company_tagline'] ?? null;
    $showDetails = $design['show_company_details'] ?? true;
    $showTaxId = $design['show_tax_id'] ?? true;
    $placeholder = $logoPlaceholder ?? false;

    $companyDetails = collect([
        data_get($company, 'street1'),
        data_get($company, 'street2'),
        trim(collect([data_get($company, 'city'), data_get($company, 'state.name'), data_get($company, 'zip')])->filter()->implode(', ')),
        data_get($company, 'country.name'),
        data_get($company, 'email'),
        data_get($company, 'phone'),
        data_get($company, 'website'),
    ])->filter()->unique()->values();

    $companyTaxId = data_get($company, 'tax_id');

    $party = $party ?? null;
    $partyLabel = $partyLabel ?? null;

    $partyDetails = $party
        ? collect([
            data_get($party, 'street1'),
            data_get($party, 'street2'),
            trim(collect([data_get($party, 'city'), data_get($party, 'state.name'), data_get($party, 'zip')])->filter()->implode(', ')),
            data_get($party, 'country.name'),
            data_get($party, 'email'),
            data_get($party, 'phone'),
            data_get($party, 'mobile'),
        ])->filter()->unique()->values()
        : collect();

    $partyTaxId = $party ? data_get($party, 'tax_id') : null;
@endphp
<div class="doc-band">
<table class="doc-header">
    <tr>
        <td class="doc-company" style="width: 55%;">
            @if ($logoSrc)
                <img class="doc-logo" src="{{ $logoSrc }}" alt="{{ data_get($company, 'name') }}">
                <div style="height: 14px;"></div>
            @elseif ($placeholder && ($design['show_logo'] ?? true))
                <div class="doc-logo-placeholder">&#9634; Your logo</div>
                <div style="height: 14px;"></div>
            @endif

            <div class="doc-name">{{ data_get($company, 'name') }}</div>

            @if ($tagline)
                <div class="doc-tagline">{{ $tagline }}</div>
            @endif

            @if ($showDetails && $companyDetails->isNotEmpty())
                <div class="doc-details">
                    @foreach ($companyDetails as $line)
                        <div>{{ $line }}</div>
                    @endforeach

                    @if ($showTaxId && $companyTaxId)
                        <div>{{ __('support::filament/clusters/manage-document-layout.document.tax-id') }}: {{ $companyTaxId }}</div>
                    @endif
                </div>
            @endif
        </td>
        <td class="doc-party" style="width: 45%;">
            @if ($party)
                @if ($partyLabel)
                    <div class="doc-label">{{ $partyLabel }}</div>
                @endif

                <div class="doc-party-name">{{ data_get($party, 'name') }}</div>

                @foreach ($partyDetails as $line)
                    <div>{{ $line }}</div>
                @endforeach

                @if ($showTaxId && $partyTaxId)
                    <div>{{ __('support::filament/clusters/manage-document-layout.document.tax-id') }}: {{ $partyTaxId }}</div>
                @endif
            @endif
        </td>
    </tr>
</table>
@php
    $headerTemplate = $design['template'] ?? '';
    $headerPrimary = $design['primary_color'] ?: '#5a3d7a';
    $edgeFill = \Webkul\Support\Support\DocumentLayout::rgba($headerPrimary, 0.12);
@endphp
@if ($headerTemplate === 'wave' && ! ($isPdf ?? false))
    <svg viewBox="0 0 1200 40" preserveAspectRatio="none" style="position: absolute; left: 0; top: 100%; width: 100%; height: 40px; display: block;">
        <path d="M0,0 L1200,0 L1200,14 C870,56 330,-16 0,30 Z" fill="{{ $edgeFill }}"></path>
    </svg>
@endif
</div>
@if (($isPdf ?? false) && $headerTemplate === 'wave')
    @php
        $waveEdge = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 40" preserveAspectRatio="none" width="1200" height="40"><path d="M0,0 L1200,0 L1200,14 C870,56 330,-16 0,30 Z" fill="'.$headerPrimary.'" fill-opacity="0.12"/></svg>';
    @endphp
    <div class="doc-edge-wrap"><img class="doc-edge" src="data:image/svg+xml;base64,{{ base64_encode($waveEdge) }}" alt=""></div>
@elseif (($isPdf ?? false) && $headerTemplate === 'folder')
    @php
        $folderEdge = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 48" preserveAspectRatio="none" width="1200" height="48"><path d="M0,0 L1200,0 L1200,16 L864,48 L0,48 Z" fill="'.$headerPrimary.'" fill-opacity="0.12"/></svg>';
    @endphp
    <div class="doc-edge-wrap"><img class="doc-edge" src="data:image/svg+xml;base64,{{ base64_encode($folderEdge) }}" alt=""></div>
@endif
