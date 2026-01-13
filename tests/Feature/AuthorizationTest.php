<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Tenant;
use App\Models\TenantUser;
use App\Models\Task;
use App\Models\Project;
use App\Models\Team;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function admin_can_delete_any_task()
    {
        $tenant = Tenant::factory()->create();
        $admin = User::factory()->create();
        $member = User::factory()->create();

        TenantUser::create(['tenant_id' => $tenant->id, 'user_id' => $admin->id, 'role' => 'admin']);
        TenantUser::create(['tenant_id' => $tenant->id, 'user_id' => $member->id, 'role' => 'member']);

        $team = Team::factory()->create(['tenant_id' => $tenant->id]);
        $project = Project::factory()->create(['tenant_id' => $tenant->id, 'team_id' => $team->id]);

        $task = Task::factory()->create([
            'tenant_id' => $tenant->id,
            'project_id' => $project->id,
            'created_by' => $member->id,
        ]);

        $token = $admin->createToken('test')->plainTextToken;
        $admin->current_tenant_id = $tenant->id;

        $response = $this->withHeaders([
            'Authorization' => "Bearer $token",
            'X-Tenant-ID' => $tenant->id,
        ])->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(200);
    }

    /** @test */
    public function member_can_only_delete_own_tasks()
    {
        $tenant = Tenant::factory()->create();
        $member1 = User::factory()->create();
        $member2 = User::factory()->create();

        TenantUser::create(['tenant_id' => $tenant->id, 'user_id' => $member1->id, 'role' => 'member']);
        TenantUser::create(['tenant_id' => $tenant->id, 'user_id' => $member2->id, 'role' => 'member']);

        $team = Team::factory()->create(['tenant_id' => $tenant->id]);
        $project = Project::factory()->create(['tenant_id' => $tenant->id, 'team_id' => $team->id]);

        $task = Task::factory()->create([
            'tenant_id' => $tenant->id,
            'project_id' => $project->id,
            'created_by' => $member1->id,
        ]);

        $token = $member2->createToken('test')->plainTextToken;
        $member2->current_tenant_id = $tenant->id;

        $response = $this->withHeaders([
            'Authorization' => "Bearer $token",
            'X-Tenant-ID' => $tenant->id,
        ])->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(403);
    }

    /** @test */
    public function only_admin_and_manager_can_create_projects()
    {
        $tenant = Tenant::factory()->create();
        $member = User::factory()->create();

        TenantUser::create(['tenant_id' => $tenant->id, 'user_id' => $member->id, 'role' => 'member']);

        $team = Team::factory()->create(['tenant_id' => $tenant->id]);

        $token = $member->createToken('test')->plainTextToken;
        $member->current_tenant_id = $tenant->id;

        $response = $this->withHeaders([
            'Authorization' => "Bearer $token",
            'X-Tenant-ID' => $tenant->id,
        ])->postJson('/api/projects', [
            'team_id' => $team->id,
            'name' => 'New Project',
        ]);

        $response->assertStatus(403);
    }

    /** @test */
    public function manager_can_create_projects()
    {
        $tenant = Tenant::factory()->create();
        $manager = User::factory()->create();

        TenantUser::create(['tenant_id' => $tenant->id, 'user_id' => $manager->id, 'role' => 'manager']);

        $team = Team::factory()->create(['tenant_id' => $tenant->id]);

        $token = $manager->createToken('test')->plainTextToken;
        $manager->current_tenant_id = $tenant->id;

        $response = $this->withHeaders([
            'Authorization' => "Bearer $token",
            'X-Tenant-ID' => $tenant->id,
        ])->postJson('/api/projects', [
            'team_id' => $team->id,
            'name' => 'New Project',
        ]);

        $response->assertStatus(201);
    }
}
