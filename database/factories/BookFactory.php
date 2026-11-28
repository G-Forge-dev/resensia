<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = Str::title(implode(' ', [
            fake()->unique()->word(),
            fake()->unique()->word(),
            fake()->unique()->word(),
        ]));

        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'author' => fake()->name(),
            'synopsis' => fake()->paragraph(),
            'published_year' => fake()->numberBetween(1950, (int) date('Y')),
        ];
    }
}
