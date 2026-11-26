<?php

namespace App\Policies;

use App\Models\MilestoneTask;
use App\Models\MilestoneTaskComment;
use App\Models\User;

class MilestoneTaskCommentPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, MilestoneTaskComment $comment): bool
    {
        return $this->canManage($user, $comment->task) || $this->isOwner($user, $comment->task);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, MilestoneTask $task): bool
    {
        return $this->canManage($user, $task) || $this->isOwner($user, $task);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, MilestoneTaskComment $comment): bool
    {
        return $this->canManage($user, $comment->task);
    }

    private function canManage(User $user, MilestoneTask $task): bool
    {
        $project = $task->milestoneUser->milestone->project;

        return $user->isTechSupport()
            || $user->isManager()
            || ($user->isProjectLead() && $project->project_lead_id === $user->getKey());
    }

    private function isOwner(User $user, MilestoneTask $task): bool
    {
        return $task->milestoneUser->projectUser->user_id === $user->getKey();
    }
}
