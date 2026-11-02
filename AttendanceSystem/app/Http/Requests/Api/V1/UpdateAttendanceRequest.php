<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;
use Illuminate\Validation\Rule;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class UpdateAttendanceRequest extends BaseAttendanceRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'data' => ['required', 'array'],
            'data.type' => ['required', 'in:attendances'],
            'data.attributes' => ['sometimes', 'array'],

            'attendance_date' => ['sometimes', 'date'],
            'time_in' => ['sometimes', 'nullable', 'date_format:H:i'],
            'time_out' => [
                'sometimes',
                'nullable',
                'date_format:H:i',
                'after:time_in',
            ],
            'status' => [
                'sometimes',
                'in:present,late,absent,excused',
            ],
            'remarks' => ['sometimes', 'nullable', 'string', 'max:1000'],
            'user_id' => [
                'sometimes',
                'integer',
                'exists:users,id',
            ],
        ];

        $abilities = JWTAuth::parseToken()
            ->getPayload()
            ->get('abilities') ?? [];

        // Regular users cannot change the attendance owner.
        if (
            !in_array(Abilities::UpdateAnyAttendance, $abilities)
        ) {
            $rules['user_id'] = ['prohibited'];
        }

        return $rules;
    }
}
