<?php

namespace App\Http\Requests\Api\V1;

class ReplaceAttendanceRequest extends BaseAttendanceRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * PUT replaces the entire resource,
     * so all fields must be provided.
     */
    public function rules(): array
    {
        return [
            'data' => ['required', 'array'],
            'data.type' => ['required', 'in:attendances'],
            'data.attributes' => ['required', 'array'],

            'attendance_date' => ['required', 'date'],
            'time_in' => ['present', 'nullable', 'date_format:H:i'],
            'time_out' => [
                'present',
                'nullable',
                'date_format:H:i',
                'after:time_in',
            ],
            'status' => [
                'required',
                'in:present,late,absent,excused',
            ],
            'remarks' => ['present', 'nullable', 'string', 'max:1000'],

            'data.relationships' => ['required', 'array'],
            'data.relationships.user' => ['required', 'array'],
            'data.relationships.user.data' => ['required', 'array'],
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
        ];
    }
}
