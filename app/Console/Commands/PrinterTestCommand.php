<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Printer;
use App\Models\Invoice;
use App\Jobs\SendThermalPrintJob;

class PrinterTestCommand extends Command
{
    protected $signature = 'printer:test {printer} {--invoice=:invoice_id to use}';
    protected $description = 'Send a test payload to a printer to verify connectivity.';

    public function handle(): int
    {
        $printer = Printer::find($this->argument('printer'));
        if (! $printer) {
            $this->error('Printer not found');
            return 1;
        }

        $invoiceId = $this->option('invoice') ?? null;
        $invoice = null;
        if ($invoiceId) {
            $invoice = Invoice::find($invoiceId);
        }

        if (! $invoice) {
            // create a dummy invoice
            $invoice = Invoice::create([
                'tenant_id' => $printer->tenant_id,
                'invoice_number' => 'TEST-' . time(),
                'total' => 0,
                'status' => 'TEST',
            ]);
        }

        SendThermalPrintJob::dispatchNow($invoice, $printer);

        $this->info('Test payload sent to printer ' . $printer->name);
        return 0;
    }
}
