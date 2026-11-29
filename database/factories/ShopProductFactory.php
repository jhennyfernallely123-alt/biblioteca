<?php

namespace Database\Factories;

use App\Models\ShopCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ShopProductFactory extends Factory
{
    public function definition(): array
    {
        $name = ucfirst($this->faker->unique()->words(3, true));

        return [
            'category_id' => ShopCategory::factory(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(8)),
            'description' => $this->faker->paragraph(),
            'price_cop' => $this->faker->numberBetween(1000, 50000),
            'stock' => $this->faker->numberBetween(0, 20),
            'is_active' => true,
            'is_featured' => false,
        ];
    }
}
