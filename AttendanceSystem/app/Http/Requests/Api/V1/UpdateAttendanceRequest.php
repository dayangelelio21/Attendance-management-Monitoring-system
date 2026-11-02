<?php

namespace App\Http\Requests\Api\V1;

class UpdateAttendanceRequest extends BaseAttendanceRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * PATCH updates only the fields provided.
     */
    public function rules(): array
    {
        return [
            'data' => ['required', 'array'],
            'data.type' => ['required', 'in:attendances'],
            'data.attributes' => ['required', 'array'],

            'attendance_date' => ['sometimes', 'required', 'date'],

            'time_in' => [
                'sometimes',
                'nullable',
                'date_format:H:i',
            ],

            'time_out' => [
                'sometimes',
                'nullable',
                'date_format:H:i',
            ],

            'status' => [
                'sometimes',
                'required',
                'in:present,late,absent,excused',
            ],

            'remarks' => [
                'sometimes',
                'nullable',
                'string',
                'max:1000',
            ],

            'user_id' => [
                'sometimes',
                'required',
                'integer',
                'exists:users,id',
            ],
        ];
    }
}
