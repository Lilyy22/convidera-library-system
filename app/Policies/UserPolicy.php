<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin');
    }

    public function assignStaffRole(User $user): bool
    {
        return $user->hasRole('admin');
    }
}
