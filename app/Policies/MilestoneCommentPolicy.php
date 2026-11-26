<?php

namespace App\Policies;

use App\Models\Milestone;
use App\Models\MilestoneComment;
use App\Models\User;

class MilestoneCommentPolicy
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
    public function view(User $user, MilestoneComment $comment): bool
    {
        $milestone = $comment->milestone;

        return $this->canManage($user, $milestone)
            || $milestone->project->workers()->whereKey($user->getKey())->exists();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Milestone $milestone): bool
    {
        return $this->canManage($user, $milestone);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, MilestoneComment $comment): bool
    {
        return $this->canManage($user, $comment->milestone);
    }

    private function canManage(User $user, Milestone $milestone): bool
    {
        $project = $milestone->project;

        return $user->isTechSupport()
            || $user->isManager()
            || ($user->isProjectLead() && $project->project_lead_id === $user->getKey());
    }
}
