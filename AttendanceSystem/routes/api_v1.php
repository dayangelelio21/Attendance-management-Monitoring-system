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

    // User management routes
    Route::apiResource('users', UsersController::class)
        ->only(['index', 'show', 'store', 'destroy']);

    Route::put(
        'users/{user}',
        [UsersController::class, 'replace']
    )->name('users.replace');

    Route::patch(
        'users/{user}',
        [UsersController::class, 'update']
    )->name('users.update');

    // Nested attendance routes for specific users
    Route::apiResource(
        'users.attendances',
        UserAttendancesController::class
    )
        ->only(['index', 'store', 'destroy'])
        ->scoped();

    Route::put(
        'users/{user}/attendances/{attendance}',
        [UserAttendancesController::class, 'replace']
    )->scopeBindings();

    Route::patch(
        'users/{user}/attendances/{attendance}',
        [UserAttendancesController::class, 'update']
    )->scopeBindings();
});
