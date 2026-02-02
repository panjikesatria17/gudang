<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoicePrintTest extends TestCase
{
    use RefreshDatabase;

    public function test_pdf_and_thermal_routes_return_ok()
    {
        $tenant = Tenant::factory()->create(['company_name' => 'Acme']);
        $invoice = Invoice::factory()->create(['tenant_id' => $tenant->id, 'invoice_number' => 'INV-123']);
        InvoiceItem::factory()->create(['invoice_id' => $invoice->id, 'description' => 'X', 'qty' => 1, 'price' => 100, 'total' => 100]);

        app()->instance('currentTenant', $tenant);

        $r1 = $this->get('/invoice/'.$invoice->id.'/pdf');
        $r1->assertStatus(200);

        $r2 = $this->get('/invoice/'.$invoice->id.'/thermal?width=58');
        $r2->assertStatus(200);
        $r2->assertSee('Invoice #INV-123');
    }
}
