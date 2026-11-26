<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use Illuminate\Pagination\LengthAwarePaginator;

class ProjectService
{
    public function createProject(array $attributes): Project
    {
        $project = new Project($attributes);
        $project->save();

        return $project;
    }

    public function getProjects(int $perPage, User $user): LengthAwarePaginator
    {
        $query = Project::query()->latest();

        if (! $user->isTechSupport() && ! $user->isManager() && ! $user->isProjectLead()) {
            $query->whereHas('workers', fn ($workers) => $workers->whereKey($user->getKey()));
        }

        return $query->paginate($perPage);
    }

    public function getProject(string $id): ?Project
    {
        return Project::find($id);
    }

    public function updateProject(string $id, array $attributes): void
    {
        $project = Project::find($id);

        if ($project) {
            $project->update($attributes);
        }
    }

    public function deleteProject(string $id): void
    {
        $project = Project::find($id);

        if ($project) {
            $project->delete();
        }
    }
}
