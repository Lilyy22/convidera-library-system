<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthService
{
    public function register(array $data)
    {
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        
        $token = $user->createToken('library-app')->plainTextToken;

        return [
            'user'  => $user->only(['id', 'name', 'email', 'role']),
            'token' => $token,
        ];
    }

    public function login(array $data)
    {
        if (!Auth::attempt(['email' => $data['email'], 'password' => $data['password']])) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        $user  = Auth::user();
        $token = $user->createToken('library-app')->plainTextToken;

        return [
            'user'  => $user->only(['id', 'name', 'email', 'role']),
            'token' => $token,
        ];
    }
}
