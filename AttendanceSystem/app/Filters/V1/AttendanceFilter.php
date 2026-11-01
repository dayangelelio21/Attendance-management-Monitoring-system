<?php

namespace App\Filters\V1;

class AttendanceFilter extends QueryFilter
{
    /**
     * Filter attendance records by status.
     * Example: ?status=present
     */
    public function status($value)
    {
        return $this->builder->where('status', $value);
    }

    /**
     * Filter attendance records by attendance date.
     * Example: ?attendance_date=2026-11-01
     */
    public function attendance_date($value)
    {
        return $this->builder->whereDate('attendance_date', $value);
    }

    /**
     * Filter attendance records by user ID.
     * Example: ?user_id=1
     */
    public function user_id($value)
    {
        return $this->builder->where('user_id', $value);
    }

    /**
     * Search attendance remarks.
     * Example: ?remarks=meeting
     */
    public function remarks($value)
    {
        return $this->builder->where('remarks', 'LIKE', '%' . $value . '%');
    }
}
