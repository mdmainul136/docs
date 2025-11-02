<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Tenant Model
    |--------------------------------------------------------------------------
    |
    | The tenant model to use for tenancy operations.
    |
    */
    'tenant_model' => App\Models\Tenant::class,

    /*
    |--------------------------------------------------------------------------
    | Tenant Database Connection
    |--------------------------------------------------------------------------
    |
    | The database connection to use for tenant databases.
    |
    */
    'tenant_connection' => 'tenant',

    /*
    |--------------------------------------------------------------------------
    | Central Domains
    |--------------------------------------------------------------------------
    |
    | Domains that should not be treated as tenant domains.
    |
    */
    'central_domains' => [
        'localhost',
        '127.0.0.1',
    ],

    /*
    |--------------------------------------------------------------------------
    | Tenant Database Prefix
    |--------------------------------------------------------------------------
    |
    | Prefix for tenant database names.
    |
    */
    'database_prefix' => 'tenant_',

    /*
    |--------------------------------------------------------------------------
    | Tenant Storage Path
    |--------------------------------------------------------------------------
    |
    | Path for tenant-specific file storage.
    |
    */
    'storage_path' => storage_path('app/tenants'),
];
