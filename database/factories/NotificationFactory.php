<?php

namespace Database\Factories;

use App\Models\Notification;
use App\Models\Task;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Notification>
 */
class NotificationFactory extends Factory
{
    protected $model = Notification::class;

    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'user_id' => User::factory(),
            'notifiable_type' => Task::class,
            'notifiable_id' => Task::factory(),
            'type' => $this->faker->randomElement(['task_assigned', 'commented', 'mentioned', 'status_changed']),
            'is_read' => $this->faker->boolean(40), // 40% read
        ];
    }
}
