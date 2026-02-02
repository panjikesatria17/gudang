<?php

namespace Tests\Feature;

use App\Http\Middleware\TenantRateLimit;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class RateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_rate_limit_expires_after_limit()
    {
        $middleware = new TenantRateLimit();
        $request = \Illuminate\Http\Request::create('/', 'GET');

        // Hit the limiter 3 times but maxAttempts set to 2 for test
        $middleware->handle($request, function ($req) { return response('ok'); }, 2, 1);
        $middleware->handle($request, function ($req) { return response('ok'); }, 2, 1);

        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        $middleware->handle($request, function ($req) { return response('ok'); }, 2, 1);
    }
}
