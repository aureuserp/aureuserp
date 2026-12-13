<?php

namespace Webkul\Purchase\Services;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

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
        $path = $record->chatterDirectory('purchases').'/'.Str::ulid().'-'.basename(str_replace('\\', '_', $path));
        if (! Storage::disk('local')->put($path, Pdf::loadView($view, ['records' => [$record]])->output())) {
            throw new \RuntimeException('Purchase document storage failed.');
        }

        return $path;
    }
}
