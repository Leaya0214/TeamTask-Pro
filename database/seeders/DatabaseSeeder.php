<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Attachment;
use App\Models\Comment;
use App\Models\Invoice;
use App\Models\Label;
use App\Models\Notification;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Subtask;
use App\Models\Task;
use App\Models\TaskChecklist;
use App\Models\TaskHistory;
use App\Models\TaskStatus;
use App\Models\Team;
use App\Models\Tenant;
use App\Models\TimeTracking;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting comprehensive database seeding...');

        // ============================================
        // 1. CREATE SUBSCRIPTION PLANS (Global)
        // ============================================
        $this->command->info('📋 Creating subscription plans...');
        $starterPlan = SubscriptionPlan::factory()->create([
            'name' => 'Starter',
            'price' => 999, // $9.99
            'max_projects' => 5,
            'max_team_members' => 5,
        ]);

        $proPlan = SubscriptionPlan::factory()->create([
            'name' => 'Pro',
            'price' => 2999, // $29.99
            'max_projects' => 50,
            'max_team_members' => 25,
        ]);

        // ============================================
        // 2. CREATE ADMIN USER
        // ============================================
        $this->command->info('👤 Creating admin user...');
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@teamtaskpro.com',
            'password' => bcrypt('password'),
        ]);

        $tenantAdmin = User::factory()->create([
            'name' => 'Tenant Admin',
            'email' => 'leayasultana@gmail.com',
            'password' => bcrypt('password'),
        ]);
        // ============================================
        // 3. CREATE DEMO TENANT
        // ============================================
        $this->command->info('🏢 Creating demo tenant...');
        $tenant = Tenant::factory()->create([
            'name' => 'Demo Company',
            'slug' => 'demo',
            'subdomain' => 'demo',
            'subscription_plan_id' => $proPlan->id,
        ]);

        // Attach admin to tenant
        $tenant->users()->attach($tenantAdmin, ['role' => 'admin', 'joined_at' => now()]);

        // ============================================
        // 4. CREATE SUBSCRIPTION & BILLING
        // ============================================
        $this->command->info('💳 Creating subscription and billing data...');
        $subscription = Subscription::factory()->create([
            'tenant_id' => $tenant->id,
            'plan_id' => $proPlan->id,
            'status' => 'active',
        ]);

        // Create invoice and payment
        $invoice = Invoice::factory()->for($subscription)->create([
            'amount' => 2999,
            'status' => 'paid',
        ]);

        Payment::factory()->for($invoice)->create([
            'amount' => 2999,
            'status' => 'success',
        ]);

        // ============================================
        // 5. CREATE WORKSPACE & TEAM
        // ============================================
        $this->command->info('🏗️ Creating workspace and team...');
        $workspace = Workspace::factory()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Main Workspace',
            'created_by' => $admin->id,
        ]);

        $team = Team::factory()->create([
            'tenant_id' => $tenant->id,
            'workspace_id' => $workspace->id,
            'name' => 'Engineering Team',
        ]);

        $team->members()->attach($admin, ['role' => 'lead', 'joined_at' => now()]);

        // ============================================
        // 6. CREATE LABELS
        // ============================================
        $this->command->info('🏷️ Creating labels...');
        $bugLabel = Label::factory()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Bug',
            'color' => '#FF0000',
        ]);

        $featureLabel = Label::factory()->create([
            'tenant_id' => $tenant->id,
            'name' => 'Feature',
            'color' => '#00FF00',
        ]);

        // ============================================
        // 7. CREATE PROJECT
        // ============================================
        $this->command->info('📁 Creating project...');
        $project = Project::factory()->create([
            'tenant_id' => $tenant->id,
            'team_id' => $team->id,
            'name' => 'SaaS MVP Development',
            'created_by' => $admin->id,
        ]);

        // ============================================
        // 7.1 CREATE CUSTOM TASK STATUSES FOR PROJECT
        // ============================================
        $this->command->info('📊 Creating custom task statuses...');
        TaskStatus::factory()->create([
            'tenant_id' => $tenant->id,
            'project_id' => $project->id,
            'name' => 'To Do',
            'color' => '#6B7280',
            'order' => 1,
        ]);

        TaskStatus::factory()->create([
            'tenant_id' => $tenant->id,
            'project_id' => $project->id,
            'name' => 'In Progress',
            'color' => '#3B82F6',
            'order' => 2,
        ]);

        TaskStatus::factory()->create([
            'tenant_id' => $tenant->id,
            'project_id' => $project->id,
            'name' => 'In Review',
            'color' => '#F59E0B',
            'order' => 3,
        ]);

        TaskStatus::factory()->create([
            'tenant_id' => $tenant->id,
            'project_id' => $project->id,
            'name' => 'Done',
            'color' => '#10B981',
            'order' => 4,
        ]);

        // ============================================
        // 8. CREATE TASKS WITH FULL ECOSYSTEM
        // ============================================
        $this->command->info('✅ Creating tasks with subtasks, comments, attachments...');
        
        Task::factory(10)->create([
            'tenant_id' => $tenant->id,
            'project_id' => $project->id,
            'assigned_to' => $admin->id,
            'created_by' => $admin->id,
        ])->each(function ($task) use ($tenant, $admin, $bugLabel, $featureLabel) {
            // Add subtasks
            Subtask::factory(3)->create([
                'task_id' => $task->id,
                'assigned_to' => $admin->id,
                'created_by' => $admin->id,
            ]);

            // Add checklists
            TaskChecklist::factory(2)->create([
                'task_id' => $task->id,
            ]);

            // Add comments
            Comment::factory(2)->create([
                'tenant_id' => $tenant->id,
                'commentable_type' => Task::class,
                'commentable_id' => $task->id,
                'user_id' => $admin->id,
            ]);

            // Add attachments
            Attachment::factory(1)->create([
                'tenant_id' => $tenant->id,
                'attachable_type' => Task::class,
                'attachable_id' => $task->id,
                'uploaded_by' => $admin->id,
            ]);

            // Attach labels
            $task->labels()->attach([$bugLabel->id, $featureLabel->id]);

            // Add task history
            TaskHistory::factory(2)->create([
                'tenant_id' => $tenant->id,
                'task_id' => $task->id,
                'user_id' => $admin->id,
            ]);

            // Add activity logs
            ActivityLog::factory(1)->create([
                'tenant_id' => $tenant->id,
                'user_id' => $admin->id,
                'model_type' => Task::class,
                'model_id' => $task->id,
            ]);

            // Add notifications
            Notification::factory(1)->create([
                'tenant_id' => $tenant->id,
                'user_id' => $admin->id,
                'notifiable_type' => Task::class,
                'notifiable_id' => $task->id,
            ]);

            // Add time tracking
            TimeTracking::factory(2)->create([
                'tenant_id' => $tenant->id,
                'task_id' => $task->id,
                'user_id' => $admin->id,
            ]);
        });

        // ============================================
        // SUMMARY
        // ============================================
        $this->command->newLine();
        $this->command->info('✨ Seeding Complete!');
        $this->command->table(
            ['Resource', 'Count'],
            [
                ['Tenants', Tenant::count()],
                ['Users', User::count()],
                ['Subscription Plans', SubscriptionPlan::count()],
                ['Subscriptions', Subscription::count()],
                ['Teams', Team::count()],
                ['Projects', Project::count()],
                ['Tasks', Task::count()],
                ['Subtasks', Subtask::count()],
                ['Comments', Comment::count()],
                ['Labels', Label::count()],
                ['Task Statuses', TaskStatus::count()],
                ['Attachments', Attachment::count()],
                ['Time Entries', TimeTracking::count()],
                ['Notifications', Notification::count()],
            ]
        );
        $this->command->newLine();
        $this->command->info('🔑 Login: admin@teamtaskpro.com / password');
    }
}
