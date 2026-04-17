<?php

namespace App\Contracts;

use App\Models\Book;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface BookServiceInterface
{
    public function listForUser(User $user, int $perPage = 15): LengthAwarePaginator;
    public function find(Book $book): Book;
    public function create(array $data): Book;
    public function update(Book $book, array $data): Book;
    public function delete(Book $book): void;
}

