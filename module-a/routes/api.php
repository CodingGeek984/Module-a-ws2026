<?php

use App\Http\Controllers\AdvertController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

// Auth
Route::post('/auth/register', [AuthController::class, 'register']);
Route::post('/auth/login',    [AuthController::class, 'login']);

// Categories (public)
Route::get('/categories', [CategoryController::class, 'index']);

// Adverts (public)
Route::get('/adverts',      [AdvertController::class, 'index']);
Route::get('/adverts/{id}', [AdvertController::class, 'show']);

// Protected routes
Route::middleware('auth.token')->group(function () {
    // Auth
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // User profile  — collection.json uses /api/user
    Route::get('/user',          [AuthController::class, 'profile']);
    Route::patch('/user',        [AuthController::class, 'updateProfile']);
    Route::get('/user/adverts',  [AuthController::class, 'myAdverts']);

    // Adverts
    Route::post('/adverts',                       [AdvertController::class, 'store']);
    Route::patch('/adverts/{id}',                 [AdvertController::class, 'update']);
    Route::delete('/adverts/{id}',                [AdvertController::class, 'destroy']);
    Route::post('/adverts/{id}/update-status',    [AdvertController::class, 'changeStatus']);

    // Services
    Route::get('/adverts/{id}/services',  [ServiceController::class, 'index']);
    Route::post('/adverts/{id}/services', [ServiceController::class, 'store']);
});
