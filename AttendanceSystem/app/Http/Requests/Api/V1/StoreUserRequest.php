<?php

namespace App\Http\Requests\Api\V1;

use App\Permissions\V1\Abilities;
use Illuminate\Foundation\Http\FormRequest;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $abilities = JWTAuth::parseToken()
            ->getPayload()
            ->get('abilities') ?? [];

        if (!is_array($abilities)) {
            $abilities = [];
        }

        return in_array(Abilities::CreateUsers, $abilities);
    }

    public function rules(): array
    {
        return [
            'data' => ['required', 'array'],
            'data.type' => ['required', 'in:users'],
            'data.attributes' => ['required', 'array'],

            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $attributes = $this->input('data.attributes', []);

        $this->merge($attributes);
    }
}
