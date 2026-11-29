<?php

namespace Database\Factories;

use App\Models\ShopCombo;
use App\Models\ShopProduct;
use Illuminate\Database\Eloquent\Factories\Factory;

class ShopComboItemFactory extends Factory
{
    public function definition(): array
    {
        return [
            'combo_id' => ShopCombo::factory(),
            'product_id' => ShopProduct::factory(),
            'quantity' => $this->faker->numberBetween(1, 3),
        ];
    }
}
