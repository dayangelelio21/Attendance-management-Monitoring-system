<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

class BaseAttendanceRequest extends FormRequest
{
    /**
     * Convert the JSON:API request body into database attributes.
     */
    protected function prepareForValidation(): void
    {
        $data = $this->input('data', []);

        $attributes = $data['attributes'] ?? [];

        $userId = $data['relationships']['user']['data']['id'] ?? null;

        $this->merge([
            ...$attributes,
            'user_id' => $userId,
        ]);
    }

    /**
     * Return the mapped attendance attributes.
     */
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

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'data.required' => 'The data field is required.',
            'user_id.required' => 'A user must be selected.',
            'user_id.exists' => 'The selected user does not exist.',
        ];
    }
}
