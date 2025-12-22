<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        $issueDate = $this->faker->dateTimeBetween('-3 months', 'now');
        
        return [
            'subscription_id' => Subscription::factory(),
            'amount' => $this->faker->numberBetween(1000, 50000), // in cents
            'status' => $this->faker->randomElement(['paid', 'paid', 'pending', 'failed']),
            'issue_date' => $issueDate,
            'due_date' => $this->faker->dateTimeBetween($issueDate, '+30 days'),
        ];
    }
}
