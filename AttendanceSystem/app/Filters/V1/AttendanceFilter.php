<?php

namespace App\Filters\V1;

class AttendanceFilter extends QueryFilter
{
    /**
     * Allowed columns for sorting.
     */
    protected array $sortable = [
        'attendance_date' => 'attendance_date',
        'status' => 'status',
        'created_at' => 'created_at',
        'updated_at' => 'updated_at',
    ];

    /**
     * Filter by attendance status.
     */
    public function status($value)
    {
        return $this->builder->where('status', $value);
    }

    /**
     * Filter by attendance date.
     */
    public function attendance_date($value)
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            return $this->builder->whereBetween('attendance_date', $dates);
        }

        return $this->builder->whereDate('attendance_date', $value);
    }

    /**
     * Filter by user ID.
     */
    public function user_id($value)
    {
        return $this->builder->where('user_id', $value);
    }

    /**
     * Search attendance remarks.
     */
    public function remarks($value)
    {
        return $this->builder->where(
            'remarks',
            'LIKE',
            '%' . $value . '%'
        );
    }
}
