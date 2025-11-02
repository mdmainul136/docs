<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Services\TenancyService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TenantController extends Controller
{
    protected $tenancyService;

    public function __construct(TenancyService $tenancyService)
    {
        $this->tenancyService = $tenancyService;
    }

    public function index()
    {
        $tenants = Tenant::paginate(15);
        return response()->json($tenants);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'subdomain' => 'required|string|unique:tenants,subdomain|alpha_dash',
            'email' => 'required|email|unique:tenants,email',
            'domain' => 'nullable|string|unique:tenants,domain',
            'plan' => 'nullable|string',
        ]);

        $validated['database'] = config('tenancy.database_prefix') . Str::slug($validated['subdomain']);

        $tenant = $this->tenancyService->createTenant($validated);

        return response()->json([
            'message' => 'Tenant created successfully',
            'tenant' => $tenant
        ], 201);
    }

    public function show(Tenant $tenant)
    {
        return response()->json($tenant);
    }

    public function update(Request $request, Tenant $tenant)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|unique:tenants,email,' . $tenant->id,
            'domain' => 'nullable|string|unique:tenants,domain,' . $tenant->id,
            'plan' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
            'settings' => 'nullable|array',
        ]);

        $tenant->update($validated);

        return response()->json([
            'message' => 'Tenant updated successfully',
            'tenant' => $tenant
        ]);
    }

    public function destroy(Tenant $tenant)
    {
        $this->tenancyService->deleteTenant($tenant);

        return response()->json([
            'message' => 'Tenant deleted successfully'
        ]);
    }
}
