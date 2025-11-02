<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Services\TenancyService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TenantMiddleware
{
    protected $tenancyService;

    public function __construct(TenancyService $tenancyService)
    {
        $this->tenancyService = $tenancyService;
    }

    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        
        // Extract subdomain or domain
        $tenant = $this->identifyTenant($host);

        if (!$tenant) {
            return response()->json([
                'error' => 'Tenant not found',
                'message' => 'No store found for this domain'
            ], 404);
        }

        if (!$tenant->isActive()) {
            return response()->json([
                'error' => 'Store inactive',
                'message' => 'This store is currently inactive'
            ], 403);
        }

        // Initialize tenant context
        $this->tenancyService->initialize($tenant);

        // Add tenant to request
        $request->merge(['tenant' => $tenant]);

        return $next($request);
    }

    protected function identifyTenant(string $host): ?Tenant
    {
        // Check for custom domain first
        $tenant = Tenant::where('domain', $host)->first();

        if ($tenant) {
            return $tenant;
        }

        // Extract subdomain
        $parts = explode('.', $host);
        
        if (count($parts) >= 2) {
            $subdomain = $parts[0];
            
            // Skip central domains
            if (!in_array($subdomain, config('tenancy.central_domains', []))) {
                return Tenant::where('subdomain', $subdomain)->first();
            }
        }

        return null;
    }
}
