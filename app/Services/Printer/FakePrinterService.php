<?php

namespace App\Services\Printer;

use App\Models\Invoice;
use App\Models\Printer;
use Illuminate\Support\Facades\Storage;

class FakePrinterService implements PrinterServiceInterface
{
    public function printInvoice(Invoice $invoice, Printer $printer): void
    {
        // create a representation of the printed payload for tests / dev
        $payload = "PRINTER: {$printer->name}\n";
        $payload .= "INVOICE: {$invoice->invoice_number}\n";
        $payload .= "TOTAL: {$invoice->total}\n";
        $payload .= "--- ITEMS ---\n";
        foreach ($invoice->items as $item) {
            $payload .= "{$item->description} x {$item->qty} = {$item->total}\n";
        }

        $path = 'printer-outputs/' . $invoice->id . '-' . time() . '.txt';
        Storage::disk('local')->put($path, $payload);
    }
}
