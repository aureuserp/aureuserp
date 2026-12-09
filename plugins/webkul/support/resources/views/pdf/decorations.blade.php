@php
    $template = $design['template'] ?? 'light';
    $isPdf = $isPdf ?? false;
@endphp
@if ($template === 'bubble')
    @php
        $primary = $design['primary_color'] ?: '#5a3d7a';
    @endphp

    @if ($isPdf)
        @php
            [$pw, $ph] = \Webkul\Support\Support\DocumentLayout::paperPixels($design['paper_format'] ?? 'A4');
            $r1 = (int) round($pw * 0.21);
            $r2 = (int) round($pw * 0.17);
            $bubbles = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 '.$pw.' '.$ph.'" width="'.$pw.'" height="'.$ph.'">'
                .'<circle cx="'.$pw.'" cy="0" r="'.$r1.'" fill="'.$primary.'" fill-opacity="0.13"/>'
                .'<circle cx="0" cy="'.$ph.'" r="'.$r2.'" fill="'.$primary.'" fill-opacity="0.1"/>'
                .'</svg>';
        @endphp
        <img src="data:image/svg+xml;base64,{{ base64_encode($bubbles) }}" style="position: absolute; top: 0; left: 0; width: 100%; z-index: 0;" alt="">
    @else
        @php
            $c1 = \Webkul\Support\Support\DocumentLayout::rgba($primary, 0.13);
            $c2 = \Webkul\Support\Support\DocumentLayout::rgba($primary, 0.1);
        @endphp
        <div style="position: absolute; top: -190px; right: -150px; width: 460px; height: 460px; border-radius: 50%; background: {{ $c1 }}; z-index: 0;"></div>
        <div style="position: absolute; bottom: -170px; left: -140px; width: 380px; height: 380px; border-radius: 50%; background: {{ $c2 }}; z-index: 0;"></div>
    @endif
@endif
