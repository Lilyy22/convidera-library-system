<?php

namespace App\Contracts;

use App\Models\User;

interface AuthServiceInterface
{
    public function register(array $data): array;

    public function login(array $data): array;

    public function logout(User $user): void;

    public function changePassword(User $user, array $data): void;

    public function sendPasswordResetLink(string $email): void;

    public function resetPassword(array $data): void;
}
