<?php

namespace App\Contracts;

use App\Models\User;

interface EmailVerificationServiceInterface
{
    public function issueCodeForRegistration(User $user): void;

    public function resendCode(User $user): void;

    public function verifyCode(User $user, string $code): void;
}
