<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Authentication routes (NO token required)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);


// Protected routes (token required)
Route::middleware('auth:sanctum')->prefix('users')->group(function () {

    Route::get('/', [UserController::class, 'index']);      // Read All
    Route::post('/', [UserController::class, 'store']);     // Create
    Route::get('/{id}', [UserController::class, 'show']);   // Read One
    Route::put('/{id}', [UserController::class, 'update']); // Update
    Route::delete('/{id}', [UserController::class, 'destroy']); // Delete

});

// Logout route
Route::middleware('auth:sanctum')->post('/logout', [AuthController::class, 'logout']);