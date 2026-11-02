<?php

use App\Http\Controllers\Api\V1\AttendanceController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\UsersController;
use App\Http\Controllers\Api\V1\UserAttendancesController;
use Illuminate\Support\Facades\Route;

// Public authentication routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Protected routes
Route::middleware('auth:api')->group(function () {

    // Authentication
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Attendance management
    Route::apiResource('attendances', AttendanceController::class)
        ->only(['index', 'show', 'store', 'destroy']);

    // PUT replaces the entire attendance record
    Route::put(
        'attendances/{attendance}',
        [AttendanceController::class, 'replace']
    )->name('attendances.replace');

    // PATCH updates selected attendance fields
    Route::patch(
        'attendances/{attendance}',
        [AttendanceController::class, 'update']
    )->name('attendances.update');

    // Users management
    Route::apiResource('users', UsersController::class)
        ->only(['index', 'show']);

    // Nested attendance records belonging to a user
    Route::apiResource('users.attendances', UserAttendancesController::class)
        ->only(['index']);
});
