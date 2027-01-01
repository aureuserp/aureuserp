@php
    $bg = $design['background'] ?? 'blank';
    $src = null;

    if ($bg === 'demo_logo') {
        $src = $design['logo_src'] ?? (filled($design['logo'] ?? null)
            ? \Webkul\Support\Support\DocumentLayout::logoFromPath($design['logo'])
            : \Webkul\Support\Support\DocumentLayout::logo($company instanceof \Webkul\Support\Models\Company ? $company : null));
    } elseif ($bg === 'custom') {
        $src = \Webkul\Support\Support\DocumentLayout::logoFromPath($design['background_image'] ?? null, \Webkul\Support\Support\DocumentLayout::BACKGROUND_MAX_HEIGHT);
    }
@endphp
@if ($src)
    <div style="position: absolute; top: 26%; left: 12%; width: 76%; text-align: center; z-index: 0; opacity: 0.06;">
        <img src="{{ $src }}" style="width: 100%; max-width: 540px;">
    </div>
@endif
