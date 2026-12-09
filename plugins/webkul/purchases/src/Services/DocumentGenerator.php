<?php

namespace Webkul\Purchase\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Webkul\Support\SupportServiceProvider;

class DocumentGenerator
{
    public function requestForQuotationPdf($record): string
    {
        return $this->render(
            'Request for Quotation-'.str_replace('/', '_', $record->name).'.pdf',
            'purchases::filament.admin.clusters.orders.orders.actions.print-quotation',
            $record
        );
    }

    public function purchaseOrderPdf($record): string
    {
        return $this->render(
            'Purchase Order-'.str_replace('/', '_', $record->name).'.pdf',
            'purchases::filament.admin.clusters.orders.orders.actions.print-purchase-order',
            $record
        );
    }

    protected function render(string $path, string $view, $record): string
    {
        if (! Storage::exists($path)) {
            $html = view($view, ['records' => [$record]])->render();

            if (SupportServiceProvider::isRtl()) {
                $html = prepare_rtl_html($html);
            }

            Storage::disk('public')->put($path, Pdf::loadHTML($html)->output());
        }

        return $path;
    }
}
