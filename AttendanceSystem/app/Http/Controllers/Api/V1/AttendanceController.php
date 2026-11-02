<?php

namespace App\Http\Controllers\Api\V1;

use App\Filters\V1\AttendanceFilter;
use App\Http\Requests\Api\V1\StoreAttendanceRequest;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AttendanceController extends APIController
{
    /**
     * GET /api/v1/attendances
     * Display filtered attendance records.
     */
    public function index(AttendanceFilter $filters): AnonymousResourceCollection
    {
        $query = Attendance::filter($filters);

        if ($this->include('user')) {
            $query->with('user');
        }

        return AttendanceResource::collection(
            $query->paginate(10)
        );
    }

    /**
     * POST /api/v1/attendances
     * Create a new attendance record.
     */
    public function store(StoreAttendanceRequest $request): AttendanceResource
    {
        $attendance = Attendance::create(
            $request->mappedAttributes()
        );

        return new AttendanceResource(
            $attendance->load('user')
        );
    }

    /**
     * GET /api/v1/attendances/{attendance}
     * Display one attendance record.
     */
    public function show(Attendance $attendance): AttendanceResource
    {
        if ($this->include('user')) {
            $attendance->load('user');
        }

        return new AttendanceResource($attendance);
    }
}
