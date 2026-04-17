<?php

namespace App\Services;

use App\Contracts\UserServiceInterface;
use App\Models\Role;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class UserService implements UserServiceInterface
{
    public function listForAdmin(int $perPage = 15): LengthAwarePaginator
    {
        $query = User::query()
            ->select(['id', 'email', 'role_id', 'email_verified_at'])
            ->with('role:id,name')
            ->latest();

        if (Schema::hasColumn('users', 'last_signin_at')) {
            $query->addSelect('last_signin_at');
        }

        return $query->paginate($perPage);
    }

    public function assignStaffRole(User $user): User
    {
        $staffRoleId = Role::query()->where('name', 'staff')->value('id');

        if (! $staffRoleId) {
            throw ValidationException::withMessages([
                'role' => ['Role assignment failed: staff role is not configured.'],
            ]);
        }

        if ($user->role_id === $staffRoleId) {
            throw ValidationException::withMessages([
                'user' => ['Role assignment skipped: user already has staff role.'],
            ]);
        }

        $user->update(['role_id' => $staffRoleId]);

        return $user->fresh('role');
    }
}
