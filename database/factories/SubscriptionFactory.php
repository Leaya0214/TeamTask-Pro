<?php

namespace Database\Factories;

use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Subscription>
 */
class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition(): array
    {
        $startedAt = $this->faker->dateTimeBetween('-6 months', 'now');
        
        return [
            'tenant_id' => Tenant::factory(),
            'plan_id' => SubscriptionPlan::factory(),
            'status' => $this->faker->randomElement(['active', 'active', 'active', 'cancelled', 'suspended']),
            'started_at' => $startedAt,
            'ends_at' => $this->faker->dateTimeBetween($startedAt, '+1 year'),
            'auto_renew' => $this->faker->boolean(80), // 80% auto-renew
            'payment_method' => $this->faker->randomElement(['credit_card', 'paypal', 'bank_transfer']),
        ];
    }
}
