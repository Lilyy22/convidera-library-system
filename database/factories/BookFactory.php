<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    protected $model = Book::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $totalCopies = fake()->numberBetween(1, 10);
        $availableCopies = fake()->numberBetween(0, $totalCopies);

        return [
            'isbn' => fake()->unique()->numerify('978##########'),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'author' => fake()->name(),
            'publisher' => fake()->company(),
            'publication_year' => fake()->numberBetween(1950, (int) now()->format('Y')),
            'genre' => fake()->randomElement([
                'Fiction',
                'Non-Fiction',
                'Science',
                'History',
                'Biography',
                'Fantasy',
            ]),
            'total_copies' => $totalCopies,
            'available_copies' => $availableCopies,
            // created_by and updated_by are injected from BookSeeder.
        ];
    }
}
