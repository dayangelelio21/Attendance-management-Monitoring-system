<?php

namespace App\Policies;

use App\Models\Attendance;
use App\Models\User;
use App\Permissions\V1\Abilities;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AttendancePolicy
{
    public function update(User $user, Attendance $attendance): bool
    {
        $abilities = JWTAuth::parseToken()
            ->getPayload()
            ->get('abilities') ?? [];

        // Ensure abilities are always an array.
        if (!is_array($abilities)) {
            $abilities = [];
        }

        // Managers can update any attendance record.
        if (in_array(Abilities::UpdateAnyAttendance, $abilities)) {
            return true;
        }

        // Regular users can update only their own records.
        return in_array(Abilities::UpdateOwnAttendance, $abilities)
            && $user->id === $attendance->user_id;
    }
}
