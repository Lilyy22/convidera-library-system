<?php

namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Book $book): bool
    {
        if ($user->hasRole('admin') || $user->hasRole('staff')) {
            return true;
        }

        return $book->available_copies > 0;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('staff');
    }

    public function update(User $user, Book $book): bool
    {
        return $user->hasRole('admin') || $user->hasRole('staff');
    }

    public function delete(User $user, Book $book): bool
    {
        return $user->hasRole('admin') || $user->hasRole('staff');
    }
}
