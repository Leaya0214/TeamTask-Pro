<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\Tenant;
use App\Models\TimeTracking;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TimeTracking>
 */
class TimeTrackingFactory extends Factory
{
    protected $model = TimeTracking::class;

    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'task_id' => Task::factory(),
            'user_id' => User::factory(),
            'spent_hours' => $this->faker->randomFloat(2, 0.5, 8), // 0.5 to 8 hours
            'description' => $this->faker->sentence(),
            'logged_date' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
