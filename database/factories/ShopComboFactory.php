<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ShopComboFactory extends Factory
{
    public function definition(): array
    {
        $name = ucfirst($this->faker->unique()->words(3, true));

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(8)),
            'description' => $this->faker->sentence(),
            'price_cop' => $this->faker->numberBetween(1000, 50000),
            'image_path' => null,
            'is_active' => true,
        ];
    }
}
