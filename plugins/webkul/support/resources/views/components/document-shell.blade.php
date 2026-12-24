@props([
    'design' => null,
    'isPdf' => false,
    'isRtl' => null,
])

@php
    $isRtl = $isRtl ?? \Webkul\Support\SupportServiceProvider::isRtl();
    $design = $design ?? \Webkul\Support\Support\DocumentLayout::for();
@endphp
<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    @include('support::pdf.styles', ['design' => $design, 'isPdf' => $isPdf, 'isRtl' => $isRtl])
    <style type="text/css">
        .items-table th:first-child,
        .items-table td:first-child {
            width: 38%;
        }

        :is(.dark .fi-modal-window:has(.agreement)) {
            background-color: #ffffff;
            --tw-ring-color: rgb(3 7 18 / 0.1);
        }

        :is(.dark .fi-modal-window:has(.agreement) .fi-modal-heading) {
            color: #030712;
        }

        :is(.dark .fi-modal-window:has(.agreement) .fi-modal-header),
        :is(.dark .fi-modal-window:has(.agreement) .fi-modal-footer) {
            border-color: rgb(3 7 18 / 0.1);
        }

        :is(.dark .fi-modal-window:has(.agreement) .fi-modal-close-btn) {
            color: #9ca3af;
        }

        :is(.dark .fi-modal-window:has(.agreement) .fi-modal-footer .fi-btn:not(.fi-color)) {
            background-color: #ffffff;
            color: #030712;
            --tw-ring-color: rgb(3 7 18 / 0.1);
        }
    </style>
</head>

<body dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
    {{ $slot }}
</body>
</html>
