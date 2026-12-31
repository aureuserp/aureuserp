@php
    $primary = $design['primary_color'] ?: '#155dfc';
    $secondary = $design['secondary_color'] ?: '#111827';
    $font = $design['font'] ?: 'DejaVu Sans';
    $fontSize = 13;
    $template = $design['template'] ?? 'light';
    $background = $design['background'] ?? 'blank';
    $paper = strtolower($design['paper_format'] ?? 'a4');
    $rtl = $isRtl ?? false;
    $start = $rtl ? 'right' : 'left';
    $end = $rtl ? 'left' : 'right';

    $tint = function (string $hex, float $pct): string {
        $hex = ltrim($hex, '#');

        if (strlen($hex) === 3) {
            $hex = $hex[0].$hex[0].$hex[1].$hex[1].$hex[2].$hex[2];
        }

        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        $r = (int) round($r + (255 - $r) * $pct);
        $g = (int) round($g + (255 - $g) * $pct);
        $b = (int) round($b + (255 - $b) * $pct);

        return sprintf('#%02x%02x%02x', $r, $g, $b);
    };

    $soft = $tint($primary, 0.9);
    $softer = $tint($primary, 0.82);
    $bandFill = \Webkul\Support\Support\DocumentLayout::rgba($primary, 0.12);
    $isPdf = $isPdf ?? false;
@endphp
<style type="text/css">
    @page {
        size: {{ $paper }};
        margin: 30px 0;
    }

    @page :first {
        margin-top: 0;
    }

    .doc-root,
    .doc-root * {
        font-family: '{{ $font }}', 'DejaVu Sans', 'Helvetica', 'Arial', sans-serif;
    }

    @if ($isPdf)
        body {
            margin: 0;
        }
    @endif

    .doc-root {
        color: {{ $secondary }};
        font-size: {{ $fontSize }}px;
        line-height: 1.55;
        box-sizing: border-box;
        padding: 30px 34px;
        position: relative;
        overflow: {{ $isPdf ? 'visible' : 'hidden' }};
    }

    .doc-page {
        page-break-after: always;
    }

    .doc-page:last-child {
        page-break-after: auto;
    }

    .doc-content {
        position: relative;
        z-index: 1;
    }

    .doc-header {
        width: 100%;
        margin-bottom: 22px;
        border-collapse: collapse;
    }

    .doc-header td {
        padding: 0;
    }

    .doc-company {
        text-align: {{ $start }};
    }

    .doc-logo {
        max-height: 54px;
        max-width: 190px;
    }

    .doc-logo-placeholder {
        color: {{ $primary }};
        font-size: {{ $fontSize + 5 }}px;
        font-weight: bold;
    }

    .doc-company .doc-name {
        font-size: {{ $fontSize + 5 }}px;
        font-weight: bold;
        color: {{ $primary }};
    }

    .doc-company .doc-tagline {
        color: #6b7280;
        font-size: {{ $fontSize - 2 }}px;
    }

    .doc-company .doc-details {
        color: #4b5563;
        font-size: {{ $fontSize - 1 }}px;
        margin-top: 6px;
    }

    .doc-party {
        text-align: {{ $end }};
        color: #4b5563;
        font-size: {{ $fontSize - 1 }}px;
    }

    .doc-party .doc-label {
        color: #6b7280;
        font-size: {{ $fontSize - 2 }}px;
        margin-bottom: 2px;
    }

    .doc-party .doc-party-name {
        color: {{ $secondary }};
        font-weight: bold;
        font-size: {{ $fontSize + 1 }}px;
        margin-bottom: 2px;
    }

    .doc-title {
        font-size: {{ $fontSize + 7 }}px;
        font-weight: bold;
        color: {{ $primary }};
        margin: 18px 0 12px;
        padding-bottom: 8px;
        border-bottom: 2px solid {{ $primary }};
        text-align: {{ $start }};
    }

    .doc-meta {
        width: 100%;
        border-collapse: collapse;
        margin: 10px 0 14px;
    }

    .doc-meta td {
        padding: 5px 8px;
        text-align: {{ $start }};
        vertical-align: top;
    }

    .doc-meta .doc-label {
        color: #6b7280;
        font-size: {{ $fontSize - 2 }}px;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
        margin: 12px 0;
    }

    .items-table th {
        background: {{ $primary }};
        color: #ffffff;
        padding: 9px 8px;
        text-align: {{ $start }};
        font-size: {{ $fontSize - 1 }}px;
    }

    .items-table td {
        padding: 8px;
        border-bottom: 1px solid #edeef1;
        text-align: {{ $start }};
    }

    .items-table .num {
        text-align: {{ $end }};
    }

    .doc-totals {
        width: 42%;
        float: {{ $end }};
        border-collapse: collapse;
        margin-top: 6px;
    }

    .doc-totals td {
        padding: 6px 8px;
        text-align: {{ $end }};
    }

    .doc-totals .doc-grand td {
        border-top: 2px solid {{ $primary }};
        font-weight: bold;
        color: {{ $primary }};
        font-size: {{ $fontSize + 2 }}px;
    }

    .doc-note {
        clear: both;
        margin-top: 16px;
        padding: 12px 14px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        color: #374151;
        font-size: {{ $fontSize - 1 }}px;
    }

    .doc-footer {
        margin-top: 34px;
        padding-top: 10px;
        border-top: 1px solid #e5e7eb;
        color: #6b7280;
        font-size: {{ $fontSize - 3 }}px;
        text-align: center;
    }

    .doc-edge-wrap {
        margin: 0 -34px 20px;
        line-height: 0;
    }

    .doc-edge {
        display: block;
        width: 100%;
        height: 34px;
    }

    .clearfix {
        clear: both;
    }

    @if ($template === 'boxed')
        .items-table {
            border: 1px solid #d1d5db;
        }

        .items-table th,
        .items-table td {
            border: 1px solid #d1d5db;
        }
    @elseif ($template === 'bold')
        .doc-company .doc-name {
            font-size: {{ $fontSize + 8 }}px;
        }

        .items-table th {
            font-weight: bold;
        }

        .doc-meta .doc-label {
            color: {{ $secondary }};
            font-weight: bold;
        }

        .doc-totals td {
            font-weight: bold;
        }
    @elseif ($template === 'striped')
        .items-table tbody tr:nth-child(even) td {
            background: {{ $soft }};
        }

        .items-table td {
            border-bottom: none;
        }
    @elseif ($template === 'bubble')
        .doc-header {
            padding: 4px 6px;
        }

        .doc-header td {
            padding: 0 6px;
        }

        .doc-title {
            display: inline-block;
            border-bottom: none;
            color: {{ $primary }};
            padding: 4px 0;
        }

        .doc-meta {
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
        }

        .doc-meta td {
            padding: 9px 12px;
        }

        .items-table th:first-child {
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
        }

        .items-table th:last-child {
            border-top-right-radius: 10px;
            border-bottom-right-radius: 10px;
        }

        .doc-totals .doc-sub td {
            background: transparent;
        }

        .doc-totals .doc-grand td {
            background: {{ $primary }};
            color: #ffffff;
            border-top: none;
        }

        .doc-totals .doc-grand td:first-child {
            border-top-left-radius: 8px;
            border-bottom-left-radius: 8px;
        }

        .doc-totals .doc-grand td:last-child {
            border-top-right-radius: 8px;
            border-bottom-right-radius: 8px;
        }

        .doc-note {
            border-radius: 14px;
        }
    @elseif ($template === 'wave')
        .doc-band {
            position: relative;
            @if ($isPdf)
                margin: -30px -34px 0;
                padding: 30px 34px 16px;
            @else
                margin: -30px -34px 54px;
                padding: 30px 34px 18px;
            @endif
            background: {{ $bandFill }};
        }

        .doc-company .doc-name,
        .doc-company .doc-logo-placeholder {
            color: {{ $secondary }};
        }

        .doc-party {
            color: #6b7280;
        }
    @elseif ($template === 'folder')
        .doc-band {
            position: relative;
            @if ($isPdf)
                margin: -30px -34px 0;
                padding: 30px 34px 16px;
            @else
                margin: -30px -34px 16px;
                padding: 30px 34px 30px;
                clip-path: polygon(0 0, 100% 0, 100% 62%, 72% 100%, 0 100%);
            @endif
            background: {{ $bandFill }};
        }

        .doc-company .doc-name,
        .doc-company .doc-logo-placeholder {
            color: {{ $secondary }};
        }

        .doc-party {
            color: #6b7280;
        }

        .doc-title {
            text-align: {{ $end }};
            color: {{ $primary }};
            border-bottom: none;
            padding-bottom: 0;
            margin-top: -4px;
        }
    @endif
</style>
