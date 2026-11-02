<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'data' => ['required', 'array'],
            'data.type' => ['required', 'in:users'],
            'data.attributes' => ['required', 'array'],

            'name' => ['sometimes', 'required', 'string', 'max:255'],

            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user?->id),
            ],

            'password' => ['sometimes', 'required', 'string', 'min:8'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $attributes = $this->input('data.attributes', []);

        $this->merge($attributes);
    }
}
