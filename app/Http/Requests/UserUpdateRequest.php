<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UserUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isManager() ?? false;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'string',
            'role' => ['sometimes', 'nullable', 'in:manager,project_lead,frontend,backend,ui_ux'],
            'email' => ['sometimes', 'email', 'unique:users,email'],
            'password' => ['sometimes', 'string', 'min:8'],
        ];
    }
}
