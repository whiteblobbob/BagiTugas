<?php

namespace App\Services;

use App\Models\Project;

class ProjectUserService
{
    public function getUsers(string $projectId)
    {
        return Project::findOrFail($projectId)->workers()->get();
    }

    public function assignUser(string $projectId, string $userId, array $attributes): void
    {
        Project::findOrFail($projectId)
            ->workers()
            ->syncWithoutDetaching([$userId => [
                'role_id' => $attributes['role_id'] ?? null,
            ]]);
    }

    public function removeUser(string $projectId, string $userId): void
    {
        Project::findOrFail($projectId)
            ->workers()
            ->detach($userId);
    }
}
