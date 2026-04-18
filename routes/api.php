<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RentalController;


Route::middleware('throttle:public-auth')->group(function (): void {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('throttle:forgot-password')->group(function (): void {
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
    Route::post('/reset-password', [AuthController::class, 'resetPassword']);
});

Route::middleware(['throttle:api', 'auth:sanctum'])->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::patch('/change-password', [AuthController::class, 'changePassword']);
    Route::middleware('throttle:email-verification')->group(function (): void {
        Route::post('/email-verification/send', [AuthController::class, 'resendVerificationCode']);
        Route::post('/email-verification/verify', [AuthController::class, 'verifyEmailCode']);
    });

    Route::apiResource('books', BookController::class);

    Route::get('my-rentals', [RentalController::class, 'myRentals']);
    Route::apiResource('rentals', RentalController::class)->only(['index', 'show', 'store']);
    Route::get('rentals/{rental}/activities', [RentalController::class, 'activities']);
    Route::patch('rentals/{rental}/extend', [RentalController::class, 'extend']);
    Route::patch('rentals/{rental}/return', [RentalController::class, 'returnBook']);
    Route::patch('rentals/{rental}/complete', [RentalController::class, 'complete']);

    Route::middleware('throttle:admin')->group(function (): void {
        Route::get('admin/users', [AdminUserController::class, 'index']);
        Route::patch('admin/users/{user}/assign-staff', [AdminUserController::class, 'assignStaffRole']);
        Route::patch('rentals/mark-overdue', [RentalController::class, 'markOverdue']);
    });
});