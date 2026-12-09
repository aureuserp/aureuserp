@props([
    'company' => null,
])

@php
    $company = $company ?? current_company();
    $logo = \Webkul\Support\Support\DocumentLayout::for($company)['logo_src'] ?? null;
@endphp
@if ($logo || $company)
    <table style="width: 100%; margin-bottom: 10px; border-collapse: collapse;">
        <tr>
            <td style="border: 0; padding: 0; width: 50%; text-align: left;">
                @if ($logo)
                    <img src="{{ $logo }}" alt="{{ $company?->name }}" style="max-height: 54px; max-width: 190px;">
                @endif
            </td>

            <td style="border: 0; padding: 0; width: 50%; text-align: right; font-weight: bold; font-size: 14px;">
                {{ $company?->name }}
            </td>
        </tr>
    </table>
@endif
