<?php

namespace App\Services;

use App\Contracts\BookServiceInterface;
use App\Models\Book;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;

class BookService implements BookServiceInterface
{
    private const ALLOWED_SORTS = [
        'title',
        'author',
        'genre',
        'publisher',
        'publication_year',
        'available_copies',
        'created_at',
        'updated_at',
    ];

    public function listForUser(
        User $user,
        int $perPage = 15,
        array $filters = [],
        string $sort = '-created_at'
    ): LengthAwarePaginator {
        $query = Book::query()
            ->when(
                ! $user->hasRole('admin') && ! $user->hasRole('staff'),
                fn (Builder $builder): Builder => $builder->where('available_copies', '>', 0)
            )
            ->filter($filters);

        $this->applySorting($query, $sort);

        return $query->paginate($perPage);
    }

    private function applySorting(Builder $query, string $sort): void
    {
        $segments = array_filter(array_map('trim', explode(',', $sort)));

        if (empty($segments)) {
            $query->orderByDesc('created_at');
            return;
        }

        $hasAppliedSort = false;

        foreach ($segments as $segment) {
            $direction = str_starts_with($segment, '-') ? 'desc' : 'asc';
            $field = ltrim($segment, '-');

            if (! in_array($field, self::ALLOWED_SORTS, true)) {
                continue;
            }

            $query->orderBy($field, $direction);
            $hasAppliedSort = true;
        }

        if (! $hasAppliedSort) {
            $query->orderByDesc('created_at');
        }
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
