<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AttendanceController extends Controller
{
    /**
     * GET /api/v1/attendances
     * Returns all attendance records using AttendanceResource.
     */
    public function index(): AnonymousResourceCollection
    {
        return AttendanceResource::collection(
            Attendance::with('user')->paginate(10)
        );
    }

    /**
     * GET /api/v1/attendances/{attendance}
     * Returns one attendance record.
     */
    public function show(Attendance $attendance): AttendanceResource
    {
        return new AttendanceResource($attendance->load('user'));
    }
}
