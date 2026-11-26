<?php

namespace App\Http\Requests;

use App\Models\Milestone;
use App\Models\MilestoneComment;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class MilestoneCommentStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        $milestone = Milestone::find($this->route('milestone'));

        return $milestone !== null && ($this->user()?->can('create', [MilestoneComment::class, $milestone]) ?? false);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'text' => ['required', 'string'],
        ];
    }
}
