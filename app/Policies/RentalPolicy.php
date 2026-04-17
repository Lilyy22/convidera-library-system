<?php

namespace App\Policies;

use App\Models\Rental;
use App\Models\User;

class RentalPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Rental $rental): bool
    {
        if ($user->hasRole('admin') || $user->hasRole('staff')) {
            return true;
        }

        return $rental->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function returnBook(User $user, Rental $rental): bool
    {
        if ($rental->status === 'returned') {
            return false;
        }

        return $rental->user_id === $user->id;
    }

    public function extend(User $user, Rental $rental): bool
    {
        if ($rental->status === 'returned') {
            return false;
        }

        return $rental->user_id === $user->id;
    }

    public function markOverdue(User $user): bool
    {
        return $user->hasRole('admin') || $user->hasRole('staff');
    }
}
