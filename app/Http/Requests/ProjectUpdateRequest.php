<?php

namespace App\Http\Requests;

use App\Models\Project;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $project = Project::find($this->route('project'));

        return $project !== null && ($this->user()?->can('update', $project) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'project_lead_id' => ['sometimes', 'nullable', 'string', Rule::exists('users', 'id')->where('system_role', 'PROJECT_LEAD')],
            'name' => ['string', 'max:255'],
            'description' => ['nullable', 'string'],
            'client_name' => ['string', 'max:255'],
            'budget' => ['integer'],
            'deadline' => ['date', 'after_or_equal:today'],
            'status' => ['in:PLANNING,IN_PROGRESS,FINISHED'],
        ];
    }
}
