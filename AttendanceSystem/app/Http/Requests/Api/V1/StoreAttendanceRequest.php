<?php

namespace App\Http\Requests\Api\V1;

class StoreAttendanceRequest extends BaseAttendanceRequest
{
    /**
     * Determine whether the user can make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation rules for creating attendance records.
     */
    public function rules(): array
    {
        return [
            'data' => ['required', 'array'],
            'data.type' => ['required', 'in:attendances'],

            'attendance_date' => ['required', 'date'],
            'time_in' => ['nullable', 'date_format:H:i'],
            'time_out' => ['nullable', 'date_format:H:i', 'after:time_in'],

            'status' => [
                'required',
                'in:present,late,absent,excused',
            ],

            'remarks' => ['nullable', 'string', 'max:1000'],

            'user_id' => ['required', 'integer', 'exists:users,id'],
        ];
    }
}
