<?php

namespace Database\Factories;

use App\Models\Team;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Team>
 */
class TeamFactory extends Factory
{
    protected $model = Team::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // If tenant_id is not passed, create a new one. 
            // This allows $tenant->teams()->save(Team::factory()->make()) to work seamlessly.
            'tenant_id' => Tenant::factory(),
            'workspace_id' => null, // Optional
            'name' => $this->faker->jobTitle() . ' Team',
            'description' => $this->faker->sentence(),
            'icon' => null,
        ];
    }
}
