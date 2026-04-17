<?php

namespace App\Contracts;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface UserServiceInterface
{
    public function listForAdmin(int $perPage = 15): LengthAwarePaginator;

    public function assignStaffRole(User $user): User;
}
