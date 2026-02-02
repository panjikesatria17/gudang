<?php

namespace Tests\Feature;

use App\Jobs\SendThermalPrintJob;
use App\Models\Invoice;
use App\Models\Printer;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class PrinterPrintJobTest extends TestCase
{
    use RefreshDatabase;

    public function test_send_thermal_print_job_dispatched_when_printer_exists()
    {
        Queue::fake();

        $tenant = Tenant::factory()->create();
        $printer = Printer::create([
            'tenant_id' => $tenant->id,
            'name' => 'ACME Printer',
            'driver' => 'fake',
            'host' => '127.0.0.1',
            'port' => 9100,
            'paper_width' => '80',
            'is_default' => true,
        ]);

        $invoice = Invoice::factory()->create(['tenant_id' => $tenant->id]);

        SendThermalPrintJob::dispatch($invoice, $printer);

        Queue::assertPushed(SendThermalPrintJob::class);
    }

    public function test_fake_printer_service_writes_output()
    {
        $tenant = Tenant::factory()->create();
        $printer = Printer::create([
            'tenant_id' => $tenant->id,
            'name' => 'ACME Printer',
            'driver' => 'fake',
            'host' => '127.0.0.1',
            'port' => 9100,
            'paper_width' => '80',
            'is_default' => true,
        ]);

        $invoice = Invoice::factory()->create(['tenant_id' => $tenant->id]);
        $invoice->items()->create(['description' => 'Thing', 'qty' => 1, 'price' => 10, 'total' => 10]);

        // directly call job handler (simulate queue worker)
        $job = new SendThermalPrintJob($invoice, $printer);
        $job->handle(app(\App\Services\Printer\PrinterServiceInterface::class));

        // check storage file exists
        $files = \Illuminate\Support\Facades\Storage::disk('local')->files('printer-outputs');
        $this->assertNotEmpty($files);
    }
}
