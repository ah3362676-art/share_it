<?php

namespace App\Http\Requests\User;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'username' => ['required', 'string', 'max:255', 'unique:users,username'],

            'email' => ['required', 'email', 'max:255', 'unique:users,email'],

            'password' => ['required', 'confirmed', 'min:8'],

            'phone' => ['nullable', 'string', 'max:20'],

            'avatar' => ['nullable', 'image', 'max:2048'],

            'role' => ['required', new Enum(UserRole::class)],

            'is_active' => ['required', 'boolean'],
        ];
    }
}
