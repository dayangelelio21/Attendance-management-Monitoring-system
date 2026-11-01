<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;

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
}
