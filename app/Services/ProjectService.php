<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use Flowframe\Trend\Trend;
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

        if (! $user->isManager()) {
            $query->whereHas('workers', fn ($workers) => $workers->whereKey($user->getKey()));
        }

        return $query->paginate($perPage);
    }

    public function getProject(int $id): ?Project
    {
        $project = Project::find($id);

        return $project;
    }

    public function updateProject(int $id, array $attributes)
    {
        $project = Project::find($id);

        if ($project) {
            $project->update($attributes);
        }
    }

    public function deleteProject(int $id)
    {
        $project = Project::find($id);

        if ($project) {
            $project->delete();
        }
    }
}
