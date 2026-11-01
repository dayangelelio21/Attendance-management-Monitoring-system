<?php

namespace Database\Factories;

use App\Models\Attendance;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AttendanceFactory extends Factory
{
    protected $model = Attendance::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'attendance_date' => fake()->date(),
            'time_in' => fake()->time(),
            'time_out' => fake()->time(),
            'status' => fake()->randomElement(['present', 'late', 'absent', 'excused']),
            'remarks' => fake()->optional()->sentence(),
        ];
    }
}
