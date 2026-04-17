<?php

namespace App\Http\Controllers;

use App\Contracts\AuthServiceInterface;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Requests\LoginUserRequest;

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
}
