<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UserUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $target = User::find($this->route('user'));

        return $target !== null && ($this->user()?->can('update', $target) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['string', 'max:255'],
            'system_role' => ['sometimes', 'nullable', Rule::in(['TECH_SUPPORT', 'MANAGER', 'PROJECT_LEAD', 'USER'])],
            'email' => ['sometimes', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['sometimes', 'string', 'min:8'],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $role = $this->input('system_role');

            if ($this->user()?->isManager() && in_array($role, ['TECH_SUPPORT', 'MANAGER'], true)) {
                $validator->errors()->add('system_role', 'Managers can only manage project lead or user accounts.');
            }

            if (! $this->user()?->isTechSupport() && ! $this->user()?->isManager() && $this->has('system_role')) {
                $validator->errors()->add('system_role', 'Only tech support or managers can change roles.');
            }
        });
    }
}
