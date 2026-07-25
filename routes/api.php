<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ActivityController;

// Rute Publik (Tanpa Login)
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Rute yang membutuhkan Autentikasi User
Route::middleware('auth:sanctum')->group(function () {

    // User Management
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::put('/user/profile', [AuthController::class, 'updateProfile']);

    // Activity Management (User Mobile App)
    Route::get('/activities', [ActivityController::class, 'index']);
    Route::post('/activities', [ActivityController::class, 'store']);
    Route::get('/activities/{id}', [ActivityController::class, 'show']);

    // Route Khusus Admin (Dashboard)
    Route::middleware('admin')->group(function () {
        Route::get('/admin/activities', [ActivityController::class, 'adminGetAllActivities']);
        // Tambahkan manajemen user di sini nanti jika diperlukan
    });
});