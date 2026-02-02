<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderUIWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_order_and_submit_via_http()
    {
        $tenant = Tenant::factory()->create();

        $admin = User::factory()->create(['tenant_id' => $tenant->id]);
        $role = Role::factory()->create(['name' => config('roles.tenant.admin_cabang')]);
        $role->users()->attach($admin->id, ['tenant_id' => $tenant->id]);

        $this->actingAs($admin);

        $res = $this->post('/orders', [
            'order_number' => 'ORD-1001',
            'total' => 500,
        ]);

        $res->assertStatus(302);
        $res->assertSessionDoesntHaveErrors();

        $order = Order::where('order_number', 'ORD-1001')->first();
        $this->assertNotNull($order);

        // submit via transition route
        $res2 = $this->post('/orders/'.$order->id.'/transition', ['to' => 'SUBMITTED']);
        $this->assertEquals(302, $res2->status());

        $this->assertEquals('SUBMITTED', $order->fresh()->status);
    }
}
