<?php

namespace App\Services;

use App\Contracts\BookServiceInterface;
use App\Models\Book;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class BookService implements BookServiceInterface
{
    public function listForUser(User $user, int $perPage = 15): LengthAwarePaginator
    {
        return Book::query()
            ->when(
                ! $user->hasRole('admin') && ! $user->hasRole('staff'),
                fn ($query) => $query->where('available_copies', '>', 0)
            )
            ->latest()
            ->paginate($perPage);
    }

    public function find(Book $book): Book
    {
        return $book;
    }

    public function create(array $data): Book
    {
        $data['available_copies'] = $data['total_copies'];
        return Book::create($data);
    }

    public function update(Book $book, array $data): Book
    {
        $book->update($data);
        return $book->fresh();
    }

    public function delete(Book $book): void
    {
        $book->delete();
    }
}
