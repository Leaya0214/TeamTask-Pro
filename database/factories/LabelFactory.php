<?php

namespace Database\Factories;

use App\Models\Label;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Label>
 */
class LabelFactory extends Factory
{
    protected $model = Label::class;

    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'name' => $this->faker->randomElement(['Bug', 'Feature', 'Enhancement', 'Documentation', 'Critical', 'Low Priority']),
            'color' => $this->faker->hexColor(),
        ];
    }
}
