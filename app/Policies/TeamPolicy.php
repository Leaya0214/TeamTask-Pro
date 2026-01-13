<?php

namespace App\Policies;

use App\Models\Team;
use App\Models\User;

class TeamPolicy
{
    /**
     * Determine if the user can view any teams.
     */
    public function viewAny(User $user): bool
    {
        return true; // Tenant scope handles filtering
    }

    /**
     * Determine if the user can view the team.
     */
    public function view(User $user, Team $team): bool
    {
        // User must belong to the same tenant
        return $user->tenants()->where('tenant_id', $team->tenant_id)->exists();
    }

    /**
     * Determine if the user can create teams.
     */
    public function create(User $user): bool
    {
        // Only admins and managers can create teams
        return $user->tenants()
            ->wherePivotIn('role', ['admin', 'manager'])
            ->exists();
    }

    /**
     * Determine if the user can update the team.
     */
    public function update(User $user, Team $team): bool
    {
        // User must belong to the same tenant and be admin/manager or team lead
        $tenantUser = $user->tenants()
            ->where('tenant_id', $team->tenant_id)
            ->first();

        if (!$tenantUser) {
            return false;
        }

        // Check if admin/manager
        if (in_array($tenantUser->pivot->role, ['admin', 'manager'])) {
            return true;
        }

        // Check if team lead
        return $user->teams()
            ->where('team_id', $team->id)
            ->wherePivot('role', 'lead')
            ->exists();
    }

    /**
     * Determine if the user can delete the team.
     */
    public function delete(User $user, Team $team): bool
    {
        // Only admins can delete teams
        $tenantUser = $user->tenants()
            ->where('tenant_id', $team->tenant_id)
            ->first();

        if (!$tenantUser) {
            return false;
        }

        return $tenantUser->pivot->role === 'admin';
    }

    /**
     * Determine if the user can manage team members.
     */
    public function manageMembers(User $user, Team $team): bool
    {
        // Same as update permission
        return $this->update($user, $team);
    }
}
