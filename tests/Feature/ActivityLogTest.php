<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Invoice;
use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_activity_logged_on_invoice_transition()
    {
        $tenant = Tenant::factory()->create();
        $finance = User::factory()->create(['tenant_id' => $tenant->id]);
        $role = Role::factory()->create(['name' => config('roles.tenant.finance')]);
        $role->users()->attach($finance->id, ['tenant_id' => $tenant->id]);

        $invoice = Invoice::factory()->create(['tenant_id' => $tenant->id, 'status' => 'DRAFT']);

        $this->assertTrue($invoice->transition('ISSUED', $finance));

        $log = ActivityLog::where('action','invoice.transition')->where('subject_id',$invoice->id)->first();

        $this->assertNotNull($log);
        $this->assertEquals($tenant->id, $log->tenant_id);
    }
}
