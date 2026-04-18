<?php

namespace App\Http\Controllers;

use App\Contracts\AuthServiceInterface;
use App\Contracts\EmailVerificationServiceInterface;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResendEmailVerificationCodeRequest;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Requests\LoginUserRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Http\Requests\VerifyEmailCodeRequest;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        private AuthServiceInterface $authService,
        private EmailVerificationServiceInterface $emailVerificationService
    ) {}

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

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $this->authService->sendPasswordResetLink((string) $request->validated('email'));

        return response()->json([
            'message' => 'If an account exists for this email, password reset instructions have been sent.',
        ], 200);
    }

    public function resetPassword(ResetPasswordRequest $request)
    {
        $this->authService->resetPassword($request->validated());

        return response()->json([
            'message' => 'Password reset completed successfully.',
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

    public function resendVerificationCode(ResendEmailVerificationCodeRequest $request)
    {
        $this->emailVerificationService->resendCode($request->user());

        return response()->json([
            'message' => 'Verification code sent successfully.',
        ], 200);
    }

    public function verifyEmailCode(VerifyEmailCodeRequest $request)
    {
        $this->emailVerificationService->verifyCode(
            $request->user(),
            (string) $request->validated('code')
        );

        return response()->json([
            'message' => 'Email verification completed successfully.',
        ], 200);
    }
}
