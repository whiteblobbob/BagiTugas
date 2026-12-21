<?php

namespace App\Livewire;

use App\Models\Milestone;
use App\Models\MilestoneComment;
use App\Models\MilestoneTask;
use App\Models\MilestoneTaskComment;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;

class CommentThread extends Component
{
    public string $subjectType;

    public string $subjectId;

    #[Validate(['required', 'string', 'max:10000'])]
    public string $text = '';

    public function mount(string $subjectType, string $subjectId): void
    {
        $this->subjectType = $subjectType;
        $this->subjectId = $subjectId;
    }

    public function render(): View
    {
        return view('livewire.comment-thread');
    }

    public function subject(): MilestoneTask|Milestone
    {
        return match ($this->subjectType) {
            'milestone' => Milestone::findOrFail($this->subjectId),
            default => MilestoneTask::findOrFail($this->subjectId),
        };
    }

    /**
     * @return Collection<int, MilestoneTaskComment|MilestoneComment>
     */
    public function comments(): Collection
    {
        return $this->subject()
            ->comments()
            ->with('user')
            ->oldest()
            ->get();
    }

    public function canComment(): bool
    {
        return Gate::allows('create', [$this->commentClass(), $this->subject()]);
    }

    public function canRequestReview(): bool
    {
        if ($this->subjectType !== 'task') {
            return false;
        }

        $task = $this->subject();

        return in_array($task->status, ['TODO', 'IN_PROGRESS'], true)
            && Gate::allows('requestReview', $task);
    }

    public function canReview(): bool
    {
        if ($this->subjectType !== 'task') {
            return false;
        }

        $task = $this->subject();

        return $task->status === 'IN_REVIEW' && Gate::allows('review', $task);
    }

    public function addComment(): void
    {
        $this->validate();

        Gate::authorize('create', [$this->commentClass(), $this->subject()]);

        $this->subject()->comments()->create([
            'user_id' => auth()->id(),
            'text' => $this->text,
        ]);

        $this->text = '';
    }

    public function requestReview(): void
    {
        $task = $this->task();

        Gate::authorize('requestReview', $task);

        $task->update(['status' => 'IN_REVIEW']);

        $this->dispatch('milestone-task-status-updated');
    }

    public function accept(): void
    {
        $task = $this->task();

        Gate::authorize('review', $task);

        $task->update(['status' => 'FINISHED']);

        $this->dispatch('milestone-task-status-updated');
    }

    public function reject(): void
    {
        $task = $this->task();

        Gate::authorize('review', $task);

        $task->update(['status' => 'IN_PROGRESS']);

        $this->dispatch('milestone-task-status-updated');
    }

    protected function commentClass(): string
    {
        return $this->subjectType === 'milestone' ? MilestoneComment::class : MilestoneTaskComment::class;
    }

    protected function task(): MilestoneTask
    {
        abort_unless($this->subjectType === 'task', 404);

        return MilestoneTask::findOrFail($this->subjectId);
    }
}
