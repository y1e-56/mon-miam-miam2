<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Payment;
use App\Models\Order;

class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    public function definition()
    {
        return [
            'order_id' => Order::factory(),
            'amount' => $this->faker->randomFloat(2, 1, 10000),
            'payer_name' => $this->faker->name,
            'payment_method' => $this->faker->randomElement(['card', 'mobile', 'cash']),
            'status' => $this->faker->randomElement(['pending', 'paid', 'failed']),
            'provider_reference' => $this->faker->uuid,
            'metadata' => ['raw' => $this->faker->text(50)],
        ];
    }
}
