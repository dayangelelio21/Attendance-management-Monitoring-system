<?php

namespace App\Policies;

use App\Models\Attendance;
use App\Models\User;
use App\Permissions\V1\Abilities;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AttendancePolicy
{
    private function getAbilities(): array
    {
        $abilities = JWTAuth::parseToken()
            ->getPayload()
            ->get('abilities') ?? [];

        return is_array($abilities) ? $abilities : [];
    }

    public function store(User $user): bool
    {
        return in_array(
            Abilities::CreateAttendance,
            $this->getAbilities()
        );
    }

    public function update(User $user, Attendance $attendance): bool
    {
        $abilities = $this->getAbilities();

        if (in_array(Abilities::UpdateAnyAttendance, $abilities)) {
            return true;
        }

        return in_array(Abilities::UpdateOwnAttendance, $abilities)
            && $user->id === $attendance->user_id;
    }

    public function replace(User $user, Attendance $attendance): bool
    {
        return in_array(
            Abilities::UpdateAnyAttendance,
            $this->getAbilities()
        );
    }

    public function delete(User $user, Attendance $attendance): bool
    {
        $abilities = $this->getAbilities();

        if (in_array(Abilities::DeleteAnyAttendance, $abilities)) {
            return true;
        }

        return in_array(Abilities::DeleteOwnAttendance, $abilities)
            && $user->id === $attendance->user_id;
    }
}
