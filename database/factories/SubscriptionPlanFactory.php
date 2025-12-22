<?php

namespace Database\Factories;

use App\Models\SubscriptionPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\SubscriptionPlan>
 */
class SubscriptionPlanFactory extends Factory
{
    protected $model = SubscriptionPlan::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Starter', 'Pro', 'Enterprise']),
            'price' => $this->faker->numberBetween(1000, 10000), // in cents
            'features' => json_encode(['tasks', 'projects', 'teams']),
            'max_projects' => $this->faker->numberBetween(5, 100),
            'max_team_members' => $this->faker->numberBetween(5, 50),
            'max_storage' => $this->faker->numberBetween(1, 100), // GB
            'billing_cycle' => $this->faker->randomElement(['monthly', 'yearly']),
        ];
    }
}
