<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Attendance;

class AttendanceController extends Controller
{
    /**
     * GET /api/v1/attendances
     * Returns all attendance records.
     */
    public function index()
    {
        return Attendance::all();
    }
}
