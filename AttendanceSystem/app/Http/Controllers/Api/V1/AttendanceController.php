<?php

namespace App\Http\Controllers\Api\V1;

use App\Filters\V1\AttendanceFilter;
use App\Http\Requests\Api\V1\ReplaceAttendanceRequest;
use App\Http\Requests\Api\V1\StoreAttendanceRequest;
use App\Http\Requests\Api\V1\UpdateAttendanceRequest;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AttendanceController extends APIController
{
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

    public function store(StoreAttendanceRequest $request): AttendanceResource
    {
        $attendance = Attendance::create(
            $request->mappedAttributes()
        );

        return new AttendanceResource(
            $attendance->load('user')
        );
    }

    public function show(Attendance $attendance): AttendanceResource
    {
        if ($this->include('user')) {
            $attendance->load('user');
        }

        return new AttendanceResource($attendance);
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();

        return $this->ok('Attendance successfully deleted.');
    }

    public function replace(
        ReplaceAttendanceRequest $request,
        Attendance $attendance
    ): AttendanceResource {
        $attendance->update(
            $request->mappedAttributes()
        );

        return new AttendanceResource(
            $attendance->load('user')
        );
    }

    public function update(
        UpdateAttendanceRequest $request,
        Attendance $attendance
    ) {
        // Check whether the logged-in user owns this attendance record.
        if (!$this->isAble('update', $attendance)) {
            return $this->notAuthorized(
                'You are not authorized to update this attendance record.'
            );
        }

        $attendance->update(
            $request->mappedAttributes()
        );

        return new AttendanceResource(
            $attendance->load('user')
        );
    }
}
