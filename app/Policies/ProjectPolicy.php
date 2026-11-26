<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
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
    public function view(User $user, Project $project): bool
    {
        return $user->isTechSupport()
            || $user->isManager()
            || $user->isProjectLead()
            || $project->project_lead_id === $user->getKey()
            || $project->workers()->whereKey($user->getKey())->exists();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->isTechSupport() || $user->isManager();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Project $project): bool
    {
        return $user->isTechSupport()
            || $user->isManager()
            || ($user->isProjectLead() && $project->project_lead_id === $user->getKey());
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Project $project): bool
    {
        return $user->isTechSupport()
            || $user->isManager()
            || ($user->isProjectLead() && $project->project_lead_id === $user->getKey());
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Project $project): bool
    {
        return $user->isTechSupport()
            || $user->isManager()
            || ($user->isProjectLead() && $project->project_lead_id === $user->getKey());
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Project $project): bool
    {
        return $user->isTechSupport()
            || $user->isManager()
            || ($user->isProjectLead() && $project->project_lead_id === $user->getKey());
    }
}
