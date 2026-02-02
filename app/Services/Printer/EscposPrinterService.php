<?php

namespace App\Services\Printer;

use App\Models\Invoice;
use App\Models\Printer;

class EscposPrinterService implements PrinterServiceInterface
{
    public function printInvoice(Invoice $invoice, Printer $printer): void
    {
        // Prefer using mike42/escpos-php if available.
        if (class_exists(\Mike42\Escpos\Printer::class) && class_exists(\Mike42\Escpos\PrintConnectors\NetworkPrintConnector::class)) {
            $connector = new \Mike42\Escpos\PrintConnectors\NetworkPrintConnector($printer->host, $printer->port ?? 9100);
            $p = new \Mike42\Escpos\Printer($connector);

            try {
                $p->text("\n");
                $p->text($invoice->invoice_number . "\n");
                $p->text(str_repeat('-', 32) . "\n");
                foreach ($invoice->items as $item) {
                    $p->text($item->description . " x" . $item->qty . " " . number_format($item->total, 2) . "\n");
                }
                $p->text(str_repeat('-', 32) . "\n");
                $p->text('TOTAL: ' . number_format($invoice->total, 2) . "\n\n\n");
                $p->cut();
            } finally {
                $p->close();
            }

            return;
        }

        // Fallback: attempt raw socket write to network printer
        if (empty($printer->host) || empty($printer->port)) {
            throw new \RuntimeException('Printer host and port must be configured for raw printing.');
        }

        $payload = '';
        $payload .= $invoice->invoice_number . "\n";
        $payload .= str_repeat('-', 32) . "\n";
        foreach ($invoice->items as $item) {
            $payload .= $item->description . " x" . $item->qty . " " . number_format($item->total, 2) . "\n";
        }
        $payload .= str_repeat('-', 32) . "\n";
        $payload .= 'TOTAL: ' . number_format($invoice->total, 2) . "\n\n\n";

        $fp = @fsockopen($printer->host, $printer->port, $errno, $errstr, 5);
        if (!$fp) {
            throw new \RuntimeException("Could not connect to printer: $errstr ($errno)");
        }

        fwrite($fp, $payload);
        // Many thermal printers understand form feed or cut commands, but that varies by model.
        // For simple implementations we just close the socket.
        fclose($fp);
    }
}
