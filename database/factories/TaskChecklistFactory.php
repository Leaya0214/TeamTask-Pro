<?php

namespace Database\Factories;

use App\Models\TaskChecklist;
use App\Models\Task;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TaskChecklist>
 */
class TaskChecklistFactory extends Factory
{
    protected $model = TaskChecklist::class;

    public function definition(): array
    {
        return [
            'task_id' => Task::factory(),
            'title' => $this->faker->sentence(),
            'is_checked' => $this->faker->boolean(30), // 30% chance of being checked
        ];
    }
}
