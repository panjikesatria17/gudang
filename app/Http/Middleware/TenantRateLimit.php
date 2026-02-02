<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;

class TenantRateLimit
{
    public function handle(Request $request, Closure $next, $maxAttempts = 60, $decay = 1)
    {
        $key = $this->resolveRequestSignature($request);

        if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
            abort(429, 'Too many requests');
        }

        RateLimiter::hit($key, $decay * 60);

        return $next($request);
    }

    protected function resolveRequestSignature(Request $request): string
    {
        $tenant = app()->bound('currentTenant') ? app('currentTenant')->id : 'guest';
        return sha1($tenant . '|' . $request->ip());
    }
}
