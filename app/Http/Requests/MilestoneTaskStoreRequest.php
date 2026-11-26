<?php

namespace App\Http\Requests;

use App\Models\Milestone;
use App\Models\MilestoneTask;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class MilestoneTaskStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $milestone = Milestone::find($this->route('milestone'));

        return $milestone !== null && ($this->user()?->can('create', [MilestoneTask::class, $milestone]) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'milestone_user_id' => ['required', 'string', Rule::exists('milestone_user', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'status' => ['sometimes', 'in:TODO,IN_PROGRESS,IN_REVIEW,FINISHED'],
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $milestone = Milestone::find($this->route('milestone'));
            $milestoneUser = $milestone?->assignedMembers()->find($this->input('milestone_user_id'));

            if (! $milestoneUser || $this->isPrivileged($milestone)) {
                return;
            }

            if ($milestoneUser->projectUser->user_id !== $this->user()?->getKey()) {
                $validator->errors()->add('milestone_user_id', 'You can only create tasks for your own milestone assignment.');
            }

            if ($this->input('status') === 'FINISHED') {
                $validator->errors()->add('status', 'Only managers or the project lead can mark a task as finished.');
            }
        });
    }

    private function isPrivileged(Milestone $milestone): bool
    {
        $project = $milestone->project;

        return $this->user()?->isTechSupport()
            || $this->user()?->isManager()
            || ($this->user()?->isProjectLead() && $project->project_lead_id === $this->user()?->getKey());
    }
}
