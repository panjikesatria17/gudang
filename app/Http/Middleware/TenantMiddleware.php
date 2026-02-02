<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;

class TenantMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Resolve tenant by host or by header X-Tenant
        $host = $request->getHost();
        $domain = $request->header('X-Tenant-Domain') ?? $host;

        $tenant = Tenant::where('domain', $domain)->first();

        // If not found, avoid exposing data — set null
        app()->instance('currentTenant', $tenant);

        return $next($request);
    }
}
