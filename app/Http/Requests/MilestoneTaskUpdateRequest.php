<?php

namespace App\Http\Requests;

use App\Models\MilestoneTask;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class MilestoneTaskUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $task = MilestoneTask::find($this->route('task'));

        return $task !== null && ($this->user()?->can('update', $task) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'status' => ['sometimes', 'in:TODO,IN_PROGRESS,IN_REVIEW,FINISHED'],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $task = MilestoneTask::find($this->route('task'));

            if (! $task || $this->input('status') !== 'FINISHED') {
                return;
            }

            $project = $task->milestoneUser->milestone->project;
            $privileged = $this->user()?->isTechSupport()
                || $this->user()?->isManager()
                || ($this->user()?->isProjectLead() && $project->project_lead_id === $this->user()?->getKey());

            if (! $privileged) {
                $validator->errors()->add('status', 'Only managers or the project lead can mark a task as finished.');
            }
        });
    }
}
