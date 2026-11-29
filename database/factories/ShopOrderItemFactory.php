<?php

namespace Database\Factories;

use App\Models\ShopOrder;
use App\Models\ShopProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShopOrderItemFactory extends Factory
{
    public function definition(): array
    {
        $unitPrice = $this->faker->numberBetween(1000, 50000);
        $quantity = $this->faker->numberBetween(1, 3);

        return [
            'order_id' => ShopOrder::factory(),
            'buyable_type' => ShopProduct::class,
            'buyable_id' => ShopProduct::factory(),
            'name_snapshot' => ucfirst($this->faker->words(3, true)),
            'unit_price_cop' => $unitPrice,
            'quantity' => $quantity,
            'subtotal_cop' => $unitPrice * $quantity,
        ];
    }
}
