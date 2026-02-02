<?php

namespace App\Services\Printer;

use App\Models\Invoice;
use App\Models\Printer;

interface PrinterServiceInterface
{
    /**
     * Print an invoice to the given printer. Implementations should be idempotent and throw on critical failures.
     */
    public function printInvoice(Invoice $invoice, Printer $printer): void;
}
