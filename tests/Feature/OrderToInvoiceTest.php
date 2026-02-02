<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderToInvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_order_invoiced_creates_invoice_and_items()
    {
        $tenant = Tenant::factory()->create();

        $finance = User::factory()->create(['tenant_id' => $tenant->id]);
        $role = Role::factory()->create(['name' => config('roles.tenant.finance')]);
        $role->users()->attach($finance->id, ['tenant_id' => $tenant->id]);

        $order = Order::factory()->create(['tenant_id' => $tenant->id, 'status' => 'APPROVED_PUSAT']);

        OrderItem::factory()->create(['order_id' => $order->id, 'description' => 'Item 1', 'qty' => 2, 'price' => 500, 'total' => 1000]);

        // Finance transitions to INVOICED
        $this->assertTrue($order->canTransition('INVOICED', $finance));
        $this->assertTrue($order->transition('INVOICED', $finance));

        $invoice = Invoice::where('order_id', $order->id)->first();

        $this->assertNotNull($invoice);
        $this->assertEquals($order->tenant_id, $invoice->tenant_id);
        $this->assertEquals('ISSUED', $invoice->status);
        $this->assertEquals(1, $invoice->items()->count());
        $this->assertEquals(1000, $invoice->total);
    }
}
