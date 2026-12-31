@php
    $isPdf = $isPdf ?? false;
@endphp
<x-support::document
    :company="$record->company"
    :party="$record->partner"
    :party-label="__('support::filament/clusters/manage-document-layout.document.billed-to')"
    :title="__('accounts::account-manager.documents.titles.invoice', ['name' => $record->name])"
    :is-pdf="$isPdf"
    :is-rtl="$isRtl ?? null"
>
    @include('accounts::documents.move', ['record' => $record, 'dateLabelKey' => 'invoice-date', 'isRtl' => $isRtl ?? null])
</x-support::document>
