<?php

namespace App\Services;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class InvoicePdfService
{
    public function generate(Invoice $invoice): string
    {
        $invoice->load(['customer', 'order.items', 'payments']);

        $pdf = Pdf::loadView('pdf.invoice', ['invoice' => $invoice])
            ->setPaper('a4');

        $path = "invoices/{$invoice->invoice_number}.pdf";
        // Disk 'local' bersifat private (storage/app/private): PDF hanya bisa diunduh
        // lewat download() di bawah yang dipanggil dari action admin terautentikasi —
        // tidak lagi publik di URL /storage yang bisa ditebak dari nomor invoice.
        Storage::disk('local')->put($path, $pdf->output());

        $invoice->forceFill(['pdf_path' => $path])->saveQuietly();

        return $path;
    }

    public function download(Invoice $invoice)
    {
        if (! $invoice->pdf_path || ! Storage::disk('local')->exists($invoice->pdf_path)) {
            $this->generate($invoice);
        }

        return Storage::disk('local')->download($invoice->pdf_path, $invoice->invoice_number.'.pdf');
    }
}
