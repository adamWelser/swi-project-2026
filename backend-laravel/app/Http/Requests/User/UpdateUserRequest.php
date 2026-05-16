<?php

namespace App\Http\Requests\User;

use App\Enums\UserRole;
use App\Enums\UserStatus;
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
        return [
            'name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'email' => ['sometimes', 'nullable', 'string', 'email', 'max:255'],
            'password' => ['sometimes', 'nullable', 'string', 'min:1'],
            'role' => ['sometimes', 'nullable', 'string', Rule::in(array_column(UserRole::cases(), 'value'))],
            'status' => ['sometimes', 'nullable', 'string', Rule::in(array_column(UserStatus::cases(), 'value'))],
        ];
    }
}
