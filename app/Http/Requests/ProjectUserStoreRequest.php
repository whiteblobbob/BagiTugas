<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectUserStoreRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        $this->merge([
            'project_id' => $this->route('project'),
        ]);
    }

    public function authorize(): bool
    {
        $project = Project::find($this->route('project'));

        return $project !== null && ($this->user()?->can('update', $project) ?? false);
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'project_id' => ['required', 'integer', Rule::exists('projects', 'id')],
            'user_id' => ['required', 'integer', Rule::exists('users', 'id')],
            'is_project_lead' => ['sometimes', 'boolean'],
            'jobdesk' => ['nullable', 'string'],
        ];
    }
}
