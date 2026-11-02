<?php

namespace App\Permissions\V1;

use App\Models\User;

final class Abilities
{
    // Attendance abilities
    public const ViewAttendance = 'attendance:read';
    public const CreateAttendance = 'attendance:create';
    public const UpdateOwnAttendance = 'attendance:update-own';
    public const UpdateAnyAttendance = 'attendance:update';
    public const DeleteOwnAttendance = 'attendance:delete-own';
    public const DeleteAnyAttendance = 'attendance:delete';

    // User management abilities
    public const ViewUsers = 'user:read';
    public const CreateUsers = 'user:create';
    public const UpdateUsers = 'user:update';
    public const DeleteUsers = 'user:delete';

    /**
     * Return the abilities assigned to a user.
     */
    public static function getAbilities(User $user): array
    {
        if ($user->is_manager) {
            return [
                self::ViewAttendance,
                self::CreateAttendance,
                self::UpdateAnyAttendance,
                self::DeleteAnyAttendance,

                self::ViewUsers,
                self::CreateUsers,
                self::UpdateUsers,
                self::DeleteUsers,
            ];
        }

        return [
            self::ViewAttendance,
            self::CreateAttendance,
            self::UpdateOwnAttendance,
            self::DeleteOwnAttendance,
        ];
    }
}
