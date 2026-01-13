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

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function users_can_only_see_tasks_from_their_tenant()
    {
        // Create two tenants
        $tenant1 = Tenant::factory()->create(['name' => 'Tenant 1']);
        $tenant2 = Tenant::factory()->create(['name' => 'Tenant 2']);

        // Create users for each tenant
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        TenantUser::create(['tenant_id' => $tenant1->id, 'user_id' => $user1->id, 'role' => 'admin']);
        TenantUser::create(['tenant_id' => $tenant2->id, 'user_id' => $user2->id, 'role' => 'admin']);

        // Create teams and projects for each tenant
        $team1 = Team::factory()->create(['tenant_id' => $tenant1->id]);
        $team2 = Team::factory()->create(['tenant_id' => $tenant2->id]);

        $project1 = Project::factory()->create(['tenant_id' => $tenant1->id, 'team_id' => $team1->id]);
        $project2 = Project::factory()->create(['tenant_id' => $tenant2->id, 'team_id' => $team2->id]);

        // Create tasks for each tenant
        $task1 = Task::factory()->create([
            'tenant_id' => $tenant1->id,
            'project_id' => $project1->id,
            'title' => 'Task for Tenant 1',
        ]);

        $task2 = Task::factory()->create([
            'tenant_id' => $tenant2->id,
            'project_id' => $project2->id,
            'title' => 'Task for Tenant 2',
        ]);

        // User 1 should only see tasks from Tenant 1
        $token1 = $user1->createToken('test')->plainTextToken;
        $user1->current_tenant_id = $tenant1->id;

        $response = $this->withHeader('Authorization', "Bearer $token1")
            ->withHeader('X-Tenant-ID', $tenant1->id)
            ->getJson('/api/tasks');

        $response->assertStatus(200);
        $data = $response->json('data');
        
        $this->assertCount(1, $data);
        $this->assertEquals('Task for Tenant 1', $data[0]['title']);
    }

    /** @test */
    public function user_cannot_access_another_tenants_data()
    {
        $tenant1 = Tenant::factory()->create();
        $tenant2 = Tenant::factory()->create();

        $user = User::factory()->create();
        TenantUser::create(['tenant_id' => $tenant1->id, 'user_id' => $user->id, 'role' => 'admin']);

        $team2 = Team::factory()->create(['tenant_id' => $tenant2->id]);
        $project2 = Project::factory()->create(['tenant_id' => $tenant2->id, 'team_id' => $team2->id]);
        $task2 = Task::factory()->create(['tenant_id' => $tenant2->id, 'project_id' => $project2->id]);

        $token = $user->createToken('test')->plainTextToken;

        // Try to access Tenant 2's data with Tenant 2's ID
        $response = $this->withHeader('Authorization', "Bearer $token")
            ->withHeader('X-Tenant-ID', $tenant2->id)
            ->getJson('/api/tasks');

        $response->assertStatus(403);
    }

    /** @test */
    public function creating_task_automatically_sets_tenant_id()
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create();
        TenantUser::create(['tenant_id' => $tenant->id, 'user_id' => $user->id, 'role' => 'admin']);

        $team = Team::factory()->create(['tenant_id' => $tenant->id]);
        $project = Project::factory()->create(['tenant_id' => $tenant->id, 'team_id' => $team->id]);

        $token = $user->createToken('test')->plainTextToken;
        $user->current_tenant_id = $tenant->id;

        $response = $this->withHeader('Authorization', "Bearer $token")
            ->withHeader('X-Tenant-ID', $tenant->id)
            ->postJson('/api/tasks', [
                'project_id' => $project->id,
                'title' => 'New Task',
                'status' => 'todo',
                'priority' => 'medium',
            ]);

        $response->assertStatus(201);
        
        $this->assertDatabaseHas('tasks', [
            'title' => 'New Task',
            'tenant_id' => $tenant->id,
        ]);
    }
}
