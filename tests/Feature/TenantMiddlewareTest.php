<?php

namespace Tests\Feature;

use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class TenantMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_middleware_sets_current_tenant_by_header()
    {
        $tenant = Tenant::factory()->create(['domain' => 'acme.test']);

        $request = Request::create('/', 'GET', [], [], [], ['HTTP_HOST' => 'localhost']);
        $request->headers->set('X-Tenant-Domain', 'acme.test');

        $middleware = new \App\Http\Middleware\TenantMiddleware();

        $response = $middleware->handle($request, function ($req) {
            return response('ok');
        });

        $this->assertNotNull(app('currentTenant'));
        $this->assertEquals($tenant->id, app('currentTenant')->id);
        $this->assertEquals('ok', $response->getContent());
    }

    public function test_middleware_sets_null_if_not_found()
    {
        $request = Request::create('/', 'GET', [], [], [], ['HTTP_HOST' => 'unknown.test']);

        $middleware = new \App\Http\Middleware\TenantMiddleware();

        $middleware->handle($request, function ($req) {
            return response('ok');
        });

        $this->assertFalse(app()->bound('currentTenant'));
    }
}
