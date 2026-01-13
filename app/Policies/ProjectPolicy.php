<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    /**
     * Determine if the user can view any projects.
     */
    public function viewAny(User $user): bool
    {
        return true; // Tenant scope handles filtering
    }

    /**
     * Determine if the user can view the project.
     */
    public function view(User $user, Project $project): bool
    {
        // User must belong to the same tenant
        return $user->tenants()->where('tenant_id', $project->tenant_id)->exists();
    }

    /**
     * Determine if the user can create projects.
     */
    public function create(User $user): bool
    {
        // Only admins and managers can create projects
        return $user->tenants()
            ->wherePivotIn('role', ['admin', 'manager'])
            ->exists();
    }

    /**
     * Determine if the user can update the project.
     */
    public function update(User $user, Project $project): bool
    {
        // User must belong to the same tenant and be admin/manager
        $tenantUser = $user->tenants()
            ->where('tenant_id', $project->tenant_id)
            ->first();

        if (!$tenantUser) {
            return false;
        }

        return in_array($tenantUser->pivot->role, ['admin', 'manager']);
    }

    /**
     * Determine if the user can delete the project.
     */
    public function delete(User $user, Project $project): bool
    {
        // Only admins can delete projects
        $tenantUser = $user->tenants()
            ->where('tenant_id', $project->tenant_id)
            ->first();

        if (!$tenantUser) {
            return false;
        }

        return $tenantUser->pivot->role === 'admin';
    }
}
