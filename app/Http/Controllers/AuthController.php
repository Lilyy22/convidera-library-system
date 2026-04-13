<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Requests\LoginUserRequest;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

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
        ], 201);
    }
}
