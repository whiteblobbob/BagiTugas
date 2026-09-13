<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectWorkerStoreRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'project_id' => $this->route('project'),
        ]);
    }

    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'project_id' => ['required', 'integer', Rule::exists('projects', 'id')],
            'worker_id' => ['required', 'integer', Rule::exists('workers', 'id')],
        ];
    }
}
