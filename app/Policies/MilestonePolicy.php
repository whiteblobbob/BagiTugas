<?php

namespace App\Policies;

use App\Models\Milestone;
use App\Models\Project;
use App\Models\User;

class MilestonePolicy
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
    public function view(User $user, Milestone $milestone): bool
    {
        return $this->canManage($user, $milestone)
            || $milestone->project->workers()->whereKey($user->getKey())->exists();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user, Project $project = null): bool
    {
        if (!$project) {
            return false;
        }

        return $this->canManageProject($user, $project);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Milestone $milestone): bool
    {
        return $this->canManage($user, $milestone);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Milestone $milestone): bool
    {
        return $this->canManage($user, $milestone);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Milestone $milestone): bool
    {
        return $this->canManage($user, $milestone);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Milestone $milestone): bool
    {
        return $this->canManage($user, $milestone);
    }

    private function canManage(User $user, Milestone $milestone): bool
    {
        return $this->canManageProject($user, $milestone->project);
    }

    private function canManageProject(User $user, Project $project): bool
    {
        return $user->isTechSupport()
            || $user->isManager()
            || ($user->isProjectLead() && $project->project_lead_id === $user->getKey());
    }
}
