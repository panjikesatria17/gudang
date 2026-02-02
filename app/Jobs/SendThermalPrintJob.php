<?php

namespace App\Jobs;

use App\Models\Invoice;
use App\Models\Printer;
use App\Services\Printer\PrinterServiceInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Bus\Dispatchable;

class SendThermalPrintJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Invoice $invoice;
    public Printer $printer;

    public function __construct(Invoice $invoice, Printer $printer)
    {
        $this->invoice = $invoice;
        $this->printer = $printer;
    }

    public function handle(PrinterServiceInterface $printerService): void
    {
        $printerService->printInvoice($this->invoice, $this->printer);
    }
}
