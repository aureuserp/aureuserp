@php
    $footer = $design['footer_text'] ?? null;
    $layoutMode = $layout ?? false;
    $isPdf = $isPdf ?? false;
    $wave = $layoutMode && (($design['template'] ?? '') === 'wave') && ! $isPdf;
    $primary = $design['primary_color'] ?: '#5a3d7a';
    $waveBg = \Webkul\Support\Support\DocumentLayout::tint($primary, 0.9);
@endphp
@if ($wave)
    <div style="position: relative; margin: 40px -34px -30px; padding: 26px 34px 16px; background: {{ $waveBg }}; text-align: center; color: #6b7280; font-size: 11px;">
        <svg viewBox="0 0 1200 40" preserveAspectRatio="none" style="position: absolute; left: 0; bottom: 100%; width: 100%; height: 40px; margin-bottom: -3px; display: block;">
            <path d="M0,40 L1200,40 L1200,12 C870,-16 330,56 0,22 Z" fill="{{ $waveBg }}"></path>
        </svg>
        {{ $footer }}
    </div>
@elseif ($footer && $layoutMode)
    <div style="margin-top: 24px; padding-top: 10px; border-top: 1px solid #e5e7eb; color: #6b7280; font-size: 11px; text-align: center;">{{ $footer }}</div>
@elseif ($footer)
    <div style="margin-top: 40px; padding-top: 10px; border-top: 1px solid #e5e7eb; color: #6b7280; font-size: 11px; text-align: center;">{{ $footer }}</div>
@endif
