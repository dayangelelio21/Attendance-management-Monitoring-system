<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;
use Illuminate\Validation\Rule;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class StoreAttendanceRequest extends BaseAttendanceRequest
{
    private function getTokenAbilities(): array
    {
        try {
            $abilities = JWTAuth::parseToken()
                ->getPayload()
                ->get('abilities') ?? [];

            return is_array($abilities) ? $abilities : [];
        } catch (\Throwable $exception) {
            return [];
        }
    }

    public function authorize(): bool
    {
        return in_array(
            Abilities::CreateAttendance,
            $this->getTokenAbilities()
        );
    }

    public function rules(): array
    {
        $rules = [
            'data' => ['required', 'array'],
            'data.type' => ['required', 'in:attendances'],
            'data.attributes' => ['required', 'array'],

            'attendance_date' => ['required', 'date'],
            'time_in' => ['nullable', 'date_format:H:i'],
            'time_out' => [
                'nullable',
                'date_format:H:i',
                'after:time_in',
            ],
            'status' => [
                'required',
                'in:present,late,absent,excused',
            ],
            'remarks' => ['nullable', 'string', 'max:1000'],
            'user_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
        ];

        $abilities = $this->getTokenAbilities();
        $user = $this->user();

        if (
            !in_array(Abilities::UpdateAnyAttendance, $abilities)
            && $user !== null
        ) {
            $rules['user_id'][] = Rule::in([$user->id]);
        }

        return $rules;
    }
}
