<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AttendanceController extends APIController
{
    /**
     * GET /api/v1/attendances
     * Optionally include user information.
     */
    public function index(): AnonymousResourceCollection
    {
        $query = Attendance::query();

        if ($this->include('user')) {
            $query->with('user');
        }

        return AttendanceResource::collection(
            $query->paginate(10)
        );
    }

    /**
     * GET /api/v1/attendances/{attendance}
     * Optionally include user information.
     */
    public function show(Attendance $attendance): AttendanceResource
    {
        if ($this->include('user')) {
            $attendance->load('user');
        }

        return new AttendanceResource($attendance);
    }
}
