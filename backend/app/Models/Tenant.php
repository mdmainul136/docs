<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tenant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'domain',
        'subdomain',
        'database',
        'email',
        'plan',
        'is_active',
        'settings',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'settings' => 'array',
    ];

    /**
     * Get the database name for this tenant
     */
    public function getDatabaseName(): string
    {
        return $this->database ?? config('tenancy.database_prefix') . $this->id;
    }

    /**
     * Get the full domain for this tenant
     */
    public function getFullDomain(): string
    {
        if ($this->domain) {
            return $this->domain;
        }
        
        return $this->subdomain . '.' . config('app.url');
    }

    /**
     * Check if tenant is active
     */
    public function isActive(): bool
    {
        return $this->is_active;
    }
}
