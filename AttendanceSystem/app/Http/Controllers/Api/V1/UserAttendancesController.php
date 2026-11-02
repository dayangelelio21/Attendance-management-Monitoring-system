<?php

namespace App\Http\Controllers\Api\V1;

use App\Filters\V1\AttendanceFilter;
use App\Http\Requests\Api\V1\ReplaceAttendanceRequest;
use App\Http\Requests\Api\V1\StoreAttendanceRequest;
use App\Http\Requests\Api\V1\UpdateAttendanceRequest;
use App\Http\Resources\AttendanceResource;
use App\Models\Attendance;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UserAttendancesController extends APIController
{
    /**
     * GET /api/v1/users/{user}/attendances
     * Display attendance records belonging to one user.
     */
    public function index(
        User $user,
        AttendanceFilter $filters
    ): AnonymousResourceCollection {
        return AttendanceResource::collection(
            Attendance::where('user_id', $user->id)
                ->filter($filters)
                ->with('user')
                ->paginate(10)
        );
    }

    /**
     * POST /api/v1/users/{user}/attendances
     * Create an attendance record for the specified user.
     */
    public function store(
        StoreAttendanceRequest $request,
        User $user
    ) {
        if ($this->isAble('store', Attendance::class)) {
            return new AttendanceResource(
                Attendance::create(
                    $request->mappedAttributes([
                        'user_id' => $user->id,
                    ])
                )
            );
        }

        return $this->notAuthorized(
            'You are not authorized to create this resource.'
        );
    }

    /**
     * PUT /api/v1/users/{user}/attendances/{attendance}
     * Replace an attendance record.
     */
    public function replace(
        ReplaceAttendanceRequest $request,
        User $user,
        Attendance $attendance
    ) {
        if ($this->isAble('replace', $attendance)) {
            $attendance->update(
                $request->mappedAttributes([
                    'user_id' => $user->id,
                ])
            );

            return new AttendanceResource($attendance->load('user'));
        }

        return $this->notAuthorized(
            'You are not authorized to replace this resource.'
        );
    }

    /**
     * PATCH /api/v1/users/{user}/attendances/{attendance}
     * Update selected attendance fields.
     */
    public function update(
        UpdateAttendanceRequest $request,
        User $user,
        Attendance $attendance
    ) {
        if ($this->isAble('update', $attendance)) {
            $attendance->update(
                $request->mappedAttributes([
                    'user_id' => $user->id,
                ])
            );

            return new AttendanceResource($attendance->load('user'));
        }

        return $this->notAuthorized(
            'You are not authorized to update this resource.'
        );
    }

    /**
     * DELETE /api/v1/users/{user}/attendances/{attendance}
     * Delete an attendance record.
     */
    public function destroy(
        User $user,
        Attendance $attendance
    ) {
        if ($this->isAble('delete', $attendance)) {
            $attendance->delete();

            return $this->ok('Attendance successfully deleted.');
        }

        return $this->notAuthorized(
            'You are not authorized to delete this resource.'
        );
    }
}
