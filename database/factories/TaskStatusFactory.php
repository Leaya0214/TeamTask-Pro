<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\TaskStatus;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TaskStatus>
 */
class TaskStatusFactory extends Factory
{
    protected $model = TaskStatus::class;

    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'project_id' => Project::factory(),
            'name' => $this->faker->randomElement(['To Do', 'In Progress', 'In Review', 'Done', 'Blocked']),
            'color' => $this->faker->hexColor(),
            'order' => $this->faker->numberBetween(1, 10),
        ];
    }
}
