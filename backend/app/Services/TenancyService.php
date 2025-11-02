<?php

namespace App\Services;

use App\Models\Tenant;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class TenancyService
{
    protected ?Tenant $currentTenant = null;

    /**
     * Initialize tenant context
     */
    public function initialize(Tenant $tenant): void
    {
        $this->currentTenant = $tenant;

        // Set tenant database connection
        $this->setTenantConnection($tenant);

        // Set tenant-specific configurations
        $this->configureTenant($tenant);
    }

    /**
     * Set tenant database connection
     */
    protected function setTenantConnection(Tenant $tenant): void
    {
        $databaseName = $tenant->getDatabaseName();

        Config::set('database.connections.tenant.database', $databaseName);

        // Purge and reconnect
        DB::purge('tenant');
        DB::reconnect('tenant');
    }

    /**
     * Configure tenant-specific settings
     */
    protected function configureTenant(Tenant $tenant): void
    {
        // Set tenant-specific storage path
        $storagePath = config('tenancy.storage_path') . '/' . $tenant->id;
        Config::set('filesystems.disks.tenant', [
            'driver' => 'local',
            'root' => $storagePath,
        ]);

        // Apply tenant settings
        if ($tenant->settings) {
            foreach ($tenant->settings as $key => $value) {
                Config::set("tenant.{$key}", $value);
            }
        }
    }

    /**
     * Get current tenant
     */
    public function getCurrentTenant(): ?Tenant
    {
        return $this->currentTenant;
    }

    /**
     * Create a new tenant with database
     */
    public function createTenant(array $data): Tenant
    {
        $tenant = Tenant::create($data);

        // Create tenant database
        $this->createTenantDatabase($tenant);

        // Run tenant migrations
        $this->runTenantMigrations($tenant);

        return $tenant;
    }

    /**
     * Create tenant database
     */
    protected function createTenantDatabase(Tenant $tenant): void
    {
        $databaseName = $tenant->getDatabaseName();
        
        DB::statement("CREATE DATABASE IF NOT EXISTS `{$databaseName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    }

    /**
     * Run tenant migrations
     */
    protected function runTenantMigrations(Tenant $tenant): void
    {
        $this->initialize($tenant);

        // Run migrations for tenant database
        \Artisan::call('migrate', [
            '--database' => 'tenant',
            '--path' => 'database/migrations/tenant',
            '--force' => true,
        ]);
    }

    /**
     * Delete tenant and its database
     */
    public function deleteTenant(Tenant $tenant): void
    {
        $databaseName = $tenant->getDatabaseName();

        // Drop tenant database
        DB::statement("DROP DATABASE IF EXISTS `{$databaseName}`");

        // Delete tenant record
        $tenant->forceDelete();
    }
}
