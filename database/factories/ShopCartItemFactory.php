<?php

namespace Database\Factories;

use App\Models\ShopCart;
use App\Models\ShopProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShopCartItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'cart_id' => ShopCart::factory(),
            'buyable_type' => ShopProduct::class,
            'buyable_id' => ShopProduct::factory(),
            'quantity' => $this->faker->numberBetween(1, 3),
        ];
    }
}
