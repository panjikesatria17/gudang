<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Printer;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EscposIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_escpos_printer_integration_if_available()
    {
        // Skip if escpos library not installed
        if (! class_exists(\Mike42\Escpos\Printer::class) && ! class_exists(\Mike42\Escpos\PrintConnectors\NetworkPrintConnector::class)) {
            $this->markTestSkipped('mike42/escpos-php not installed');
        }

        // Skip if no test printer configured via env
        $host = env('PRINTER_TEST_HOST');
        $port = env('PRINTER_TEST_PORT', 9100);
        if (empty($host)) {
            $this->markTestSkipped('No PRINTER_TEST_HOST env var provided');
        }

        // Prepare small invoice and printer record
        $tenant = Tenant::factory()->create();
        $printer = Printer::create([
            'tenant_id' => $tenant->id,
            'name' => 'Integration Test Printer',
            'driver' => 'escpos',
            'host' => $host,
            'port' => $port,
            'paper_width' => '80',
            'is_default' => true,
        ]);

        $invoice = Invoice::factory()->create(['tenant_id' => $tenant->id]);
        $invoice->items()->create(['description' => 'Integration Item', 'qty' => 1, 'price' => 1, 'total' => 1]);

        $service = new \App\Services\Printer\EscposPrinterService();

        try {
            // This will attempt a real connection; test will fail if printer rejects.
            $service->printInvoice($invoice, $printer);
            $this->addToAssertionCount(1); // success
        } catch (\Throwable $e) {
            $this->fail('ESC/POS print failed: ' . $e->getMessage());
        }
    }
}
