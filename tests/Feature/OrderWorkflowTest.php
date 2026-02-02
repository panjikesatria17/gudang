<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_cabang_can_create_and_submit_and_superadmin_can_approve()
    {
        $tenant = Tenant::factory()->create();

        $adminCabang = User::factory()->create(['tenant_id' => $tenant->id]);
        $superAdmin = User::factory()->create(['tenant_id' => $tenant->id]);

        $roleAdmin = Role::factory()->create(['name' => config('roles.tenant.admin_cabang')]);
        $roleSuper = Role::factory()->create(['name' => config('roles.tenant.super_admin')]);

        $roleAdmin->users()->attach($adminCabang->id, ['tenant_id' => $tenant->id]);
        $roleSuper->users()->attach($superAdmin->id, ['tenant_id' => $tenant->id]);

        $order = Order::factory()->create(['tenant_id' => $tenant->id, 'created_by' => $adminCabang->id]);

        // Admin cabang can submit
        $this->assertTrue($order->canTransition('SUBMITTED', $adminCabang));
        $this->assertTrue($order->transition('SUBMITTED', $adminCabang));
        $this->assertEquals('SUBMITTED', $order->fresh()->status);

        // Super admin can approve
        $this->assertTrue($order->canTransition('APPROVED_PUSAT', $superAdmin));
        $this->assertTrue($order->transition('APPROVED_PUSAT', $superAdmin));
        $this->assertEquals('APPROVED_PUSAT', $order->fresh()->status);
    }
}
