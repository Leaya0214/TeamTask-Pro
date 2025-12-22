<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Task;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Comment>
 */
class CommentFactory extends Factory
{
    protected $model = Comment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'user_id' => User::factory(),
            'content' => $this->faker->paragraph(),
            'commentable_type' => Task::class,
            'commentable_id' => Task::factory(),
        ];
    }

    public function forTask(Task $task)
    {
        return $this->state(function (array $attributes) use ($task) {
            return [
                'commentable_type' => Task::class,
                'commentable_id' => $task->id,
                'tenant_id' => $task->tenant_id, // Ensure tenant consistency
            ];
        });
    }

    public function forProject(\App\Models\Project $project)
    {
        return $this->state(function (array $attributes) use ($project) {
            return [
                'commentable_type' => \App\Models\Project::class,
                'commentable_id' => $project->id,
                'tenant_id' => $project->tenant_id,
            ];
        });
    }
}
