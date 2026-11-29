<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReviewFactory extends Factory
{
    protected $model = Review::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'book_id' => Book::factory(),
            'book_title' => fake()->sentence(3),
            'book_author' => fake()->name(),
            'book_genre' => fake()->randomElement(array_keys(config('genres'))),
            'rating' => fake()->randomElement([1.0, 1.5, 2.0, 2.5, 3.0, 3.5, 4.0, 4.5, 5.0]),
            'body' => fake()->paragraph(),
        ];
    }
}
