<?php

namespace Tests\Feature;

use App\Jobs\SendThermalPrintJob;
use App\Models\Invoice;
use App\Models\Printer;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class InvoicePrintActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_print_endpoint_dispatches_job_when_default_printer_exists()
    {
        Queue::fake();

        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $printer = Printer::create([
            'tenant_id' => $tenant->id,
            'name' => 'ACME',
            'driver' => 'fake',
            'host' => '127.0.0.1',
            'port' => 9100,
            'is_default' => true,
        ]);

        $invoice = Invoice::factory()->create(['tenant_id' => $tenant->id]);

        $this->actingAs($user)
            ->post(route('invoice.print', $invoice))
            ->assertRedirect()
            ->assertSessionHas('status');

        Queue::assertPushed(SendThermalPrintJob::class, function ($job) use ($invoice, $printer) {
            return $job->invoice->id === $invoice->id && $job->printer->id === $printer->id;
        });
    }
}
