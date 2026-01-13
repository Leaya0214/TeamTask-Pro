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

class TaskSearchTest extends TestCase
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
    public function can_search_tasks_by_text()
    {
        Task::factory()->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
            'title' => 'Build login feature',
        ]);

        Task::factory()->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
            'title' => 'Create dashboard',
        ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
            'X-Tenant-ID' => $this->tenant->id,
        ])->getJson('/api/tasks/search?q=login');

        $response->assertStatus(200);
        $data = $response->json('data');
        
        $this->assertCount(1, $data);
        $this->assertStringContainsString('login', strtolower($data[0]['title']));
    }

    /** @test */
    public function can_filter_tasks_by_multiple_criteria()
    {
        Task::factory()->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
            'status' => 'in_progress',
            'priority' => 'high',
        ]);

        Task::factory()->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
            'status' => 'todo',
            'priority' => 'low',
        ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
            'X-Tenant-ID' => $this->tenant->id,
        ])->getJson('/api/tasks/search?status=in_progress&priority=high');

        $response->assertStatus(200);
        $data = $response->json('data');
        
        $this->assertCount(1, $data);
        $this->assertEquals('in_progress', $data[0]['status']);
        $this->assertEquals('high', $data[0]['priority']);
    }

    /** @test */
    public function can_get_overdue_tasks()
    {
        Task::factory()->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
            'due_date' => now()->subDays(5),
            'status' => 'todo',
        ]);

        Task::factory()->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
            'due_date' => now()->addDays(5),
            'status' => 'todo',
        ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
            'X-Tenant-ID' => $this->tenant->id,
        ])->getJson('/api/tasks/overdue');

        $response->assertStatus(200);
        $data = $response->json('data');
        
        $this->assertCount(1, $data);
    }

    /** @test */
    public function can_get_my_assigned_tasks()
    {
        Task::factory()->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
            'assigned_to' => $this->user->id,
        ]);

        $otherUser = User::factory()->create();
        Task::factory()->create([
            'tenant_id' => $this->tenant->id,
            'project_id' => $this->project->id,
            'assigned_to' => $otherUser->id,
        ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
            'X-Tenant-ID' => $this->tenant->id,
        ])->getJson('/api/tasks/my-tasks');

        $response->assertStatus(200);
        $data = $response->json('data');
        
        $this->assertCount(1, $data);
        $this->assertEquals($this->user->id, $data[0]['assigned_to']);
    }
}
