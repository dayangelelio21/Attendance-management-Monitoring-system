<?php

use App\Http\Controllers\Api\V1\AttendanceController;
use Illuminate\Support\Facades\Route;

// Version 1: Attendance API
Route::apiResource('attendances', AttendanceController::class)
    ->only(['index']);
