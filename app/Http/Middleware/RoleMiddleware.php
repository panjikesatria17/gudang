<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Usage: ->middleware('role:Admin') or ->middleware('role:Admin,tenant')
     */
    public function handle(Request $request, Closure $next, $role)
    {
        $user = $request->user();
        if (!$user) {
            abort(403);
        }

        // support roles separated by | or comma
        $roles = preg_split('/\||,/', $role);
        foreach ($roles as $r) {
            $r = trim($r);
            // if tenant context exists, require role within tenant
            $tenant = app()->bound('currentTenant') ? app('currentTenant') : null;
            $tenantId = $tenant ? $tenant->id : null;

            if ($user->hasRole($r, $tenantId)) {
                return $next($request);
            }
        }

        abort(403);
    }
}
