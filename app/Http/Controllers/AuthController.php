<?php

namespace App\Http\Controllers;

use App\Contracts\AuthServiceInterface;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Requests\LoginUserRequest;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(private AuthServiceInterface $authService) {}

    public function register(RegisterUserRequest $request)
    {
        $data = $request->validated();
        $auth = $this->authService->register($data);
        
        return response()->json([
            'user'  => $auth['user'],
            'token' => $auth['token'],
        ], 201);
    }

    public function login(LoginUserRequest $request)
    {
        $data = $request->validated();
        $auth = $this->authService->login($data);
        
        return response()->json([
            'user'  => $auth['user'],
            'token' => $auth['token'],
        ], 200);
    }

    public function logout(Request $request)
    {
        $this->authService->logout($request->user());

        return response()->json([
            'message' => 'Logout completed successfully.',
        ], 200);
    }

    public function changePassword(ChangePasswordRequest $request)
    {
        $this->authService->changePassword($request->user(), $request->validated());

        return response()->json([
            'message' => 'Password change completed successfully.',
        ], 200);
    }
}
