<?php

namespace Database\Factories;

use App\Models\ShopProduct;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ShopProductImageFactory extends Factory
{
    public function definition(): array
    {
        return [
            'product_id' => ShopProduct::factory(),
            'path' => 'images/shop-'.Str::lower(Str::random(12)).'.jpg',
            'sort_order' => 0,
        ];
    }
}
