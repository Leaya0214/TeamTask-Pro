<?php

namespace Database\Factories;

use App\Models\Project;
use App\Models\Team;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Project>
 */
class ProjectFactory extends Factory
{
    protected $model = Project::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'team_id' => Team::factory(),
            'name' => $this->faker->catchPhrase(),
            'description' => $this->faker->paragraph(),
            'color' => $this->faker->hexColor(),
            'status' => $this->faker->randomElement(['active', 'active', 'archived']),
            'visibility' => $this->faker->randomElement(['public', 'private']),
            'start_date' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'end_date' => $this->faker->dateTimeBetween('now', '+3 months'),
            'created_by' => User::factory(),
        ];
    }
}
