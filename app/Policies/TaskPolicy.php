<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    /**
     * Determine if the user can view any tasks.
     */
    public function viewAny(User $user): bool
    {
        return true; // Tenant scope handles filtering
    }

    /**
     * Determine if the user can view the task.
     */
    public function view(User $user, Task $task): bool
    {
        // User must belong to the same tenant
        return $user->tenants()->where('tenant_id', $task->tenant_id)->exists();
    }

    /**
     * Determine if the user can create tasks.
     */
    public function create(User $user): bool
    {
        // Any authenticated user can create tasks
        return true;
    }

    /**
     * Determine if the user can update the task.
     */
    public function update(User $user, Task $task): bool
    {
        // User must belong to the same tenant
        return $user->tenants()->where('tenant_id', $task->tenant_id)->exists();
    }

    /**
     * Determine if the user can delete the task.
     */
    public function delete(User $user, Task $task): bool
    {
        // User must belong to the same tenant and be the creator or have admin role
        $tenantUser = $user->tenants()
            ->where('tenant_id', $task->tenant_id)
            ->first();

        if (!$tenantUser) {
            return false;
        }

        // Allow if user is admin or the task creator
        return $tenantUser->pivot->role === 'admin' || $task->created_by === $user->id;
    }
}
