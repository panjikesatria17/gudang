<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_invoice_views_standard_matrix_thermal()
    {
        $tenant = Tenant::factory()->create(['company_name' => 'Acme', 'domain' => 'acme.local']);

        $invoice = Invoice::factory()->create([
            'tenant_id' => $tenant->id,
            'invoice_number' => 'INV-1001',
            'total' => 1000.00,
            'status' => 'DRAFT',
        ]);

        InvoiceItem::factory()->create([
            'invoice_id' => $invoice->id,
            'description' => 'Produk A',
            'qty' => 2,
            'price' => 500,
            'total' => 1000,
        ]);

        // ensure tenant context to allow global scope to find invoice
        app()->instance('currentTenant', $tenant);

        $res1 = $this->get('/invoice/' . $invoice->id . '?view=standard');
        $res1->assertStatus(200);
        $res1->assertSee('Invoice #INV-1001');

        $res2 = $this->get('/invoice/' . $invoice->id . '?view=matrix');
        $res2->assertStatus(200);
        $res2->assertSee('Produk A');

        $res3 = $this->get('/invoice/' . $invoice->id . '?view=thermal');
        $res3->assertStatus(200);
        $res3->assertSee('Total:');
    }
}
