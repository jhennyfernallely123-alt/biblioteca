<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShopOrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'status' => 'pendiente',
            'total_cop' => $this->faker->numberBetween(1000, 50000),
            'delivery_address' => 'Calle Luna 123',
            'delivery_phone' => '3001234567',
            'payment_method' => 'contra_entrega',
        ];
    }
}
