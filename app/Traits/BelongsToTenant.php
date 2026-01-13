<?php

namespace App\Traits;

use App\Models\Scopes\TenantScope;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToTenant
{
    /**
     * Boot the trait and apply the global scope.
     */
    protected static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenantScope());

        // Automatically set tenant_id when creating a new model
        static::creating(function ($model) {
            if (!$model->tenant_id && auth()->check()) {
                $tenantId = static::getCurrentTenantId();
                if ($tenantId) {
                    $model->tenant_id = $tenantId;
                }
            }
        });
    }

    /**
     * Get the tenant that owns the model.
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get the current tenant ID.
     */
    protected static function getCurrentTenantId(): ?int
    {
        if (!auth()->check()) {
            return null;
        }

        $user = auth()->user();
        
        if (property_exists($user, 'current_tenant_id') && $user->current_tenant_id) {
            return $user->current_tenant_id;
        }

        $tenantUser = $user->tenantUsers()->first();
        
        return $tenantUser ? $tenantUser->tenant_id : null;
    }

    /**
     * Scope a query to exclude the global tenant scope.
     * Use with caution - only for admin/system operations.
     */
    public function scopeWithoutTenantScope($query)
    {
        return $query->withoutGlobalScope(TenantScope::class);
    }
}
