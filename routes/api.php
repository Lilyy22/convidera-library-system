<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RentalController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::patch('/change-password', [AuthController::class, 'changePassword']);
});


Route::apiResource('books', BookController::class)->middleware('auth:sanctum');
Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('admin/users', [AdminUserController::class, 'index']);
    Route::patch('admin/users/{user}/assign-staff', [AdminUserController::class, 'assignStaffRole']);
    Route::get('my-rentals', [RentalController::class, 'myRentals']);
    Route::apiResource('rentals', RentalController::class)->only(['index', 'show', 'store']);
    Route::get('rentals/{rental}/activities', [RentalController::class, 'activities']);
    Route::patch('rentals/{rental}/extend', [RentalController::class, 'extend']);
    Route::patch('rentals/{rental}/return', [RentalController::class, 'returnBook']);
    Route::patch('rentals/{rental}/complete', [RentalController::class, 'complete']);
    Route::patch('rentals/mark-overdue', [RentalController::class, 'markOverdue']);
});