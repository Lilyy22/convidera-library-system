<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $staffIds = User::query()
            ->whereHas('role', fn ($query) => $query->where('name', 'staff'))
            ->pluck('id')
            ->values()
            ->all();

        if (empty($staffIds)) {
            throw new RuntimeException('BookSeeder requires at least one staff user.');
        }

        Book::factory()
            ->count(10)
            ->state(function () use ($staffIds): array {
                $creatorId = fake()->randomElement($staffIds);

                return [
                    'created_by' => $creatorId,
                    'updated_by' => $creatorId,
                ];
            })
            ->create();
    }
}
