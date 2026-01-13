<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Tenant;
use App\Models\TenantUser;
use App\Models\Task;
use App\Models\Project;
use App\Models\Team;
use App\Models\Label;
use Illuminate\Foundation\Testing\RefreshDatabase;

class BulkOperationsTest extends TestCase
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
    public function can_bulk_update_tasks()
    {
        $tasks = Task::factory()->count(3)->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
            'status' => 'todo',
        ]);

        $taskIds = $tasks->pluck('id')->toArray();

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
            'X-Tenant-ID' => $this->tenant->id,
        ])->postJson('/api/tasks/bulk-update', [
            'task_ids' => $taskIds,
            'updates' => [
                'status' => 'done',
                'priority' => 'low',
            ],
        ]);

        $response->assertStatus(200)
            ->assertJson(['updated_count' => 3]);

        foreach ($taskIds as $taskId) {
            $this->assertDatabaseHas('tasks', [
                'id' => $taskId,
                'status' => 'done',
                'priority' => 'low',
            ]);
        }
    }

    /** @test */
    public function can_bulk_delete_tasks()
    {
        $tasks = Task::factory()->count(3)->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
        ]);

        $taskIds = $tasks->pluck('id')->toArray();

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
            'X-Tenant-ID' => $this->tenant->id,
        ])->postJson('/api/tasks/bulk-delete', [
            'task_ids' => $taskIds,
        ]);

        $response->assertStatus(200)
            ->assertJson(['deleted_count' => 3]);

        foreach ($taskIds as $taskId) {
            $this->assertDatabaseMissing('tasks', ['id' => $taskId]);
        }
    }

    /** @test */
    public function can_bulk_assign_tasks()
    {
        $assignee = User::factory()->create();
        TenantUser::create([
            'tenant_id' => $this->tenant->id,
            'user_id' => $assignee->id,
            'role' => 'member',
        ]);

        $tasks = Task::factory()->count(3)->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
            'assigned_to' => null,
        ]);

        $taskIds = $tasks->pluck('id')->toArray();

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
            'X-Tenant-ID' => $this->tenant->id,
        ])->postJson('/api/tasks/bulk-assign', [
            'task_ids' => $taskIds,
            'assigned_to' => $assignee->id,
        ]);

        $response->assertStatus(200)
            ->assertJson(['updated_count' => 3]);

        foreach ($taskIds as $taskId) {
            $this->assertDatabaseHas('tasks', [
                'id' => $taskId,
                'assigned_to' => $assignee->id,
            ]);
        }
    }

    /** @test */
    public function can_bulk_add_labels()
    {
        $labels = Label::factory()->count(2)->create([
            'tenant_id' => $this->tenant->id,
        ]);

        $tasks = Task::factory()->count(3)->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
        ]);

        $taskIds = $tasks->pluck('id')->toArray();
        $labelIds = $labels->pluck('id')->toArray();

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
            'X-Tenant-ID' => $this->tenant->id,
        ])->postJson('/api/tasks/bulk-add-labels', [
            'task_ids' => $taskIds,
            'label_ids' => $labelIds,
        ]);

        $response->assertStatus(200)
            ->assertJson(['updated_count' => 3]);

        foreach ($tasks as $task) {
            $this->assertEquals(2, $task->labels()->count());
        }
    }
}
