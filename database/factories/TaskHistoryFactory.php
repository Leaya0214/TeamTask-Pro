<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\TaskHistory;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TaskHistory>
 */
class TaskHistoryFactory extends Factory
{
    protected $model = TaskHistory::class;

    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'task_id' => Task::factory(),
            'user_id' => User::factory(),
            'field_changed' => $this->faker->randomElement(['status', 'priority', 'assigned_to', 'title', 'due_date']),
            'old_value' => 'todo',
            'new_value' => 'in_progress',
            'changed_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
