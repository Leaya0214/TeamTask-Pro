<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetTenantContext
{
    /**
     * Handle an incoming request.
     *
     * This middleware sets the tenant context based on:
     * 1. Subdomain (e.g., acme.teamtaskpro.com)
     * 2. X-Tenant-ID header (for API requests)
     * 3. User's current tenant (from session/token)
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip tenant check for non-authenticated routes
        if (!auth()->check()) {
            return $next($request);
        }

        $user = auth()->user();
        $tenantId = null;

        // Method 1: Get tenant from subdomain
        $host = $request->getHost();
        $subdomain = explode('.', $host)[0];
        
        if ($subdomain && $subdomain !== 'www' && $subdomain !== config('app.domain')) {
            $tenant = \App\Models\Tenant::where('subdomain', $subdomain)->first();
            if ($tenant) {
                $tenantId = $tenant->id;
            }
        }

        // Method 2: Get tenant from X-Tenant-ID header (for API)
        if (!$tenantId && $request->header('X-Tenant-ID')) {
            $tenantId = $request->header('X-Tenant-ID');
        }

        // Method 3: Get tenant from user's current tenant
        if (!$tenantId && property_exists($user, 'current_tenant_id')) {
            $tenantId = $user->current_tenant_id;
        }

        // Method 4: Get first tenant user belongs to
        if (!$tenantId) {
            $tenantUser = $user->tenantUsers()->first();
            $tenantId = $tenantUser ? $tenantUser->tenant_id : null;
        }

        // Verify user has access to this tenant
        if ($tenantId) {
            $hasAccess = $user->tenantUsers()
                ->where('tenant_id', $tenantId)
                ->exists();

            if (!$hasAccess) {
                abort(403, 'You do not have access to this tenant.');
            }

            // Store tenant ID in request for easy access
            $request->merge(['tenant_id' => $tenantId]);
            
            // Optionally set on user object for easy access in models
            $user->current_tenant_id = $tenantId;
        }

        return $next($request);
    }
}
