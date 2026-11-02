<?php

use App\Http\Controllers\Api\V1\AttendanceController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\UserAttendancesController;
use App\Http\Controllers\Api\V1\UsersController;
use Illuminate\Support\Facades\Route;

// Authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {

    // Authenticated user routes
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Attendance routes
    Route::apiResource('attendances', AttendanceController::class)
        ->only(['index', 'show', 'store', 'destroy']);

    Route::put(
        'attendances/{attendance}',
        [AttendanceController::class, 'replace']
    )->name('attendances.replace');

    Route::patch(
        'attendances/{attendance}',
        [AttendanceController::class, 'update']
    )->name('attendances.update');

    // User routes
    Route::apiResource('users', UsersController::class)
        ->only(['index', 'show']);

    // Nested attendance routes for specific users
    Route::apiResource(
        'users.attendances',
        UserAttendancesController::class
    )
        ->only(['index', 'store', 'destroy'])
        ->scoped();

    // Replace a specific user's attendance
    Route::put(
        'users/{user}/attendances/{attendance}',
        [UserAttendancesController::class, 'replace']
    )->scopeBindings();

    // Update a specific user's attendance
    Route::patch(
        'users/{user}/attendances/{attendance}',
        [UserAttendancesController::class, 'update']
    )->scopeBindings();
});
