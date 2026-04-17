<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RentalController;


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


Route::apiResource('books', BookController::class)->middleware('auth:sanctum');
Route::middleware('auth:sanctum')->group(function (): void {
    Route::get('my-rentals', [RentalController::class, 'myRentals']);
    Route::apiResource('rentals', RentalController::class)->only(['index', 'show', 'store']);
    Route::patch('rentals/{rental}/extend', [RentalController::class, 'extend']);
    Route::patch('rentals/{rental}/return', [RentalController::class, 'returnBook']);
    Route::patch('rentals/{rental}/complete', [RentalController::class, 'complete']);
    Route::patch('rentals/mark-overdue', [RentalController::class, 'markOverdue']);
});