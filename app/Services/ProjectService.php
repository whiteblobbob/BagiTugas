<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Pagination\LengthAwarePaginator;

class ProjectService
{
    public function createProject(array $attributes): Project
    {
        $project = new Project($attributes);
        $project->save();

        return $project;
    }

    public function getProjects(int $perPage): LengthAwarePaginator
    {
        $project = Project::latest()->paginate($perPage);
        return $project;
    }

    public function getProject(int $id): Project | null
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
