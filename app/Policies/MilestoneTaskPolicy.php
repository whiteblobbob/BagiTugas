<?php

namespace App\Policies;

use App\Models\Milestone;
use App\Models\MilestoneTask;
use App\Models\Project;
use App\Models\User;

class MilestoneTaskPolicy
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
    public function view(User $user, MilestoneTask $task): bool
    {
        return $this->canManage($user, $task) || $this->isOwner($user, $task);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Milestone $milestone): bool
    {
        $project = $milestone->project;

        return $this->canManageProject($user, $project)
            || $project->workers()->whereKey($user->getKey())->exists();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, MilestoneTask $task): bool
    {
        return $this->canManage($user, $task) || $this->isOwner($user, $task);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, MilestoneTask $task): bool
    {
        return $this->canManage($user, $task);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, MilestoneTask $task): bool
    {
        return $this->canManage($user, $task);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, MilestoneTask $task): bool
    {
        return $this->canManage($user, $task);
    }

    private function canManage(User $user, MilestoneTask $task): bool
    {
        return $this->canManageProject($user, $task->milestoneUser->milestone->project);
    }

    private function canManageProject(User $user, Project $project): bool
    {
        return $user->isTechSupport()
            || $user->isManager()
            || ($user->isProjectLead() && $project->project_lead_id === $user->getKey());
    }

    private function isOwner(User $user, MilestoneTask $task): bool
    {
        return $task->milestoneUser->projectUser->user_id === $user->getKey();
    }
}
