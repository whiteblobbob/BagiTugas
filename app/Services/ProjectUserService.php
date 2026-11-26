<?php

namespace App\Services;

use App\Models\Project;

class ProjectUserService
{
    public function getUsers(int $projectId)
    {
        return Project::findOrFail($projectId)->workers()->get();
    }

    public function assignUser(int $projectId, string $userId, array $attributes): void
    {
        Project::findOrFail($projectId)
            ->workers()
            ->syncWithoutDetaching([$userId => [
                'jobdesk' => $attributes['jobdesk'] ?? null,
                'is_project_lead' => $attributes['is_project_lead'] ?? false,
            ]]);
    }

    public function removeUser(int $projectId, string $userId): void
    {
        Project::findOrFail($projectId)
            ->workers()
            ->detach($userId);
    }
}
