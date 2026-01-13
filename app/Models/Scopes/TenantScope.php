<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class TenantScope implements Scope
{
    /**
     * Apply the scope to a given Eloquent query builder.
     */
    public function apply(Builder $builder, Model $model): void
    {
        // Get the current tenant ID from the authenticated user
        $tenantId = $this->getCurrentTenantId();

        if ($tenantId) {
            $builder->where($model->getTable() . '.tenant_id', $tenantId);
        }
    }

    /**
     * Get the current tenant ID from the authenticated user.
     */
    protected function getCurrentTenantId(): ?int
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return null;
        }

        // Get tenant_id from the user's current tenant relationship
        // This assumes the user has a current_tenant_id or similar
        $user = auth()->user();
        
        // If user has a current_tenant_id attribute (you may need to add this)
        if (property_exists($user, 'current_tenant_id') && $user->current_tenant_id) {
            return $user->current_tenant_id;
        }

        // Fallback: Get the first tenant the user belongs to
        // This is a simple approach - you may want to implement tenant switching
        $tenantUser = $user->tenantUsers()->first();
        
        return $tenantUser ? $tenantUser->tenant_id : null;
    }
}
