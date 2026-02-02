<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardSidebarTest extends TestCase
{
    use RefreshDatabase;

    public function test_sidebar_shows_links_based_on_role()
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $role = Role::factory()->create(['name' => config('roles.tenant.finance')]);
        $role->users()->attach($user->id, ['tenant_id' => $tenant->id]);

        $this->actingAs($user);

        $res = $this->get('/dashboard');

        $res->assertSee('Invoice');
    }
}
