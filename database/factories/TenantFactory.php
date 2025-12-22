<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tenant>
 */
class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $company = $this->faker->company();
        // Append random string to ensure uniqueness for slug/subdomain during generation
        $uniqueSuffix = Str::random(5);
        $slug = Str::slug($company) . '-' . $uniqueSuffix;

        return [
            'name' => $company,
            'slug' => $slug,
            'subdomain' => $slug,
            'status' => $this->faker->randomElement(['active', 'active', 'active', 'inactive']), // Skew towards active
            'subscription_plan_id' => \App\Models\SubscriptionPlan::factory(), 
        ];
    }
}
