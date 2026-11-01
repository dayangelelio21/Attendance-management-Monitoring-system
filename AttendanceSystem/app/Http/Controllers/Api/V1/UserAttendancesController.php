<?php

namespace App\Http\Controllers\Api\V1;

use App\Filters\V1\AttendanceFilter;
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
}
