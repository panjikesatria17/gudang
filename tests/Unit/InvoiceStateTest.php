<?php

namespace Tests\Unit;

use App\Models\Invoice;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceStateTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_finance_can_issue_invoice()
    {
        $tenant = Tenant::factory()->create();
        $finance = User::factory()->create(['tenant_id' => $tenant->id]);
        $role = Role::factory()->create(['name' => 'finance']);
        $role->users()->attach($finance->id, ['tenant_id' => $tenant->id]);

        $invoice = Invoice::factory()->create(['tenant_id' => $tenant->id, 'status' => 'DRAFT']);

        $this->assertTrue($invoice->canTransition('ISSUED', $finance));
        $this->assertTrue($invoice->transition('ISSUED', $finance));
        $this->assertEquals('ISSUED', $invoice->fresh()->status);
    }

    public function test_non_finance_cannot_issue()
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $invoice = Invoice::factory()->create(['tenant_id' => $tenant->id, 'status' => 'DRAFT']);

        $this->assertFalse($invoice->canTransition('ISSUED', $user));
        $this->assertFalse($invoice->transition('ISSUED', $user));
    }
}
