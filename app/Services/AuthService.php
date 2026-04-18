<?php

namespace App\Services;

use App\Contracts\AuthServiceInterface;
use App\Events\UserRegistered;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthService implements AuthServiceInterface
{
    public function register(array $data): array
    {   
        $defaultRoleId = Role::where('name', 'user')->value('id');

        if (!$defaultRoleId) {
            throw ValidationException::withMessages([
                'role' => ['Default role "user" is not configured.'],
            ]);
        }

        $data['role_id'] = $defaultRoleId;
        $data['password'] = Hash::make($data['password']);
        
        $user = User::query()->create($data);
        $user->load('role');
        UserRegistered::dispatch($user);
        
        $token = $user->createToken('library-app')->plainTextToken;

        return [
            'user'  => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role_id' => $user->role_id,
                'role_name' => $user->role?->name,
            ],
            'token' => $token,
        ];
    }

    public function login(array $data): array
    {
        if (!Auth::attempt(['email' => $data['email'], 'password' => $data['password']])) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $user = User::query()
            ->with('role')
            ->findOrFail(Auth::id());
        $token = $user->createToken('library-app')->plainTextToken;

        return [
            'user'  => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role_id' => $user->role_id,
                'role_name' => $user->role?->name,
            ],
            'token' => $token,
        ];
    }

    public function logout(User $user): void
    {
        $currentToken = $user->currentAccessToken();

        if ($currentToken instanceof PersonalAccessToken) {
            $currentToken->delete();
        }
    }

    public function changePassword(User $user, array $data): void
    {
        if (! Hash::check($data['current_password'], $user->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['Password change failed: current password is incorrect.'],
            ]);
        }

        $user->update([
            'password' => Hash::make($data['new_password']),
        ]);
    }

    public function sendPasswordResetLink(string $email): void
    {
        Password::broker()->sendResetLink(['email' => $email]);
    }

    public function resetPassword(array $data): void
    {
        $status = Password::reset(
            [
                'email' => $data['email'],
                'password' => $data['password'],
                'password_confirmation' => $data['password_confirmation'],
                'token' => $data['token'],
            ],
            function (User $user, string $password): void {
                $user->forceFill(['password' => $password])->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }
    }
}
