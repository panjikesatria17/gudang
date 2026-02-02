<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_with_role_can_pass_middleware()
    {
        $tenant = Tenant::factory()->create(['domain' => 'acme.test']);
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $role = Role::factory()->create(['name' => 'Admin']);
        $role->users()->attach($user->id, ['tenant_id' => $tenant->id]);

        $this->actingAs($user);

        $request = \Illuminate\Http\Request::create('/', 'GET');
        $request->setUserResolver(function () use ($user) {
            return $user;
        });

        // set tenant context
        app()->instance('currentTenant', $tenant);

        // call middleware directly
        $middleware = new \App\Http\Middleware\RoleMiddleware();

        $response = $middleware->handle($request, function ($req) {
            return response('ok');
        }, 'Admin');

        $this->assertEquals('ok', $response->getContent());
    }

    public function test_user_without_role_gets_forbidden()
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $middleware = new \App\Http\Middleware\RoleMiddleware();

        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);

        $middleware->handle(request(), function ($req) {
            return response('ok');
        }, 'Admin');
    }
}
