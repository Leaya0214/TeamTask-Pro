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

class TaskApiTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $tenant;
    protected $token;
    protected $project;

    protected function setUp(): void
    {
        parent::setUp();

        $this->tenant = Tenant::factory()->create();
        $this->user = User::factory()->create();
        TenantUser::create([
            'tenant_id' => $this->tenant->id,
            'user_id' => $this->user->id,
            'role' => 'admin',
        ]);

        $team = Team::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->project = Project::factory()->create([
            'tenant_id' => $this->tenant->id,
            'team_id' => $team->id,
        ]);

        $this->token = $this->user->createToken('test')->plainTextToken;
        $this->user->current_tenant_id = $this->tenant->id;
    }

    /** @test */
    public function can_list_tasks()
    {
        Task::factory()->count(3)->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
        ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
            'X-Tenant-ID' => $this->tenant->id,
        ])->getJson('/api/tasks');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'title', 'status', 'priority', 'project', 'assignee'],
                ],
            ]);
    }

    /** @test */
    public function can_create_task()
    {
        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
            'X-Tenant-ID' => $this->tenant->id,
        ])->postJson('/api/tasks', [
            'project_id' => $this->project->id,
            'title' => 'New Task',
            'description' => 'Task description',
            'status' => 'todo',
            'priority' => 'high',
        ]);

        $response->assertStatus(201)
            ->assertJsonFragment(['title' => 'New Task']);

        $this->assertDatabaseHas('tasks', [
            'title' => 'New Task',
            'tenant_id' => $this->tenant->id,
            'created_by' => $this->user->id,
        ]);
    }

    /** @test */
    public function can_update_task()
    {
        $task = Task::factory()->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
            'title' => 'Original Title',
        ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
            'X-Tenant-ID' => $this->tenant->id,
        ])->putJson("/api/tasks/{$task->id}", [
            'title' => 'Updated Title',
            'status' => 'in_progress',
        ]);

        $response->assertStatus(200)
            ->assertJsonFragment(['title' => 'Updated Title']);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated Title',
            'status' => 'in_progress',
        ]);
    }

    /** @test */
    public function can_delete_task()
    {
        $task = Task::factory()->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
            'created_by' => $this->user->id,
        ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
            'X-Tenant-ID' => $this->tenant->id,
        ])->deleteJson("/api/tasks/{$task->id}");

        $response->assertStatus(200);

        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    /** @test */
    public function can_filter_tasks_by_status()
    {
        Task::factory()->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
            'status' => 'todo',
        ]);

        Task::factory()->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
            'status' => 'done',
        ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
            'X-Tenant-ID' => $this->tenant->id,
        ])->getJson('/api/tasks?status=todo');

        $response->assertStatus(200);
        $data = $response->json('data');
        
        $this->assertCount(1, $data);
        $this->assertEquals('todo', $data[0]['status']);
    }

    /** @test */
    public function validation_fails_for_invalid_task_data()
    {
        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
            'X-Tenant-ID' => $this->tenant->id,
        ])->postJson('/api/tasks', [
            'project_id' => 999999, // Non-existent project
            'title' => '',  // Empty title
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['project_id', 'title']);
    }
}
