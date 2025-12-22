<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition(): array
    {
        return [
            'invoice_id' => Invoice::factory(),
            'payment_method' => $this->faker->randomElement(['credit_card', 'paypal', 'bank_transfer', 'stripe']),
            'amount' => $this->faker->numberBetween(1000, 50000), // in cents
            'transaction_id' => 'txn_' . $this->faker->uuid(),
            'status' => $this->faker->randomElement(['success', 'success', 'success', 'failed', 'pending']),
        ];
    }
}
