<?php

namespace App\Models;

use App\Filters\V1\AttendanceFilter;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

#[Fillable([
    'user_id',
    'attendance_date',
    'time_in',
    'time_out',
    'status',
    'remarks'
])]
class Attendance extends Model
{
    use HasFactory;

    /**
     * Get the user who owns this attendance record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Apply query filters to attendance records.
     */
    public function scopeFilter(Builder $builder, AttendanceFilter $filters): Builder
    {
        return $filters->apply($builder);
    }
}
