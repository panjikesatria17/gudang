<?php

namespace Tests\Feature;

use App\Models\Invoice;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoicePolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_finance_can_create_invoice()
    {
        $tenant = Tenant::factory()->create();
        $finance = User::factory()->create(['tenant_id' => $tenant->id]);
        $other = User::factory()->create(['tenant_id' => $tenant->id]);

        $role = Role::factory()->create(['name' => 'finance']);
        $role->users()->attach($finance->id, ['tenant_id' => $tenant->id]);

        $this->assertTrue($finance->can('create', Invoice::class));
        $this->assertFalse($other->can('create', Invoice::class));
    }
}
