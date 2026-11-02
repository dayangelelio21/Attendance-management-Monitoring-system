<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class BaseAttendanceRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $data = $this->input('data', []);
        $attributes = $data['attributes'] ?? [];

        $this->merge($attributes);

        $userId = $data['relationships']['user']['data']['id'] ?? null;

        // Only merge user_id when the request actually supplies it.
        if ($userId !== null) {
            $this->merge([
                'user_id' => $userId,
            ]);
        }
    }

    public function mappedAttributes(array $overrides = []): array
    {
        return array_merge(
            $this->safe()->only([
                'attendance_date',
                'time_in',
                'time_out',
                'status',
                'remarks',
                'user_id',
            ]),
            $overrides
        );
    }

    public function messages(): array
    {
        return [
            'data.required' => 'The data field is required.',
            'user_id.required' => 'A user must be selected.',
            'user_id.exists' => 'The selected user does not exist.',
        ];
    }
}
