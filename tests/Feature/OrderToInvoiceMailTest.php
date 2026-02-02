<?php

namespace Tests\Feature;

use App\Mail\InvoiceIssuedMail;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OrderToInvoiceMailTest extends TestCase
{
    use RefreshDatabase;

    public function test_mail_sent_when_order_invoiced()
    {
        Mail::fake();

        $tenant = Tenant::factory()->create();

        $finance = User::factory()->create(['tenant_id' => $tenant->id, 'email' => 'finance@acme.test']);
        $role = Role::factory()->create(['name' => config('roles.tenant.finance')]);
        $role->users()->attach($finance->id, ['tenant_id' => $tenant->id]);

        $order = Order::factory()->create(['tenant_id' => $tenant->id, 'status' => 'APPROVED_PUSAT']);

        OrderItem::factory()->create(['order_id' => $order->id, 'description' => 'Item 1', 'qty' => 2, 'price' => 500, 'total' => 1000]);

        // Finance transitions to INVOICED
        $this->assertTrue($order->canTransition('INVOICED', $finance));
        $this->assertTrue($order->transition('INVOICED', $finance));

        Mail::assertSent(InvoiceIssuedMail::class, function ($mail) use ($finance) {
            return $mail->hasTo('finance@acme.test');
        });
    }
}
